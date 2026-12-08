import Alpine from 'alpinejs';
import { initMolecules } from './molecules';

window.Alpine = Alpine;

/**
 * Header controller: sticky state, mobile menu, theme toggle, scroll-preserving locale switch
 */
Alpine.data('ovaraHeader', () => ({
    mobileOpen: false,
    scrolled: false,
    isDark: document.documentElement.classList.contains('dark'),

    init() {
        this.scrolled = window.scrollY > 18;
        window.addEventListener(
            'scroll',
            () => {
                this.scrolled = window.scrollY > 18;
            },
            { passive: true }
        );
    },

    toggleTheme() {
        this.isDark = !this.isDark;
        document.documentElement.classList.toggle('dark', this.isDark);
        try {
            localStorage.setItem('ovara_theme', this.isDark ? 'dark' : 'light');
        } catch {
            // Ignore private-mode storage restriction
        }
        window.dispatchEvent(new CustomEvent('ovara:theme-changed', { detail: { dark: this.isDark } }));
    },

    async switchLocale(locale, endpoint, csrfToken) {
        try {
            sessionStorage.setItem('ovara_scroll_y', String(window.scrollY));
        } catch {
            // Ignore storage errors
        }

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ locale }),
            });
            if (!res.ok) {
                window.location.href = `/locale/${encodeURIComponent(locale)}`;
                return;
            }
        } catch {
            window.location.href = `/locale/${encodeURIComponent(locale)}`;
            return;
        }

        window.location.reload();
    },
}));

/**
 * 3D Viewer Hotspot Alpine state + Lazy Three.js mount
 */
Alpine.data('ovaraViewer3d', (hotspots = []) => ({
    hotspots,
    activeHotspot: hotspots.length ? hotspots[0] : null,

    init() {
        const stageEl = this.$el;
        const loadViewer = () => {
            import('./ovary-viewer.js').then((mod) => {
                mod.mountOvaryViewer(stageEl);
            });
        };

        if ('IntersectionObserver' in window) {
            const obs = new IntersectionObserver(
                (entries) => {
                    if (entries.some((e) => e.isIntersecting)) {
                        obs.disconnect();
                        loadViewer();
                    }
                },
                { rootMargin: '200px' }
            );
            obs.observe(stageEl);
        } else {
            loadViewer();
        }
    },

    selectHotspot(id) {
        const found = this.hotspots.find((h) => h.id === id);
        if (found) {
            this.activeHotspot = this.activeHotspot && this.activeHotspot.id === id ? null : found;
        }
    },
}));

/**
 * Dynamic Stepper Form & Circular Follicle Result Controller
 */
