{{-- Organic Orbital Curve Section Divider ("Siklus" motif — never rigid straight lines) --}}
<div aria-hidden="true" class="relative w-full py-4 sm:py-6 overflow-hidden select-none pointer-events-none">
    <svg class="w-full h-12 sm:h-16 text-[var(--pink-deep)]" viewBox="0 0 1440 84" fill="none" preserveAspectRatio="none">
        <path
            d="{{ ($flip ?? false) ? 'M0 68 C 360 8, 1080 8, 1440 68' : 'M0 16 C 380 76, 1060 76, 1440 16' }}"
            stroke="currentColor"
            stroke-opacity="0.22"
            stroke-width="1.5"
            stroke-dasharray="6 6"
        />
        <path
            d="{{ ($flip ?? false) ? 'M120 74 C 480 22, 960 22, 1320 74' : 'M120 10 C 480 62, 960 62, 1320 10' }}"
            stroke="currentColor"
            stroke-opacity="0.12"
            stroke-width="1.2"
        />
    </svg>
    <div class="absolute inset-0 flex items-center justify-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[var(--surface)] border border-[var(--pink-border)] shadow-2xs">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-soft)]"></span>
            <span class="w-2 h-2 rounded-full bg-[var(--pink-deep)]"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-soft)]"></span>
        </span>
    </div>
</div>
