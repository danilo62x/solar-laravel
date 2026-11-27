{{-- Home — mirrors solar/react pages/public/HomePage.tsx --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($benefits = [
        ['icon' => 'dollar', 'key' => 'savings'],
        ['icon' => 'leaf', 'key' => 'clean'],
        ['icon' => 'trending-up', 'key' => 'valorization'],
        ['icon' => 'shield-check', 'key' => 'warranty'],
    ])
    @php($steps = [
        ['icon' => 'sliders', 'key' => 'simulate'],
        ['icon' => 'file-text', 'key' => 'proposal'],
        ['icon' => 'solar-panel', 'key' => 'install'],
        ['icon' => 'gauge', 'key' => 'monitor'],
    ])
    @php($testimonials = [
        ['name' => 'Marina Almeida', 'city' => 'Campinas/SP', 'key' => 't1'],
        ['name' => 'Rafael Costa', 'city' => 'Curitiba/PR', 'key' => 't2'],
        ['name' => 'Beatriz Oliveira', 'city' => 'Goiânia/GO', 'key' => 't3'],
    ])

    {{-- Hero + quick simulator --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-warning-50/60 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24 lg:px-8">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="sun" :size="15" /> <span x-text="$t('landing.hero.badge')"></span>
                </span>
                <h1 class="mt-5 text-title-md font-bold leading-tight text-heading sm:text-title-lg" x-text="$t('landing.hero.title')"></h1>
                <p class="mt-5 max-w-lg text-lg text-muted" x-text="$t('landing.hero.subtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('simulator') }}"
                        class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white shadow-theme-md transition hover:bg-brand-600">
                        <x-icon name="sliders" :size="18" /> <span x-text="$t('landing.hero.ctaPrimary')"></span>
                    </a>
                    <a href="{{ route('how-it-works') }}"
                        class="inline-flex h-12 items-center gap-2 rounded-xl border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <span x-text="$t('landing.hero.ctaSecondary')"></span>
                    </a>
                </div>
                <div class="mt-8 flex flex-wrap gap-6 text-sm text-muted">
                    <div><p class="text-2xl font-bold text-heading">+2.400</p><p class="text-xs text-muted" x-text="$t('landing.hero.statPlants')"></p></div>
                    <div><p class="text-2xl font-bold text-heading">38 MWp</p><p class="text-xs text-muted" x-text="$t('landing.hero.statPower')"></p></div>
                    <div><p class="text-2xl font-bold text-heading">R$ 14M</p><p class="text-xs text-muted" x-text="$t('landing.hero.statSaved')"></p></div>
                </div>
            </div>

            <div class="surface-card rounded-3xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 text-white">
                        <x-icon name="zap" :size="18" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-heading" x-text="$t('landing.hero.simTitle')"></p>
                        <p class="text-xs text-muted" x-text="$t('landing.hero.simSubtitle')"></p>
                    </div>
                </div>
                <x-solar.solar-simulator variant="compact" :show-cta="true" />
            </div>
        </div>
    </section>

    {{-- Benefits --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.benefits.title')"></h2>
            <p class="mt-3 text-muted" x-text="$t('landing.benefits.subtitle')"></p>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($benefits as $b)
                <div class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $b['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('landing.benefits.{{ $b['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('landing.benefits.{{ $b['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section class="border-y border-themed bg-gray-50/60 dark:bg-gray-900/40">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.steps.title')"></h2>
                <p class="mt-3 text-muted" x-text="$t('landing.steps.subtitle')"></p>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => $s)
                    <div class="relative">
                        <div class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                            <div class="flex items-center justify-between">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500 text-white">
                                    <x-icon name="{{ $s['icon'] }}" :size="22" />
                                </span>
                                <span class="text-3xl font-bold text-gray-200 dark:text-gray-700">{{ $i + 1 }}</span>
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('landing.steps.{{ $s['key'] }}.title')"></h3>
                            <p class="mt-2 text-sm text-muted" x-text="$t('landing.steps.{{ $s['key'] }}.desc')"></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('landing.testimonials.title')"></h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($testimonials as $tm)
                <figure class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                    <x-icon name="quote" :size="28" class="text-brand-300" />
                    <blockquote class="mt-3 text-sm text-body" x-text="$t('landing.testimonials.{{ $tm['key'] }}')"></blockquote>
                    <figcaption class="mt-4 flex items-center gap-3 border-t border-themed pt-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15">
                            <x-icon name="user" :size="18" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-heading">{{ $tm['name'] }}</p>
                            <p class="text-xs text-muted">{{ $tm['city'] }}</p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center text-white">
            <div class="absolute -top-16 -right-10 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
            <h2 class="text-title-sm font-bold" x-text="$t('landing.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-white/80" x-text="$t('landing.cta.subtitle')"></p>
            <a href="{{ route('simulator') }}"
                class="mt-7 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-gray-100">
                <x-icon name="sliders" :size="18" /> <span x-text="$t('landing.cta.button')"></span>
            </a>
        </div>
    </section>

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js" defer></script>
    @endpush
</x-layout.public>
