{{-- How it works — mirrors solar/react pages/public/HowItWorksPage.tsx --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($steps = [
        ['icon' => 'sliders', 'key' => 'simulate'],
        ['icon' => 'file-text', 'key' => 'proposal'],
        ['icon' => 'shield-check', 'key' => 'homologation'],
        ['icon' => 'solar-panel', 'key' => 'install'],
        ['icon' => 'gauge', 'key' => 'monitor'],
    ])
    @php($faq = ['payback', 'maintenance', 'cloudy', 'lifespan', 'finance', 'night'])

    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('howItWorks.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('howItWorks.subtitle')"></p>
        </div>

        <ol class="mt-12 space-y-5">
            @foreach ($steps as $i => $s)
                <li class="surface-card flex gap-4 rounded-2xl border p-5 shadow-theme-sm">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="{{ $s['icon'] }}" :size="22" />
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-brand-500" x-text="$t('howItWorks.step', { n: {{ $i + 1 }} })"></p>
                        <h3 class="mt-0.5 text-base font-semibold text-heading" x-text="$t('howItWorks.steps.{{ $s['key'] }}.title')"></h3>
                        <p class="mt-1 text-sm text-muted" x-text="$t('howItWorks.steps.{{ $s['key'] }}.desc')"></p>
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="mt-16" x-data="{ open: 0 }">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('howItWorks.faqTitle')"></h2>
            <div class="mt-6 space-y-3">
                @foreach ($faq as $i => $q)
                    <div class="surface-card overflow-hidden rounded-2xl border">
                        <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                            <span class="text-sm font-medium text-heading" x-text="$t('howItWorks.faq.{{ $q }}.q')"></span>
                            <span class="text-muted transition" :class="open === {{ $i }} ? 'rotate-180' : ''"><x-icon name="chevron-down" :size="18" /></span>
                        </button>
                        <p x-show="open === {{ $i }}" x-collapse class="border-t border-themed px-5 py-4 text-sm text-muted" x-text="$t('howItWorks.faq.{{ $q }}.a')"></p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('simulator') }}"
                class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="sliders" :size="18" /> <span x-text="$t('howItWorks.cta')"></span>
            </a>
        </div>
    </div>
</x-layout.public>
