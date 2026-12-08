/**
 * Living Hormone Molecules Background System (2D Canvas)
 * - Drifting multi-atom organic molecules with hormone labels (LH, FSH, Androgen, Insulin, Estrogen)
 * - Denser in hero zone, responds softly to cursor & scroll velocity
 * - Transient pairing bonds between nearby molecules
 * - Adaptive count, DPR-capped, visibility-paused, respects prefers-reduced-motion
 */

const HORMONE_LABELS = ['LH', 'FSH', 'Androgen', 'Insulin', 'Estrogen'];

export function initMolecules() {
    const canvas = document.getElementById('molecules-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) return;

    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reducedMotion = reducedMotionQuery.matches;

    let width = window.innerWidth;
    let height = window.innerHeight;
    let dpr = Math.min(window.devicePixelRatio || 1, 1.75);

    let animFrameId = null;
    let isTabVisible = !document.hidden;
    let lastScrollY = window.scrollY;
    let scrollBoost = 1;

    const pointer = {
        x: -9999,
        y: -9999,
        active: false,
    };

    function getPalette() {
        const isDark = document.documentElement.classList.contains('dark');
        return isDark
            ? {
                  core: 'rgba(240, 80, 138, 0.42)',
                  satellite: 'rgba(255, 217, 227, 0.30)',
                  bond: 'rgba(240, 80, 138, 0.24)',
                  transientBond: 'rgba(255, 77, 99, 0.28)',
                  pillBg: 'rgba(42, 17, 25, 0.72)',
                  pillBorder: 'rgba(240, 80, 138, 0.36)',
                  pillText: 'rgba(255, 234, 240, 0.78)',
              }
            : {
                  core: 'rgba(216, 27, 96, 0.26)',
                  satellite: 'rgba(255, 165, 192, 0.42)',
                  bond: 'rgba(216, 27, 96, 0.18)',
                  transientBond: 'rgba(200, 16, 46, 0.20)',
                  pillBg: 'rgba(255, 255, 255, 0.80)',
                  pillBorder: 'rgba(216, 27, 96, 0.24)',
                  pillText: 'rgba(125, 77, 91, 0.86)',
              };
    }

    let palette = getPalette();
    let molecules = [];

    function createMolecule(index, total) {
        // Bias ~55% of molecules into the upper/hero region so hero feels richer
        const inUpperBias = index < Math.ceil(total * 0.55);
        const yRange = inUpperBias ? height * 0.58 : height;
        const satCount = 1 + (index % 3);
        const satellites = [];

        for (let s = 0; s < satCount; s++) {
            satellites.push({
                dist: 12 + Math.random() * 13,
                angle: (Math.PI * 2 * s) / satCount + Math.random() * 0.6,
                radius: 2.2 + Math.random() * 2.1,
                spin: (Math.random() - 0.5) * 0.008,
            });
        }

        const hasLabel = index < HORMONE_LABELS.length || (total >= 18 && index < HORMONE_LABELS.length * 2 && index % 2 === 0);
        const label = hasLabel ? HORMONE_LABELS[index % HORMONE_LABELS.length] : null;

        return {
            x: Math.random() * width,
            y: Math.random() * yRange,
            vx: (Math.random() - 0.5) * 0.34,
            vy: (Math.random() - 0.5) * 0.28,
            baseRadius: label ? 5.2 : 3.8 + Math.random() * 1.8,
            phase: Math.random() * Math.PI * 2,
            waveAmp: 0.12 + Math.random() * 0.18,
            satellites,
            label,
        };
    }

    function rebuildMolecules() {
        const isMobile = width < 768;
        const count = reducedMotion ? (isMobile ? 6 : 10) : isMobile ? 11 : 24;
        molecules = Array.from({ length: count }, (_, i) => createMolecule(i, count));
    }

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 1.75);
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        rebuildMolecules();
        if (reducedMotion) {
            drawFrame(0, false);
        }
    }

    function drawFrame(time, animatePhysics = true) {
        ctx.clearRect(0, 0, width, height);

        if (animatePhysics) {
            scrollBoost += (1 - scrollBoost) * 0.06;
        }

        // Update positions
        for (let i = 0; i < molecules.length; i++) {
            const m = molecules[i];

            if (animatePhysics) {
                m.phase += 0.012;
                const waveX = Math.cos(m.phase) * m.waveAmp;
                const waveY = Math.sin(m.phase * 0.85) * m.waveAmp;

                // Soft cursor interaction: gentle orbital pull at medium distance, soft push when very close
                if (pointer.active) {
                    const dx = m.x - pointer.x;
                    const dy = m.y - pointer.y;
                    const distSq = dx * dx + dy * dy;
                    if (distSq < 32400 && distSq > 1) {
                        const dist = Math.sqrt(distSq);
                        const nx = dx / dist;
                        const ny = dy / dist;
                        if (dist < 75) {
                            const repel = ((75 - dist) / 75) * 0.55;
                            m.x += nx * repel;
                            m.y += ny * repel;
                        } else {
                            const swirl = ((180 - dist) / 180) * 0.22;
                            m.x += (-ny * 0.65 - nx * 0.35) * swirl;
                            m.y += (nx * 0.65 - ny * 0.35) * swirl;
                        }
                    }
                }

                m.x += (m.vx + waveX) * scrollBoost;
                m.y += (m.vy + waveY) * scrollBoost;

                // Soft bounce at viewport edges
                const pad = 26;
                if (m.x < pad) {
                    m.x = pad;
                    m.vx = Math.abs(m.vx);
                } else if (m.x > width - pad) {
                    m.x = width - pad;
                    m.vx = -Math.abs(m.vx);
                }

                if (m.y < pad) {
                    m.y = pad;
                    m.vy = Math.abs(m.vy);
                } else if (m.y > height - pad) {
                    m.y = height - pad;
                    m.vy = -Math.abs(m.vy);
                }

                for (let s = 0; s < m.satellites.length; s++) {
                    m.satellites[s].angle += m.satellites[s].spin * scrollBoost;
                }
            }
        }

        // Transient intermolecular bonds when two molecules drift close together
        const pairMaxDist = 115;
        ctx.lineWidth = 1;
        for (let i = 0; i < molecules.length; i++) {
            for (let j = i + 1; j < molecules.length; j++) {
                const a = molecules[i];
                const b = molecules[j];
                const dx = b.x - a.x;
                const dy = b.y - a.y;
                const d2 = dx * dx + dy * dy;
                if (d2 < pairMaxDist * pairMaxDist) {
                    const dist = Math.sqrt(d2);
                    const alpha = (1 - dist / pairMaxDist) * 0.28;
                    ctx.strokeStyle = palette.transientBond;
                    ctx.globalAlpha = alpha * 3;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();

                    // Gentle separation spring so paired molecules kiss & drift apart organically
                    if (animatePhysics && dist < 52 && dist > 1) {
                        const push = ((52 - dist) / 52) * 0.012;
                        a.vx -= (dx / dist) * push;
                        a.vy -= (dy / dist) * push;
                        b.vx += (dx / dist) * push;
                        b.vy += (dy / dist) * push;
                    }
                }
            }
        }
        ctx.globalAlpha = 1;

        // Draw each molecule (bonds -> satellites -> core -> optional hormone pill)
        ctx.font = '500 10px "JetBrains Mono", monospace';
        ctx.textBaseline = 'middle';

        for (let i = 0; i < molecules.length; i++) {
            const m = molecules[i];

            // Intramolecular covalent bonds & satellite atoms
            for (let s = 0; s < m.satellites.length; s++) {
                const sat = m.satellites[s];
                const sx = m.x + Math.cos(sat.angle) * sat.dist;
                const sy = m.y + Math.sin(sat.angle) * sat.dist;

                ctx.strokeStyle = palette.bond;
                ctx.lineWidth = 1.1;
                ctx.beginPath();
                ctx.moveTo(m.x, m.y);
                ctx.lineTo(sx, sy);
                ctx.stroke();

                ctx.fillStyle = palette.satellite;
                ctx.beginPath();
                ctx.arc(sx, sy, sat.radius, 0, Math.PI * 2);
                ctx.fill();
            }

            // Core atom
            ctx.fillStyle = palette.core;
            ctx.beginPath();
            ctx.arc(m.x, m.y, m.baseRadius, 0, Math.PI * 2);
            ctx.fill();

            // Hormone tag pill
            if (m.label) {
                const textWidth = ctx.measureText(m.label).width;
                const px = m.x + m.baseRadius + 7;
                const py = m.y - 9;
                const pw = textWidth + 11;
                const ph = 18;

                ctx.fillStyle = palette.pillBg;
                ctx.strokeStyle = palette.pillBorder;
                ctx.lineWidth = 0.9;
                ctx.beginPath();
                ctx.roundRect(px, py, pw, ph, 9);
                ctx.fill();
                ctx.stroke();

                ctx.fillStyle = palette.pillText;
                ctx.fillText(m.label, px + 5.5, py + ph / 2 + 0.5);
            }
        }
    }

    function loop(timestamp) {
        if (!isTabVisible || reducedMotion) {
            animFrameId = null;
            return;
        }
        drawFrame(timestamp, true);
        animFrameId = window.requestAnimationFrame(loop);
    }

    function startLoopIfAllowed() {
        if (reducedMotion) {
            if (animFrameId) {
                cancelAnimationFrame(animFrameId);
                animFrameId = null;
            }
            drawFrame(0, false);
            return;
        }
        if (isTabVisible && !animFrameId) {
            animFrameId = window.requestAnimationFrame(loop);
        }
    }

    window.addEventListener('resize', resize, { passive: true });

    window.addEventListener(
        'mousemove',
        (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
            pointer.active = true;
        },
        { passive: true }
    );

    window.addEventListener('mouseleave', () => {
        pointer.active = false;
    });

    window.addEventListener(
        'scroll',
        () => {
            const delta = Math.abs(window.scrollY - lastScrollY);
            lastScrollY = window.scrollY;
            scrollBoost = Math.min(2.35, scrollBoost + delta * 0.012);
        },
        { passive: true }
    );

    document.addEventListener('visibilitychange', () => {
        isTabVisible = !document.hidden;
        if (isTabVisible) {
            startLoopIfAllowed();
        } else if (animFrameId) {
            cancelAnimationFrame(animFrameId);
            animFrameId = null;
        }
    });

    window.addEventListener('ovara:theme-changed', () => {
        palette = getPalette();
        if (reducedMotion) {
            drawFrame(0, false);
        }
    });

    reducedMotionQuery.addEventListener('change', (e) => {
        reducedMotion = e.matches;
        rebuildMolecules();
        startLoopIfAllowed();
    });

    resize();
    startLoopIfAllowed();
}
