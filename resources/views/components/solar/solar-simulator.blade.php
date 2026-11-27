@props([
    'variant' => 'full',   // 'compact' (hero) | 'full' (/simulador)
    'showCta' => true,
])
{{-- Savings simulator — mirrors solar/react components/solar/SolarSimulator.tsx.
     Bound to $store.sim; renders a payback area chart via ApexCharts (CDN). --}}
@php($roofs = ['ceramico', 'metalico', 'laje', 'fibrocimento', 'solo'])
@php($full = $variant === 'full')
<div x-data="solarSimulator({ compact: {{ $full ? 'false' : 'true' }} })" class="grid gap-6 lg:grid-cols-2">
    {{-- Inputs --}}
    <div class="space-y-5">
        <div>
            <label class="mb-2 flex items-center justify-between text-sm font-medium text-heading">
                <span x-text="$t('simulator.billLabel')"></span>
                <span class="font-bold text-brand-600 dark:text-brand-400" x-text="$currency($store.sim.inputs.bill)"></span>
            </label>
            <input type="range" min="120" max="3000" step="10"
                :value="$store.sim.inputs.bill"
                @input="$store.sim.setBill($event.target.value)"
                class="w-full" :aria-label="$t('simulator.billLabel')" />
            <div class="mt-1 flex justify-between text-xs text-muted">
                <span x-text="$currency(120)"></span>
                <span x-text="$currency(3000)"></span>
            </div>
        </div>

        @if ($full)
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" for="sim-city" x-text="$t('simulator.cityLabel')"></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <x-icon name="map-pin" :size="16" />
                        </span>
                        <input id="sim-city" type="text"
                            :value="$store.sim.inputs.city"
                            @input="$store.sim.setCity($event.target.value)"
                            :placeholder="$t('simulator.cityPlaceholder')"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent pl-9 pr-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" for="sim-roof" x-text="$t('simulator.roofLabel')"></label>
                    <select id="sim-roof"
                        :value="$store.sim.inputs.roof"
                        @change="$store.sim.setRoof($event.target.value)"
                        class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                        @foreach ($roofs as $r)
                            <option value="{{ $r }}" x-text="$t('roof.{{ $r }}')"></option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        <div class="rounded-2xl border border-themed p-4">
            <div class="mb-3 flex items-center justify-between text-sm">
                <span class="font-medium text-heading" x-text="$t('simulator.projection')"></span>
                <span class="text-muted" x-text="$t('simulator.over25y')"></span>
            </div>
            <div x-ref="chart" wire:ignore></div>
        </div>
    </div>

    {{-- Results --}}
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-themed p-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-success-50 text-success-600 dark:bg-success-500/15">
                    <x-icon name="dollar" :size="18" />
                </span>
                <p class="mt-3 text-xs text-muted" x-text="$t('simulator.monthlySaving')"></p>
                <p class="text-lg font-bold text-heading" x-text="$currency($store.sim.result.monthlySaving)"></p>
            </div>
            <div class="rounded-2xl border border-themed p-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="clock" :size="18" />
                </span>
                <p class="mt-3 text-xs text-muted" x-text="$t('simulator.payback')"></p>
                <p class="text-lg font-bold text-heading" x-text="$payback($store.sim.result.paybackMonths)"></p>
            </div>
            <div class="rounded-2xl border border-themed p-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-warning-50 text-warning-600 dark:bg-warning-500/15">
                    <x-icon name="solar-panel" :size="18" />
                </span>
                <p class="mt-3 text-xs text-muted" x-text="$t('simulator.suggestedSize')"></p>
                <p class="text-lg font-bold text-heading" x-text="$kwp($store.sim.result.kwp)"></p>
                <p class="text-xs text-muted" x-text="$t('simulator.panelsCount', { n: $store.sim.result.panels })"></p>
            </div>
            <div class="rounded-2xl border border-themed p-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/15">
                    <x-icon name="zap" :size="18" />
                </span>
                <p class="mt-3 text-xs text-muted" x-text="$t('simulator.generation')"></p>
                <p class="text-lg font-bold text-heading" x-text="$kwh($store.sim.result.generation)"></p>
                <p class="text-xs text-muted" x-text="$t('simulator.perMonth')"></p>
            </div>
        </div>

        <div class="rounded-2xl bg-brand-500 p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-white/80" x-text="$t('simulator.saving25y')"></p>
                    <p class="text-2xl font-bold" x-text="$currency($store.sim.result.saving25y)"></p>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                    <x-icon name="trending-up" :size="24" />
                </span>
            </div>
            <p class="mt-2 flex items-center gap-1.5 text-sm text-white/80">
                <x-icon name="leaf" :size="15" />
                <span x-text="$t('simulator.co2PerYear', { kg: $store.sim.result.co2PerYear })"></span>
            </p>
        </div>

        @if ($showCta)
            <a href="{{ route('simulator') }}"
                class="focus-ring flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-gray-900 text-sm font-semibold text-white transition hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100">
                <span x-text="$t('simulator.becomeClient')"></span> <x-icon name="arrow-right" :size="18" />
            </a>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function solarSimulator({ compact }) {
        return {
            chart: null,
            init() {
                if (typeof ApexChart === 'undefined' && typeof ApexCharts === 'undefined') return;
                this.render();
                this.$watch('$store.sim.result', () => this.update());
                this.$watch('$store.ui.darkMode', () => { this.destroy(); this.render(); });
                this.$watch('$store.ui.lang', () => this.update());
            },
            options() {
                const h = window.soHelpers;
                const series = h.paybackSeries($store.sim.result);
                const base = window.soChart.base();
                return {
                    ...base,
                    chart: { ...base.chart, type: 'area', height: compact ? 90 : 200, sparkline: { enabled: compact } },
                    colors: ['#12b76a'],
                    fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.02, stops: [0, 95] } },
                    series: [{ name: $t('simulator.cumulativeSaving'), data: series.map((p) => Math.round(p.value)) }],
                    xaxis: { categories: series.map((p) => `${p.date}${$t('simulator.yearsShort')}`), labels: { show: !compact } },
                    yaxis: { labels: { show: !compact, formatter: (v) => h.formatCompactCurrency(v) } },
                    tooltip: { ...base.tooltip, y: { formatter: (v) => h.formatCurrency(v) } },
                    annotations: { yaxis: [{ y: 0, borderColor: '#98a2b3', strokeDashArray: 4 }] },
                };
            },
            render() {
                if (typeof ApexCharts === 'undefined') return;
                this.chart = new ApexCharts(this.$refs.chart, this.options());
                this.chart.render();
            },
            update() {
                if (this.chart) this.chart.updateOptions(this.options());
            },
            destroy() {
                if (this.chart) { this.chart.destroy(); this.chart = null; }
            },
        };
    }
</script>
@endpush
