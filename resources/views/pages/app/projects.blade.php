{{-- Projects — mirrors solar/react pages/app/ProjectsPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['homologacao', 'instalacao', 'concluido'])
    @php($timeline = [
        ['id' => 'homologacao', 'icon' => 'file-text'],
        ['id' => 'instalacao', 'icon' => 'solar-panel'],
        ['id' => 'concluido', 'icon' => 'check-circle'],
    ])

    <div x-data="projectsPage()">
        <x-app.page-header title="projects.title" subtitle="projects.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.projects']]" />

        {{-- Status filter cards --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            @foreach ($statuses as $st)
                <button type="button" @click="statusFilter = statusFilter === '{{ $st }}' ? '' : '{{ $st }}'"
                    class="surface-card flex items-center justify-between rounded-2xl border p-5 text-left shadow-theme-sm transition"
                    :class="statusFilter === '{{ $st }}' ? 'border-brand-400 ring-1 ring-brand-300' : ''">
                    <div>
                        <p class="text-sm text-muted" x-text="$t('projectStatus.{{ $st }}')"></p>
                        <p class="mt-1 text-2xl font-bold text-heading" x-text="counts['{{ $st }}']"></p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('project', '{{ $st }}')">
                        <span x-text="$t('projectStatus.{{ $st }}')"></span>
                    </span>
                </button>
            @endforeach
        </div>

        <div x-show="filtered.length > 0" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="p in filtered" :key="p.id">
                <div @click="detail = p" role="button" tabindex="0" class="cursor-pointer">
                    <x-solar.project-row />
                </div>
            </template>
        </div>
        <div x-show="filtered.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="solar-panel" :size="28" /></span>
            <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('projects.empty')"></h3>
        </div>

        {{-- Detail drawer --}}
        <div x-show="detail" x-cloak class="fixed inset-0 z-[80] flex" @keydown.escape.window="detail = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="detail = null"></div>
            <div class="surface-card relative ml-auto flex h-full w-full max-w-md flex-col border shadow-theme-xl" x-transition>
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('projects.detailTitle')"></h3>
                    <button type="button" @click="detail = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="flex-1 overflow-y-auto px-5 py-5">
                    <template x-if="detail">
                        <div class="space-y-6">
                            <div>
                                <p class="text-lg font-semibold text-heading" x-text="detail.client"></p>
                                <p class="text-sm text-muted"><span x-text="detail.city"></span> · <span x-text="$kwp(detail.kwp)"></span> · <span x-text="detail.team"></span></p>
                            </div>
                            <div class="rounded-2xl border border-themed p-5">
                                <p class="mb-4 text-sm font-medium text-heading" x-text="$t('projects.timeline')"></p>
                                <ol class="space-y-4">
                                    @foreach ($timeline as $i => $step)
                                        <li class="flex items-start gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
                                                :class="timelineDot(detail.status, {{ $i }})">
                                                <x-icon name="{{ $step['icon'] }}" :size="16" />
                                            </span>
                                            <div>
                                                <p class="text-sm font-medium" :class="timelineReached(detail.status, {{ $i }}) ? 'text-heading' : 'text-muted'" x-text="$t('projectStatus.{{ $step['id'] }}')"></p>
                                                <p class="text-xs text-muted" x-text="$t('projectTimeline.{{ $step['id'] }}')"></p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                            <div class="surface-card rounded-xl border p-4 text-sm">
                                <div class="flex justify-between border-b border-themed py-2"><span class="text-muted" x-text="$t('projects.start')"></span><span class="font-medium text-heading" x-text="$date(detail.startDate)"></span></div>
                                <div class="flex justify-between py-2"><span class="text-muted" x-text="$t('projects.end')"></span><span class="font-medium text-heading" x-text="$date(detail.endDate)"></span></div>
                            </div>
                            <button type="button" x-show="detail.status !== 'concluido'" @click="advance(detail.id); detail = null"
                                class="focus-ring inline-flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('projects.advance')"></button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function projectsPage() {
            return {
                statusFilter: '',
                detail: null,
                get filtered() {
                    const all = $store.solar.projects;
                    return this.statusFilter ? all.filter((p) => p.status === this.statusFilter) : all;
                },
                get counts() {
                    const ps = $store.solar.projects;
                    return {
                        homologacao: ps.filter((p) => p.status === 'homologacao').length,
                        instalacao: ps.filter((p) => p.status === 'instalacao').length,
                        concluido: ps.filter((p) => p.status === 'concluido').length,
                    };
                },
                advance(id) { $store.solar.advanceProjectStatus(id); $store.ui.notifySuccess($t('projects.advanced')); },
                _idx(status) { return ['homologacao', 'instalacao', 'concluido'].indexOf(status); },
                timelineReached(status, i) { return i <= this._idx(status); },
                timelineDot(status, i) {
                    const cur = this._idx(status);
                    if (i < cur) return 'bg-success-500 text-white';
                    if (i === cur) return 'bg-brand-500 text-white';
                    return 'bg-gray-100 text-gray-400 dark:bg-gray-800';
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