Alpine.data('ovaraScreening', (config) => ({
    steps: config.steps || [],
    predictUrl: config.predictUrl,
    csrfToken: config.csrfToken,
    validationMessages: config.validation || {},
    bmiCategories: config.bmiCategories || {},
    bmiWaitingText: config.bmiWaitingText || '',

    currentIndex: 0,
    weightKg: '',
    heightCm: '',
    answers: {},
    stepError: '',
    serverError: '',
    submitting: false,
    result: null,

    get currentStep() {
        return this.steps[this.currentIndex] || null;
    },

    get totalSteps() {
        return this.steps.length;
    },

    get computedBmi() {
        const w = parseFloat(this.weightKg);
        const hCm = parseFloat(this.heightCm);
        if (!Number.isFinite(w) || !Number.isFinite(hCm) || w < 25 || w > 200 || hCm < 120 || hCm > 220) {
            return null;
        }
        const hM = hCm / 100;
        return Math.round((w / (hM * hM)) * 10) / 10;
    },

    get bmiCategoryLabel() {
        const bmi = this.computedBmi;
        if (bmi === null) return this.bmiWaitingText;
        if (bmi < 18.5) return this.bmiCategories.underweight || '';
        if (bmi < 25.0) return this.bmiCategories.normal || '';
        if (bmi < 30.0) return this.bmiCategories.overweight || '';
        return this.bmiCategories.obese || '';
    },

    isStepComplete(index) {
        const step = this.steps[index];
        if (!step) return false;
        if (step.type === 'body') {
            return this.computedBmi !== null;
        }
        return Boolean(this.answers[step.id]);
    },

    validateCurrentStep() {
        this.stepError = '';
        this.serverError = '';
        const step = this.currentStep;
        if (!step) return false;

        if (step.type === 'body') {
            if (this.weightKg === '' || this.weightKg === null) {
                this.stepError = this.validationMessages.weight_required || 'Required';
                return false;
            }
            const w = parseFloat(this.weightKg);
            if (!Number.isFinite(w)) {
                this.stepError = this.validationMessages.weight_numeric || 'Invalid number';
                return false;
            }
            if (w < 25 || w > 200) {
                this.stepError = this.validationMessages.weight_range || '25–200 kg';
                return false;
            }

            if (this.heightCm === '' || this.heightCm === null) {
                this.stepError = this.validationMessages.height_required || 'Required';
                return false;
            }
            const h = parseFloat(this.heightCm);
            if (!Number.isFinite(h)) {
                this.stepError = this.validationMessages.height_numeric || 'Invalid number';
                return false;
            }
            if (h < 120 || h > 220) {
                this.stepError = this.validationMessages.height_range || '120–220 cm';
                return false;
            }
            return true;
        }

        if (!this.answers[step.id]) {
            this.stepError = this.validationMessages.field_required || 'Required';
            return false;
        }

        return true;
    },

    chooseOption(featureKey, rawValue) {
        this.answers[featureKey] = rawValue;
        this.stepError = '';
        this.serverError = '';

        // Smooth auto-advance after brief visual feedback if not on last step
        if (this.currentIndex < this.totalSteps - 1) {
            setTimeout(() => {
                if (this.currentStep && this.currentStep.id === featureKey) {
                    this.nextStep();
                }
            }, 190);
        }
    },

    nextStep() {
        if (!this.validateCurrentStep()) return;
        if (this.currentIndex < this.totalSteps - 1) {
            this.currentIndex++;
            this.stepError = '';
        }
    },

    prevStep() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.stepError = '';
            this.serverError = '';
        }
    },

    jumpToStep(index) {
        if (index < this.currentIndex || this.isStepComplete(index)) {
            this.currentIndex = index;
            this.stepError = '';
        }
    },

    handleKeydown(event) {
        if (this.result || this.submitting) return;
        const step = this.currentStep;
        if (!step) return;

        if (event.key === 'Enter' && step.type === 'body') {
            event.preventDefault();
            if (this.currentIndex < this.totalSteps - 1) {
                this.nextStep();
            } else {
                this.submitForm();
            }
            return;
        }

        if (step.type === 'categorical' && Array.isArray(step.options)) {
            const num = parseInt(event.key, 10);
            if (num >= 1 && num <= step.options.length && document.activeElement?.tagName !== 'INPUT') {
                event.preventDefault();
                this.chooseOption(step.id, step.options[num - 1].value);
            }
        }
    },

    async submitForm() {
        if (!this.validateCurrentStep()) return;

        // Verify all steps are answered
        for (let i = 0; i < this.totalSteps; i++) {
            if (!this.isStepComplete(i)) {
                this.currentIndex = i;
                this.validateCurrentStep();
                return;
            }
        }

        this.submitting = true;
        this.serverError = '';

        const payload = { ...this.answers };
        const hasBodyStep = this.steps.some((s) => s.type === 'body');
        if (hasBodyStep) {
            payload.Weight_kg = parseFloat(this.weightKg);
            payload.Height_m = Math.round((parseFloat(this.heightCm) / 100) * 1000) / 1000;
        }

        try {
            const res = await fetch(this.predictUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                if (res.status === 422 && data.errors) {
                    const firstFieldErrors = Object.values(data.errors)[0];
                    this.serverError = Array.isArray(firstFieldErrors) ? firstFieldErrors[0] : data.message;
                } else {
                    this.serverError = data.message || 'Error';
                }
                return;
            }

            this.result = data;
            this.$nextTick(() => {
                const el = document.getElementById('hasil-skrining');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        } catch {
            this.serverError = config.offlineMessage || 'Service unavailable';
        } finally {
            this.submitting = false;
        }
    },

    resetScreening() {
        this.result = null;
        this.currentIndex = 0;
        this.stepError = '';
        this.serverError = '';
    },

    askAiAboutResult() {
        if (!this.result) return;
        window.dispatchEvent(
            new CustomEvent('ovara:open-chat', {
                detail: {
                    zone: this.result.zone,
                    zoneTitle: this.result.zone_badge || this.result.zone_title,
                    probability: this.result.probability,
                    percentage: this.result.percentage,
                    autoPrompt: config.askAiPrompt || '',
                },
            })
        );
    },
}));

/**
 * Floating Gemini AI Assistant Widget Controller
 */
