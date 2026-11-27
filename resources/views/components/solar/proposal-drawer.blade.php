{{-- Proposal detail drawer — mirrors solar/react components/solar/ProposalDrawer.tsx.
     Parent scope provides `selectedProposal` (object|null), closeProposal(), editProposal(p). --}}
@php($statuses = ['rascunho', 'enviada', 'aceita', 'recusada'])
<div x-show="selectedProposal" x-cloak class="fixed inset-0 z-[80] flex" @keydown.escape.window="closeProposal()">
    <div class="absolute inset-0 bg-gray-900/50" @click="closeProposal()"></div>
    <div class="surface-card relative ml-auto flex h-full w-full max-w-lg flex-col border shadow-theme-xl" x-transition>
        <header class="flex items-center justify-between border-b border-themed px-5 py-4">
            <h3 class="text-base font-semibold text-heading" x-text="$t('proposalDetail.title')"></h3>
            <button type="button" @click="closeProposal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar"><x-icon name="x" :size="20" /></button>
        </header>
        <div class="flex-1 overflow-y-auto px-5 py-5">
            <template x-if="selectedProposal">
                <div class="space-y-5">
                    <div class="text-center">
                        <p class="text-lg font-semibold text-heading" x-text="selectedProposal.client"></p>
                        <p class="text-sm text-muted" x-text="selectedProposal.city"></p>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('proposal', selectedProposal.status)">
                                <span x-text="$t('proposalStatus.' + selectedProposal.status)"></span>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-brand-50 p-4 dark:bg-brand-500/10">
                            <p class="text-xs text-muted" x-text="$t('proposals.investment')"></p>
                            <p class="text-lg font-bold text-heading" x-text="$currency(selectedProposal.investment)"></p>
                        </div>
                        <div class="rounded-xl bg-success-50 p-4 dark:bg-success-500/10">
                            <p class="text-xs text-muted" x-text="$t('proposals.annualSaving')"></p>
                            <p class="text-lg font-bold text-heading" x-text="$currency(selectedProposal.annualSaving)"></p>
                        </div>
                    </div>

                    <div class="surface-card rounded-xl border p-4">
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposals.size')"></span><span class="text-right text-sm font-medium text-heading" x-text="$kwp(selectedProposal.kwp)"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposals.panels')"></span><span class="text-right text-sm font-medium text-heading" x-text="selectedProposal.panels"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposalForm.panelModel')"></span><span class="text-right text-sm font-medium text-heading" x-text="selectedProposal.panelModel"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposalForm.inverter')"></span><span class="text-right text-sm font-medium text-heading" x-text="selectedProposal.inverter"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposals.generation')"></span><span class="text-right text-sm font-medium text-heading" x-text="$kwh(selectedProposal.generation)"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposals.monthlySaving')"></span><span class="text-right text-sm font-medium text-heading" x-text="$currency(selectedProposal.monthlySaving)"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('proposals.payback')"></span><span class="text-right text-sm font-medium text-heading" x-text="$payback(selectedProposal.paybackMonths)"></span></div>
                        <div class="flex items-center justify-between gap-4 py-3"><span class="text-sm text-muted" x-text="$t('proposalDetail.createdAt')"></span><span class="text-right text-sm font-medium text-heading" x-text="$date(selectedProposal.createdAt)"></span></div>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-medium text-muted" x-text="$t('proposalDetail.setStatus')"></p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($statuses as $s)
                                <button type="button"
                                    @click="$store.solar.setProposalStatus(selectedProposal.id, '{{ $s }}'); selectedProposal = $store.solar.proposals.find(p => p.id === selectedProposal.id); $store.ui.notifySuccess($t('proposalDetail.statusUpdated'))"
                                    :disabled="selectedProposal.status === '{{ $s }}'"
                                    class="focus-ring rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800"
                                    x-text="$t('proposalStatus.{{ $s }}')"></button>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" @click="editProposal(selectedProposal)"
                        class="focus-ring inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="edit" :size="18" /> <span x-text="$t('common.edit')"></span>
                    </button>
                </div>
            </template>
        </div>
    </div>
</div>
