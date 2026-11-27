{{-- Proposals — mirrors solar/react pages/app/ProposalsPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($statuses = ['rascunho', 'enviada', 'aceita', 'recusada'])

    <div x-data="proposalsPage()">
        <x-app.page-header title="proposals.title" subtitle="proposals.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.proposals']]">
            <x-slot:action>
                <button type="button" @click="pform.create(defaultLead)"
                    class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('proposals.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card mb-6 flex flex-wrap items-center gap-2 rounded-xl border p-3">
            <div class="relative min-w-[180px] flex-1">
                <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                <input :value="$store.solar.proposalFilters.query" @input="$store.solar.setProposalFilters({ query: $event.target.value })"
                    :placeholder="$t('filters.searchProposals')"
                    class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
            </div>
            <select class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body"
                :value="$store.solar.proposalFilters.status" @change="$store.solar.setProposalFilters({ status: $event.target.value })">
                <option value="" x-text="$t('filters.allStatus')"></option>
                @foreach ($statuses as $s)<option value="{{ $s }}" x-text="$t('proposalStatus.{{ $s }}')"></option>@endforeach
            </select>
        </div>

        <div x-show="filtered.length > 0" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="p in filtered" :key="p.id">
                <button type="button" @click="selectedProposal = p"
                    class="surface-card flex w-full flex-col gap-4 rounded-2xl border p-5 text-left shadow-theme-sm transition hover:shadow-theme-md">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-heading" x-text="p.client"></p>
                            <p class="truncate text-xs text-muted" x-text="p.city"></p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('proposal', p.status)">
                            <span x-text="$t('proposalStatus.' + p.status)"></span>
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div><p class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="solar-panel" :size="13" /> <span x-text="$t('proposals.size')"></span></p><p class="mt-0.5 font-semibold text-heading" x-text="$kwp(p.kwp)"></p></div>
                        <div><p class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="dollar" :size="13" /> <span x-text="$t('proposals.investment')"></span></p><p class="mt-0.5 font-semibold text-heading" x-text="$currency(p.investment)"></p></div>
                        <div><p class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="trending-up" :size="13" /> <span x-text="$t('proposals.monthlySaving')"></span></p><p class="mt-0.5 font-semibold text-heading" x-text="$currency(p.monthlySaving)"></p></div>
                        <div><p class="flex items-center gap-1.5 text-xs text-muted"><x-icon name="clock" :size="13" /> <span x-text="$t('proposals.payback')"></span></p><p class="mt-0.5 font-semibold text-heading" x-text="$payback(p.paybackMonths)"></p></div>
                    </div>
                    <div class="flex items-center justify-between border-t border-themed pt-3 text-xs text-muted">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="zap" :size="14" /> <span x-text="$kwh(p.generation)"></span>/<span x-text="$t('simulator.perMonthShort')"></span></span>
                        <span><span x-text="p.panels"></span> <span x-text="$t('proposals.panels')"></span></span>
                    </div>
                </button>
            </template>
        </div>

        <div x-show="filtered.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="file-text" :size="28" /></span>
            <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('proposals.empty')"></h3>
            <p class="mt-2 max-w-sm text-sm text-muted" x-text="$t('proposals.emptyDesc')"></p>
        </div>

        <x-solar.proposal-drawer />
        <x-solar.proposal-form-modal />
    </div>

    @push('scripts')
    <script>
        function proposalsPage() {
            return {
                selectedProposal: null,
                pform: window.soProposalForm(),
                get filtered() { return window.soHelpers.filterProposals($store.solar.proposals, $store.solar.proposalFilters); },
                get defaultLead() {
                    const leads = $store.solar.leads;
                    return leads.find((l) => l.status === 'proposta' || l.status === 'contatado') ?? leads[0] ?? null;
                },
                closeProposal() { this.selectedProposal = null; },
                editProposal(p) { this.selectedProposal = null; this.pform.edit(p); },
            };
        }
    </script>
    @endpush
</x-layout.app>