Alpine.data('ovaraChat', (config) => ({
    open: false,
    loading: false,
    input: '',
    error: '',
    messages: [],
    resultContext: null,

    async init() {
        // Fetch existing session conversation
        try {
            const res = await fetch(config.historyUrl, {
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (res.ok) {
                const data = await res.json();
                if (Array.isArray(data.history)) {
                    this.messages = data.history;
                }
            }
        } catch {
            // Ignore initial history load failure
        }

        window.addEventListener('ovara:open-chat', (e) => {
            this.open = true;
            if (e.detail && e.detail.zone && typeof e.detail.probability === 'number') {
                this.resultContext = {
                    zone: e.detail.zone,
                    zoneTitle: e.detail.zoneTitle,
                    probability: e.detail.probability,
                    percentage: e.detail.percentage,
                };
                if (e.detail.autoPrompt) {
                    this.sendQuickPrompt(e.detail.autoPrompt);
                }
            }
            this.$nextTick(() => this.scrollToBottom());
        });
    },

    toggleChat() {
        this.open = !this.open;
        if (this.open) {
            this.$nextTick(() => {
                this.scrollToBottom();
                this.$refs.chatInput?.focus();
            });
        }
    },

    detachContext() {
        this.resultContext = null;
    },

    sendQuickPrompt(text) {
        if (this.loading) return;
        this.input = text;
        this.sendMessage();
    },

    async sendMessage() {
        const trimmed = this.input.trim();
        if (!trimmed || this.loading) return;

        this.error = '';
        this.input = '';
        this.messages.push({ role: 'user', text: trimmed });
        this.loading = true;
        this.$nextTick(() => this.scrollToBottom());

        const payload = {
            message: trimmed,
        };

        if (this.resultContext) {
            payload.context = {
                zone: this.resultContext.zone,
                probability: this.resultContext.probability,
            };
        }

        try {
            const res = await fetch(config.sendUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                this.error = data.message || config.fallbackError;
                // Keep user's typed message in input so they don't lose it
                this.messages.pop();
                this.input = trimmed;
                return;
            }

            if (Array.isArray(data.history)) {
                this.messages = data.history;
            } else if (data.reply) {
                this.messages.push({ role: 'assistant', text: data.reply });
            }
        } catch {
            this.error = config.fallbackError;
            this.messages.pop();
            this.input = trimmed;
        } finally {
            this.loading = false;
            this.$nextTick(() => this.scrollToBottom());
        }
    },

    async clearConversation() {
        try {
            await fetch(config.clearUrl, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': config.csrfToken,
                },
            });
        } catch {
            // Ignore network error
        }
        this.messages = [];
        this.error = '';
    },

    scrollToBottom() {
        const box = this.$refs.scrollBox;
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    },
}));

Alpine.start();

/**
 * Boot visual systems on DOMContentLoaded
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Restore scroll position seamlessly after language switch
    try {
        const savedScroll = sessionStorage.getItem('ovara_scroll_y');
        if (savedScroll !== null) {
            sessionStorage.removeItem('ovara_scroll_y');
            window.scrollTo({ top: parseFloat(savedScroll) || 0, behavior: 'instant' });
        }
    } catch {
        // Ignore
    }

    // 2. Living hormone molecules background
    initMolecules();

    // 3. Scroll-reveal observer
    const revealEls = document.querySelectorAll('[data-reveal]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );
        revealEls.forEach((el) => observer.observe(el));
    }

    // 4. Soft custom cursor halo (desktop fine pointer only)
    const halo = document.getElementById('cursor-halo');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (halo && finePointer && !reducedMotion) {
        let targetX = -100;
        let targetY = -100;
        let curX = -100;
        let curY = -100;
        let visible = false;

        window.addEventListener(
            'mousemove',
            (e) => {
                targetX = e.clientX;
                targetY = e.clientY;
                if (!visible) {
                    visible = true;
                    curX = targetX;
                    curY = targetY;
                    halo.style.opacity = '1';
                }
            },
            { passive: true }
        );

        document.addEventListener('mouseleave', () => {
            visible = false;
            halo.style.opacity = '0';
        });

        const stepHalo = () => {
            curX += (targetX - curX) * 0.22;
            curY += (targetY - curY) * 0.22;
            halo.style.transform = `translate3d(${(curX - 17).toFixed(1)}px, ${(curY - 17).toFixed(1)}px, 0)`;
            requestAnimationFrame(stepHalo);
        };
        requestAnimationFrame(stepHalo);
    }
});
