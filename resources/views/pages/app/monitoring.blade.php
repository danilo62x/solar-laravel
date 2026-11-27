{{-- Monitoring — mirrors solar/react pages/app/MonitoringPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="monitoringPage()">
        <x-app.page-header title="monitoring.title" subtitle="monitoring.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.monitoring']]" />

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-solar.kpi-card icon="solar-panel" accent="brand" titleKey="monitoring.plants" value="$store.solar.systems.length" />
            <x-solar.kpi-card icon="zap" accent="warning" titleKey="monitoring.installedPower" value="$kwp(totals.power)" />
            <x-solar.kpi-card icon="trending-up" accent="info" titleKey="monitoring.monthlyGen" value="$kwh(totals.monthly)" />
            <x-solar.kpi-card icon="gauge" accent="success" titleKey="monitoring.avgPerformance" value="$percent(totals.avgPerf)" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Plant list --}}
            <div class="surface-card rounded-2xl border p-4 shadow-theme-sm">
                <h3 class="mb-3 px-1 text-base font-semibold text-heading" x-text="$t('monitoring.plantList')"></h3>
                <div class="space-y-1.5">
                    <template x-for="sys in $store.solar.systems" :key="sys.id">
                        <button type="button" @click="selectId = sys.id"
                            class="flex w-full items-center gap-3 rounded-xl border p-3 text-left transition"
                            :class="selected && selected.id === sys.id ? 'border-brand-300 bg-brand-50/60 dark:bg-brand-500/10' : 'border-transparent hover:bg-gray-50 dark:hover:bg-white/5'">
                            <span class="flex h-2.5 w-2.5 shrink-0 rounded-full" :class="sys.performance >= 92 ? 'bg-success-500' : sys.performance >= 80 ? 'bg-warning-500' : 'bg-error-500'"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="sys.client"></p>
                                <p class="truncate text-xs text-muted"><span x-text="sys.city"></span> · <span x-text="$kwp(sys.kwp)"></span></p>
                            </div>
                            <span class="text-xs font-semibold text-heading" x-text="$percent(sys.performance, 0)"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Selected plant detail --}}
            <div class="space-y-6 lg:col-span-2" x-show="selected">
                <template x-if="selected">
                    <div class="space-y-6">
                        <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-base font-semibold text-heading" x-text="selected.client"></h3>
                                    <p class="text-xs text-muted"><span x-text="selected.city"></span> · <span x-text="selected.panels"></span> <span x-text="$t('proposals.panels')"></span> · <span x-text="selected.inverter"></span></p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-xs text-muted">
                                    <x-icon name="plug" :size="14" /> <span x-text="$t('monitoring.onlineSince', { date: $date(selected.onlineSince) })"></span>
                                </span>
                            </div>
                            <div x-ref="genChart" wire:ignore></div>
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                                <h3 class="mb-2 text-base font-semibold text-heading" x-text="$t('monitoring.performance')"></h3>
                                <div x-ref="gauge" wire:ignore></div>
                                <div class="mt-2 grid grid-cols-2 gap-3 text-center text-sm">
                                    <div><p class="text-xs text-muted" x-text="$t('monitoring.today')"></p><p class="font-semibold text-heading" x-text="$kwh(selected.dailyKwh)"></p></div>
                                    <div><p class="text-xs text-muted" x-text="$t('monitoring.thisMonth')"></p><p class="font-semibold text-heading" x-text="$kwh(selected.monthlyKwh)"></p></div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center gap-4 rounded-2xl bg-success-50 p-4 dark:bg-success-500/10">
                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-success-500/15 text-success-600 dark:text-success-500"><x-icon name="leaf" :size="24" /></span>
                                    <div>
                                        <p class="text-sm text-muted" x-text="$t('monitoring.co2Avoided')"></p>
                                        <p class="text-xl font-bold text-heading" x-text="$co2(selected.co2Avoided)"></p>
                                        <p class="text-xs text-muted" x-text="$t('monitoring.treesEquiv', { n: Math.round(selected.co2Avoided / 21.77) })"></p>
                                    </div>
                                </div>
                                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                                    <p class="text-sm text-muted" x-text="$t('monitoring.accumulated')"></p>
                                    <p class="mt-1 text-xl font-bold text-heading" x-text="$kwh(selected.totalKwh)"></p>
                                    <div class="mt-3 flex items-center gap-2 border-t border-themed pt-3">
                                        <x-icon name="dollar" :size="18" class="text-success-600" />
                                        <div>
                                            <p class="text-xs text-muted" x-text="$t('monitoring.savingsAccum')"></p>
                                            <p class="text-sm font-semibold text-heading" x-text="$currency(selected.savings)"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js" defer></script>
    @endpush

    @push('scripts')
    <script>
        function monitoringPage() {
            return {
                selectId: ($store.solar.systems[0] || {}).id || '',
                genChart: null,
                gaugeChart: null,
                get selected() {
                    const sys = $store.solar.systems;
                    return sys.find((s) => s.id === this.selectId) || sys[0] || null;
                },
                get totals() {
                    const sys = $store.solar.systems;
                    return {
                        power: sys.reduce((s, m) => s + m.kwp, 0),
                        monthly: sys.reduce((s, m) => s + m.monthlyKwh, 0),
                        savings: sys.reduce((s, m) => s + m.savings, 0),
                        avgPerf: sys.length ? sys.reduce((s, m) => s + m.performance, 0) / sys.length : 0,
                    };
                },
                init() {
                    if (typeof ApexCharts === 'undefined' || !this.selected) return;
                    this.renderGen();
                    this.renderGauge();
                    this.$watch('selectId', () => { this.refresh(); });
                    this.$watch('$store.ui.darkMode', () => { this.destroy(); this.renderGen(); this.renderGauge(); });
                    this.$watch('$store.ui.lang', () => this.refresh());
                },
                genOptions() {
                    const h = window.soHelpers;
                    const data = h.dailySeries(this.selected, 30);
                    const base = window.soChart.base();
                    return {
                        ...base,
                        chart: { ...base.chart, type: 'area', height: 280 },
                        colors: ['#465fff'],
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.02, shadeIntensity: 1, stops: [0, 95] } },
                        series: [{ name: $t('monitoring.generation'), data: data.map((d) => Math.round(d.value)) }],
                        xaxis: { categories: data.map((d) => h.formatDay(d.date)), tickAmount: 6 },
                        yaxis: { labels: { formatter: (v) => `${Math.round(v)}` } },
                        tooltip: { ...base.tooltip, y: { formatter: (v) => h.formatKwh(v) } },
                    };
                },
                gaugeOptions() {
                    const v = this.selected.performance;
                    const color = v >= 92 ? '#12b76a' : v >= 80 ? '#f79009' : '#f04438';
                    const base = window.soChart.base();
                    return {
                        ...base,
                        chart: { ...base.chart, type: 'radialBar', height: 240 },
                        colors: [color],
                        series: [Math.round(v * 10) / 10],
                        labels: [$t('monitoring.performance')],
                        plotOptions: { radialBar: { hollow: { size: '62%' }, track: { background: 'rgba(102,112,133,0.15)' },
                            dataLabels: { name: { offsetY: 22, fontSize: '13px' }, value: { offsetY: -12, fontSize: '28px', fontWeight: 700, formatter: (x) => `${Math.round(Number(x) * 10) / 10}%` } } } },
                        stroke: { lineCap: 'round' },
                    };
                },
                renderGen() { this.genChart = new ApexCharts(this.$refs.genChart, this.genOptions()); this.genChart.render(); },
                renderGauge() { this.gaugeChart = new ApexCharts(this.$refs.gauge, this.gaugeOptions()); this.gaugeChart.render(); },
                refresh() {
                    if (this.genChart) this.genChart.updateOptions(this.genOptions());
                    if (this.gaugeChart) this.gaugeChart.updateOptions(this.gaugeOptions());
                },
                destroy() {
                    if (this.genChart) { this.genChart.destroy(); this.genChart = null; }
                    if (this.gaugeChart) { this.gaugeChart.destroy(); this.gaugeChart = null; }
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
