{{-- Leads — mirrors solar/react pages/app/LeadsPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($stages = [
        ['id' => 'novo', 'color' => '#465fff'],
        ['id' => 'contatado', 'color' => '#0ba5ec'],
        ['id' => 'proposta', 'color' => '#f79009'],
        ['id' => 'fechado', 'color' => '#12b76a'],
        ['id' => 'perdido', 'color' => '#f04438'],
    ])
    @php($origins = ['site', 'indicacao', 'anuncio', 'feira', 'whatsapp'])

    <div x-data="leadsPage()">
        <x-app.page-header title="leads.title" subtitle="leads.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.leads']]">
            <x-slot:action>
                <button type="button" @click="leadOpen = true; $dispatch('lead-open')"
                    class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('leads.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        {{-- Filter bar --}}
        <div class="surface-card mb-4 flex flex-wrap items-center gap-2 rounded-xl border p-3">
            <div class="relative min-w-[180px] flex-1">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input :value="$store.solar.leadFilters.query" @input="$store.solar.setLeadFilters({ query: $event.target.value })"
                    :placeholder="$t('filters.searchLeads')"
                    class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
            </div>
            <select class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body"
                :value="$store.solar.leadFilters.status" @change="$store.solar.setLeadFilters({ status: $event.target.value })">
                <option value="" x-text="$t('filters.allStatus')"></option>
                @foreach ($stages as $s)<option value="{{ $s['id'] }}" x-text="$t('leadStatus.{{ $s['id'] }}')"></option>@endforeach
            </select>
            <select class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body"
                :value="$store.solar.leadFilters.origin" @change="$store.solar.setLeadFilters({ origin: $event.target.value })">
                <option value="" x-text="$t('filters.allOrigins')"></option>
                @foreach ($origins as $o)<option value="{{ $o }}" x-text="$t('origin.{{ $o }}')"></option>@endforeach
            </select>
            <button type="button" @click="$store.solar.resetLeadFilters()"
                class="focus-ring inline-flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm text-muted transition hover:text-body">
                <x-icon name="refresh-cw" :size="15" /> <span x-text="$t('filters.clear')"></span>
            </button>
        </div>

        {{-- Tabs --}}
        <div>
            <div class="flex gap-1 overflow-x-auto border-b border-themed no-scrollbar" role="tablist">
                <button type="button" @click="tab = 0" :class="tab === 0 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'"
                    class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition">
                    <x-icon name="layers" :size="16" /> <span x-text="$t('leads.pipelineView')"></span>
                </button>
                <button type="button" @click="tab = 1" :class="tab === 1 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'"
                    class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition">
                    <x-icon name="list-checks" :size="16" /> <span x-text="$t('leads.tableView')"></span>
                </button>
            </div>

            {{-- Pipeline --}}
            <div class="pt-5" x-show="tab === 0">
                <div class="flex gap-4 overflow-x-auto pb-4">
                    @foreach ($stages as $stage)
                        <div class="surface-card flex w-72 shrink-0 flex-col rounded-2xl border p-3">
                            <div class="mb-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $stage['color'] }}"></span>
                                    <span class="text-sm font-semibold text-heading" x-text="$t('leadStatus.{{ $stage['id'] }}')"></span>
                                </div>
                                <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="grouped['{{ $stage['id'] }}'].length"></span>
                            </div>
                            <div class="flex flex-1 flex-col gap-2 overflow-y-auto no-scrollbar" style="min-height: 80px">
                                <template x-for="lead in grouped['{{ $stage['id'] }}']" :key="lead.id">
                                    <button type="button" @click="openLead(lead)"
                                        class="rounded-xl border border-themed p-3 text-left transition hover:border-brand-300 hover:shadow-theme-sm">
                                        <p class="text-sm font-medium text-heading" x-text="lead.name"></p>
                                        <p class="text-xs text-muted"><span x-text="lead.city"></span>/<span x-text="lead.state"></span></p>
                                        <p class="mt-1.5 text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$currency(lead.bill)"></p>
                                    </button>
                                </template>
                                <div x-show="grouped['{{ $stage['id'] }}'].length === 0" class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-themed py-6 text-xs text-muted" x-text="$t('leads.emptyStage')"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Table --}}
            <div class="pt-5" x-show="tab === 1">
                <div class="surface-card overflow-hidden rounded-2xl border">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed">
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.name')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.city')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.bill')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.origin')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.createdAt')"></th>
                                    <th class="px-5 py-3 font-medium text-muted" x-text="$t('leads.status')"></th>
                                    <th class="px-5 py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="lead in filtered" :key="lead.id">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="px-5 py-3"><p class="font-medium text-heading" x-text="lead.name"></p><p class="text-xs text-muted" x-text="lead.email"></p></td>
                                        <td class="px-5 py-3 text-body"><span x-text="lead.city"></span>/<span x-text="lead.state"></span></td>
                                        <td class="px-5 py-3 text-body" x-text="$currency(lead.bill)"></td>
                                        <td class="px-5 py-3 text-body" x-text="$t('origin.' + lead.origin)"></td>
                                        <td class="px-5 py-3 text-body" x-text="$date(lead.createdAt)"></td>
                                        <td class="px-5 py-3">
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('lead', lead.status)">
                                                <span x-text="$t('leadStatus.' + lead.status)"></span>
                                            </span>
                                        </td>
                                        <td class="px-5 py-3">
                                            <button type="button" @click="openLead(lead)" class="focus-ring rounded-lg border border-themed px-2.5 py-1 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.details')"></button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filtered.length === 0"><td colspan="7" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('leads.emptyStage')"></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <x-solar.lead-drawer />
        <x-solar.lead-form-modal origin="indicacao" />
        <x-solar.proposal-form-modal />
    </div>

    @push('scripts')
    <script>
        function leadsPage() {
            return {
                tab: 0,
                leadOpen: false,
                selectedLead: null,
                pform: window.soProposalForm(),
                get filtered() { return window.soHelpers.filterLeads($store.solar.leads, $store.solar.leadFilters); },
                get grouped() { return window.soHelpers.leadsByStage(this.filtered); },
                openLead(lead) { this.selectedLead = lead; },
                closeLead() { this.selectedLead = null; },
                createProposalFor(lead) { this.selectedLead = null; this.pform.create(lead); },
            };
        }
    </script>
    @endpush
</x-layout.app>
