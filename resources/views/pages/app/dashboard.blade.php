{{-- Dashboard — mirrors solar/react pages/app/DashboardPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle" />

        {{-- KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-solar.kpi-card icon="users" accent="brand" titleKey="dashboard.leads"
                value="m.leads" hintExpr="$t('dashboard.newThisMonth', { n: m.newLeads })" />
            <x-solar.kpi-card icon="file-text" accent="info" titleKey="dashboard.proposalsSent"
                value="m.proposalsSent" hintExpr="$t('dashboard.awaitingReply')" />
            <x-solar.kpi-card icon="target" accent="success" titleKey="dashboard.conversion"
                value="$percent(m.conversion)" hintExpr="$t('dashboard.acceptedRatio')" />
            <x-solar.kpi-card icon="solar-panel" accent="warning" titleKey="dashboard.kwpSold"
                value="$kwp(m.kwpSold)" hintExpr="$t('dashboard.totalContracted')" />
        </div>

        {{-- Generation + proposals donut --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.generationTitle')"></h3>
                    <span class="text-sm font-semibold text-brand-600 dark:text-brand-400">
                        <span x-text="$kwh(m.totalGeneration)"></span>/<span x-text="$t('simulator.perMonthShort')"></span>
                    </span>
                </div>
                <div x-ref="genChart" wire:ignore></div>
            </div>

            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.proposalsByStatus')"></h3>
                <div x-ref="donut" wire:ignore></div>
            </div>
        </div>

        {{-- Impact cards --}}
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="surface-card flex items-center gap-4 rounded-2xl border p-5 shadow-theme-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="dollar" :size="22" /></span>
                <div><p class="text-sm text-muted" x-text="$t('dashboard.totalSavings')"></p><p class="text-xl font-bold text-heading" x-text="$compactCurrency(m.totalSavings)"></p></div>
            </div>
            <div class="surface-card flex items-center gap-4 rounded-2xl border p-5 shadow-theme-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/15"><x-icon name="zap" :size="22" /></span>
                <div><p class="text-sm text-muted" x-text="$t('dashboard.totalGeneration')"></p><p class="text-xl font-bold text-heading" x-text="$kwh(m.totalGeneration)"></p></div>
            </div>
            <div class="surface-card flex items-center gap-4 rounded-2xl border p-5 shadow-theme-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="leaf" :size="22" /></span>
                <div><p class="text-sm text-muted" x-text="$t('dashboard.co2Avoided')"></p><p class="text-xl font-bold text-heading"><span x-text="(m.co2Avoided / 1000).toFixed(1)"></span> t</p></div>
            </div>
        </div>

        {{-- Funnel + projects in progress --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.funnelTitle')"></h3>
                <div class="space-y-3">
                    <template x-for="step in funnel" :key="step.status">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-heading" x-text="$t('leadStatus.' + step.status)"></span>
                                <span class="tabular-nums text-muted"><span x-text="step.count"></span> · <span x-text="step.conv"></span>%</span>
                            </div>
                            <div class="h-7 w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                <div class="flex h-full items-center justify-end rounded-lg px-2 text-xs font-semibold text-white transition-all"
                                    :style="`width: ${step.width}%; background-color: ${step.color}`" x-text="step.count"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.projectsInProgress')"></h3>
                    <a href="{{ route('app.projects') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <template x-for="p in inProgress" :key="p.id">
                        <x-solar.project-row />
                    </template>
                </div>
                <div x-show="inProgress.length === 0" class="py-10 text-center text-sm text-muted" x-text="$t('projects.empty')"></div>
            </div>
        </div>

        {{-- Recent leads --}}
        <div class="mt-6 surface-card rounded-2xl border p-5 shadow-theme-sm">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentLeads')"></h3>
                <a href="{{ route('app.leads') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="grid gap-1 sm:grid-cols-2">
                <template x-for="lead in recentLeads" :key="lead.id">
                    <x-solar.lead-row />
                </template>
            </div>
        </div>
    </div>

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js" defer></script>
    @endpush

    @push('scripts')
    <script>
        function dashboardPage() {
            return {
                genChart: null,
                donutChart: null,
                get m() { return window.soHelpers.computeMetrics($store.solar.leads, $store.solar.proposals, $store.solar.systems); },
                get funnel() {
                    const h = window.soHelpers;
                    const steps = h.funnel($store.solar.leads);
                    const max = Math.max(1, ...steps.map((s) => s.count));
                    const first = steps[0]?.count || 1;
                    return steps.map((s) => ({
                        ...s,
                        width: Math.max(8, (s.count / max) * 100),
                        conv: Math.round((s.count / first) * 100),
                        color: h.getLeadStage(s.status).color,
                    }));
                },
                get inProgress() { return $store.solar.projects.filter((p) => p.status !== 'concluido').slice(0, 4); },
                get recentLeads() {
                    return [...$store.solar.leads].sort((a, b) => +new Date(b.createdAt) - +new Date(a.createdAt)).slice(0, 5);
                },
                advance(id) { $store.solar.advanceProjectStatus(id); $store.ui.notifySuccess($t('projects.advanced')); },
                openLead() {},
                init() {
                    if (typeof ApexCharts === 'undefined') return;
                    this.renderGen();
                    this.renderDonut();
                    this.$watch('$store.ui.darkMode', () => { this.destroy(); this.renderGen(); this.renderDonut(); });
                    this.$watch('$store.solar.proposals', () => this.refreshDonut());
                    this.$watch('$store.ui.lang', () => { this.destroy(); this.renderGen(); this.renderDonut(); });
                },
                genOptions() {
                    const h = window.soHelpers;
                    const data = h.generationSeries($store.solar.systems);
                    const base = window.soChart.base();
                    return {
                        ...base,
                        chart: { ...base.chart, type: 'area', height: 300 },
                        colors: ['#465fff'],
                        fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.02, shadeIntensity: 1, stops: [0, 95] } },
                        series: [{ name: $t('monitoring.generation'), data: data.map((d) => Math.round(d.value)) }],
                        xaxis: { categories: data.map((d) => h.formatMonth(d.date)) },
                        yaxis: { labels: { formatter: (v) => `${Math.round(v)}` } },
                        tooltip: { ...base.tooltip, y: { formatter: (v) => h.formatKwh(v) } },
                    };
                },
                donutOptions() {
                    const h = window.soHelpers;
                    const data = h.proposalsByStatus($store.solar.proposals);
                    const COLOR = { rascunho: '#98a2b3', enviada: '#465fff', aceita: '#12b76a', recusada: '#f04438' };
                    const base = window.soChart.base();
                    return {
                        ...base,
                        chart: { ...base.chart, type: 'donut', height: 320 },
                        series: data.map((d) => d.count),
                        labels: data.map((d) => $t('proposalStatus.' + d.status)),
                        colors: data.map((d) => COLOR[d.status]),
                        legend: { ...base.legend, position: 'bottom' },
                        stroke: { width: 0 },
                        plotOptions: { pie: { donut: { size: '68%', labels: { show: true, total: { show: true, label: $t('proposals.total'),
                            formatter: (w) => String(w.globals.seriesTotals.reduce((a, b) => a + b, 0)) } } } } },
                    };
                },
                renderGen() { this.genChart = new ApexCharts(this.$refs.genChart, this.genOptions()); this.genChart.render(); },
                renderDonut() { this.donutChart = new ApexCharts(this.$refs.donut, this.donutOptions()); this.donutChart.render(); },
                refreshDonut() { if (this.donutChart) this.donutChart.updateOptions(this.donutOptions()); },
                destroy() {
                    if (this.genChart) { this.genChart.destroy(); this.genChart = null; }
                    if (this.donutChart) { this.donutChart.destroy(); this.donutChart = null; }
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
