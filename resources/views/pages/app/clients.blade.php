{{-- Clients — mirrors solar/react pages/app/ClientsPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="clientsPage()">
        <x-app.page-header title="clients.title" subtitle="clients.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.clients']]" />

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed">
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('clients.name')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('clients.city')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('clients.phone')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('clients.since')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="c in $store.solar.clients" :key="c.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3"><p class="font-medium text-heading" x-text="c.name"></p><p class="text-xs text-muted" x-text="c.email"></p></td>
                                <td class="px-5 py-3 text-body"><span x-text="c.city"></span>/<span x-text="c.state"></span></td>
                                <td class="px-5 py-3 text-body" x-text="c.phone"></td>
                                <td class="px-5 py-3 text-body" x-text="$date(c.since)"></td>
                                <td class="px-5 py-3"><button type="button" @click="select(c)" class="focus-ring rounded-lg border border-themed px-2.5 py-1 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('clients.viewSheet')"></button></td>
                            </tr>
                        </template>
                        <tr x-show="$store.solar.clients.length === 0"><td colspan="5" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('clients.subtitle')"></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Client sheet drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[80] flex" @keydown.escape.window="selected = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="selected = null"></div>
            <div class="surface-card relative ml-auto flex h-full w-full max-w-lg flex-col border shadow-theme-xl" x-transition>
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('clients.sheetTitle')"></h3>
                    <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="flex-1 overflow-y-auto px-5 py-5">
                    <template x-if="selected">
                        <div class="space-y-5">
                            <div class="text-center">
                                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/15"><x-icon name="user" :size="26" /></span>
                                <p class="mt-3 text-lg font-semibold text-heading" x-text="selected.name"></p>
                                <p class="text-sm text-muted"><span x-text="selected.email"></span> · <span x-text="selected.phone"></span></p>
                            </div>

                            <section>
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('clients.proposals')"></p>
                                <div class="space-y-2">
                                    <template x-for="p in clientProposals" :key="p.id">
                                        <div class="surface-card flex items-center justify-between rounded-xl border p-3">
                                            <div><p class="text-sm font-medium text-heading" x-text="$kwp(p.kwp)"></p><p class="text-xs text-muted" x-text="$currency(p.investment)"></p></div>
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('proposal', p.status)"><span x-text="$t('proposalStatus.' + p.status)"></span></span>
                                        </div>
                                    </template>
                                    <p x-show="clientProposals.length === 0" class="text-sm text-muted" x-text="$t('clients.noProposals')"></p>
                                </div>
                            </section>

                            <section x-show="clientProject">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('clients.project')"></p>
                                <template x-if="clientProject">
                                    <div class="surface-card flex items-center justify-between rounded-xl border p-3">
                                        <div><p class="text-sm font-medium text-heading" x-text="clientProject.team"></p><p class="text-xs text-muted"><span x-text="clientProject.progress"></span>%</p></div>
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('project', clientProject.status)"><span x-text="$t('projectStatus.' + clientProject.status)"></span></span>
                                    </div>
                                </template>
                            </section>

                            <section x-show="clientSystem">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-muted" x-text="$t('clients.generation')"></p>
                                <template x-if="clientSystem">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="rounded-xl bg-brand-50 p-4 dark:bg-brand-500/10"><p class="text-xs text-muted" x-text="$t('monitoring.thisMonth')"></p><p class="text-lg font-bold text-heading" x-text="$kwh(clientSystem.monthlyKwh)"></p></div>
                                        <div class="rounded-xl bg-success-50 p-4 dark:bg-success-500/10"><p class="text-xs text-muted" x-text="$t('monitoring.savingsAccum')"></p><p class="text-lg font-bold text-heading" x-text="$currency(clientSystem.savings)"></p></div>
                                    </div>
                                </template>
                            </section>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function clientsPage() {
            return {
                selected: null,
                select(c) { this.selected = c; },
                get clientProposals() {
                    if (!this.selected) return [];
                    return $store.solar.proposals.filter((p) => p.leadId === this.selected.leadId);
                },
                get clientProject() {
                    if (!this.selected) return null;
                    const cps = this.clientProposals;
                    return $store.solar.projects.find((p) => cps.some((cp) => cp.id === p.proposalId)) || null;
                },
                get clientSystem() {
                    const proj = this.clientProject;
                    return proj ? $store.solar.systems.find((s) => s.projectId === proj.id) || null : null;
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
