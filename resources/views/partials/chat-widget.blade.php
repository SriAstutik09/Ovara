@php
    $chatConfig = [
        'historyUrl' => route('chat.history', [], false),
        'sendUrl' => route('chat.send', [], false),
        'clearUrl' => route('chat.clear', [], false),
        'csrfToken' => csrf_token(),
        'fallbackError' => __('chat.error_unavailable'),
    ];
    $suggestions = __('chat.suggestions');
@endphp

<div
    id="tanya-ai"
    x-data="ovaraChat(@js($chatConfig))"
    class="fixed bottom-16 right-4 sm:bottom-[4.5rem] sm:right-6 z-50 flex flex-col items-end"
>
    {{-- Chat Panel --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-180"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="mb-3 w-[calc(100vw-2rem)] sm:w-[390px] max-h-[calc(100vh-9.5rem)] flex flex-col rounded-[1.75rem] bg-[var(--surface)] border border-[var(--pink-border)] shadow-2xl overflow-hidden"
        role="dialog"
        aria-label="{{ __('chat.title', ['brand' => __('brand.name')]) }}"
    >
        {{-- Chat Header --}}
        <div class="p-4 bg-[var(--surface-subtle)] border-b border-[var(--pink-border)] flex items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                {{-- Botanical/Pearl Avatar --}}
                <div class="w-10 h-10 rounded-full bg-[var(--pink-deep)] text-white flex items-center justify-center shadow-xs shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" stroke-dasharray="3 2"/>
                        <circle cx="12" cy="12" r="3" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-editorial text-base font-semibold text-[var(--text)] leading-tight">
                        {{ __('chat.title', ['brand' => __('brand.name')]) }}
                    </h3>
                    <p class="font-mono text-[10px] text-[var(--pink-deep)]">
                        {{ __('chat.online_badge') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button
                    type="button"
                    x-show="messages.length > 0"
                    @click="clearConversation()"
                    title="{{ __('chat.clear_history') }}"
                    aria-label="{{ __('chat.clear_history') }}"
                    class="p-2 rounded-full text-[var(--muted)] hover:text-[var(--red)] hover:bg-[var(--surface)] transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                    </svg>
                </button>
                <button
                    type="button"
                    @click="open = false"
                    aria-label="Close"
                    class="p-2 rounded-full text-[var(--muted)] hover:text-[var(--text)] hover:bg-[var(--surface)] transition-colors cursor-pointer"
                >
                    ✕
                </button>
            </div>
        </div>

        {{-- Active Screening Result Context Pill (Zone + Probability ONLY, zero personal answers) --}}
        <div
            x-cloak
            x-show="resultContext"
            class="px-4 py-2 bg-[var(--pink-soft)]/60 border-b border-[var(--pink-border)] flex items-center justify-between gap-2 text-[11px]"
        >
            <span class="font-medium text-[var(--text)] truncate">
                <span x-text="'{{ __('chat.context_attached', ['zone' => '__ZONE__', 'pct' => '__PCT__']) }}'.replace('__ZONE__', resultContext?.zoneTitle || '').replace('__PCT__', resultContext?.percentage ?? '')"></span>
            </span>
            <button
                type="button"
                @click="detachContext()"
                class="font-mono text-[10px] underline text-[var(--pink-deep)] shrink-0 cursor-pointer"
            >
                {{ __('chat.clear_context') }}
            </button>
        </div>

        {{-- Messages Scroll Area --}}
        <div x-ref="scrollBox" class="flex-1 overflow-y-auto p-4 space-y-3 max-h-[340px]" aria-live="polite">
            {{-- Initial Greeting --}}
            <div class="flex items-start gap-2.5">
                <div class="p-3.5 rounded-2xl rounded-tl-sm bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-xs sm:text-sm text-[var(--text)] leading-relaxed">
                    {{ __('chat.welcome', ['brand' => __('brand.name')]) }}
                </div>
            </div>

            {{-- Quick Suggestion Pills --}}
            <div x-show="messages.length === 0" class="pt-1 space-y-1.5">
                <p class="font-mono text-[10px] uppercase tracking-wider text-[var(--muted)]">
                    {{ __('chat.suggestions_label') }}
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($suggestions as $prompt)
                        <button
                            type="button"
                            @click="sendQuickPrompt(@js($prompt))"
                            class="text-left text-xs px-3 py-1.5 rounded-2xl bg-[var(--pink-soft)]/55 hover:bg-[var(--pink-soft)] text-[var(--text)] border border-[var(--pink-border)] transition-colors cursor-pointer"
                        >
                            {{ $prompt }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Conversation History --}}
            <template x-for="(msg, mIdx) in messages" :key="mIdx">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        :class="msg.role === 'user'
                            ? 'bg-[var(--pink-deep)] text-white rounded-2xl rounded-br-sm'
                            : 'bg-[var(--surface-subtle)] text-[var(--text)] border border-[var(--pink-border)] rounded-2xl rounded-tl-sm'"
                        class="max-w-[85%] px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed whitespace-pre-line"
                        x-text="msg.text"
                    ></div>
                </div>
            </template>

            {{-- Typing Indicator --}}
            <div x-cloak x-show="loading" class="flex justify-start">
                <div class="px-4 py-2.5 rounded-2xl rounded-tl-sm bg-[var(--surface-subtle)] border border-[var(--pink-border)] inline-flex items-center gap-2">
                    <span class="flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-deep)] animate-bounce"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-deep)] animate-bounce [animation-delay:120ms]"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-deep)] animate-bounce [animation-delay:240ms]"></span>
                    </span>
                    <span class="font-mono text-[11px] text-[var(--muted)]">{{ __('chat.typing') }}</span>
                </div>
            </div>

            {{-- Friendly Error Banner --}}
            <div x-cloak x-show="error" class="p-3 rounded-xl bg-[var(--pink-soft)]/60 border border-[var(--red)] text-xs text-[var(--text)]" x-text="error"></div>
        </div>

        {{-- Input Form & Mini Disclaimer --}}
        <form @submit.prevent="sendMessage()" class="p-3 bg-[var(--surface)] border-t border-[var(--pink-border)] space-y-2">
            <div class="flex items-center gap-2">
                <label for="ovara-chat-input" class="sr-only">{{ __('chat.placeholder') }}</label>
                <input
                    id="ovara-chat-input"
                    x-ref="chatInput"
                    type="text"
                    maxlength="800"
                    x-model="input"
                    :disabled="loading"
                    placeholder="{{ __('chat.placeholder') }}"
                    class="flex-1 px-3.5 py-2.5 rounded-full bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-xs sm:text-sm text-[var(--text)] focus:border-[var(--pink-deep)] focus:outline-none"
                >
                <button
                    type="submit"
                    :disabled="loading || !input.trim()"
                    class="px-4 py-2.5 rounded-full bg-[var(--pink-deep)] text-white text-xs sm:text-sm font-semibold disabled:opacity-45 cursor-pointer"
                >
                    {{ __('chat.send') }}
                </button>
            </div>
            <p class="text-[10px] text-[var(--muted)] leading-snug px-1">
                {{ __('chat.disclaimer') }}
            </p>
        </form>
    </div>

    {{-- Floating Launcher Bubble --}}
    <button
        type="button"
        @click="toggleChat()"
        :aria-expanded="open.toString()"
        class="group inline-flex items-center gap-2.5 pl-3.5 pr-4 py-3 rounded-full bg-[var(--pink-deep)] text-white shadow-lg hover:scale-105 transition-transform cursor-pointer"
    >
        <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
        </span>
        <span class="font-semibold text-sm">{{ __('chat.button_label') }}</span>
    </button>
</div>
