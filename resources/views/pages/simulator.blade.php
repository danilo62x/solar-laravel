{{-- Simulator — mirrors solar/react pages/public/SimulatorPage.tsx --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ leadOpen: false }">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                <x-icon name="sliders" :size="15" /> <span x-text="$t('simulatorPage.badge')"></span>
            </span>
            <h1 class="mt-4 text-title-sm font-bold text-heading" x-text="$t('simulatorPage.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('simulatorPage.subtitle')"></p>
        </div>

        <div class="surface-card mt-10 rounded-3xl border p-6 shadow-theme-lg md:p-8">
            <x-solar.solar-simulator variant="full" :show-cta="false" />

            <div class="mt-8 flex flex-col items-center gap-3 border-t border-themed pt-6 sm:flex-row sm:justify-between">
                <p class="text-sm text-muted" x-text="$t('simulatorPage.disclaimer')"></p>
                <button type="button" @click="leadOpen = true; $dispatch('lead-open')"
                    class="focus-ring inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
                    <x-icon name="send" :size="18" /> <span x-text="$t('simulatorPage.requestProposal')"></span>
                </button>
            </div>
        </div>

        <x-solar.lead-form-modal origin="site" />
    </div>

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js" defer></script>
    @endpush
</x-layout.public>
