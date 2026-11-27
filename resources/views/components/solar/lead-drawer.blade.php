{{-- Lead detail drawer — mirrors solar/react components/solar/LeadDrawer.tsx.
     Parent scope provides `selectedLead` (object|null), closeLead(), createProposalFor(lead). --}}
@php($stages = ['novo', 'contatado', 'proposta', 'fechado', 'perdido'])
<div x-show="selectedLead" x-cloak class="fixed inset-0 z-[80] flex" @keydown.escape.window="closeLead()">
    <div class="absolute inset-0 bg-gray-900/50" @click="closeLead()"></div>
    <div class="surface-card relative ml-auto flex h-full w-full max-w-md flex-col border shadow-theme-xl" x-transition>
        <header class="flex items-center justify-between border-b border-themed px-5 py-4">
            <h3 class="text-base font-semibold text-heading" x-text="$t('leadDetail.title')"></h3>
            <button type="button" @click="closeLead()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar"><x-icon name="x" :size="20" /></button>
        </header>
        <div class="flex-1 overflow-y-auto px-5 py-5" x-show="selectedLead">
            <template x-if="selectedLead">
                <div class="space-y-5">
                    <div class="text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/15"><x-icon name="user" :size="26" /></span>
                        <p class="mt-3 text-lg font-semibold text-heading" x-text="selectedLead.name"></p>
                        <p class="text-sm text-muted"><span x-text="selectedLead.city"></span>/<span x-text="selectedLead.state"></span></p>
                        <div class="mt-3 flex justify-center">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('lead', selectedLead.status)">
                                <span x-text="$t('leadStatus.' + selectedLead.status)"></span>
                            </span>
                        </div>
                    </div>

                    <div class="surface-card rounded-xl border p-4">
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('leadForm.email')"></span><span class="text-right text-sm font-medium text-heading" x-text="selectedLead.email"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('leadForm.phone')"></span><span class="text-right text-sm font-medium text-heading" x-text="selectedLead.phone"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('leadForm.bill')"></span><span class="text-right text-sm font-medium text-heading" x-text="$currency(selectedLead.bill)"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('leadForm.roof')"></span><span class="text-right text-sm font-medium text-heading" x-text="$t('roof.' + selectedLead.roof)"></span></div>
                        <div class="flex items-center justify-between gap-4 border-b border-themed py-3"><span class="text-sm text-muted" x-text="$t('leadForm.origin')"></span><span class="text-right text-sm font-medium text-heading" x-text="$t('origin.' + selectedLead.origin)"></span></div>
                        <div class="flex items-center justify-between gap-4 py-3"><span class="text-sm text-muted" x-text="$t('leadDetail.createdAt')"></span><span class="text-right text-sm font-medium text-heading" x-text="$date(selectedLead.createdAt)"></span></div>
                    </div>

                    <div x-show="selectedLead.note" class="rounded-xl border border-themed bg-gray-50 p-4 text-sm text-body dark:bg-gray-900/40">
                        <p class="mb-1 text-xs font-medium text-muted" x-text="$t('leadForm.note')"></p>
                        <span x-text="selectedLead.note"></span>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-medium text-muted" x-text="$t('leadDetail.moveTo')"></p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($stages as $st)
                                <button type="button"
                                    @click="$store.solar.setLeadStatus(selectedLead.id, '{{ $st }}'); selectedLead = $store.solar.leads.find(l => l.id === selectedLead.id); $store.ui.notifySuccess($t('leadDetail.statusUpdated'))"
                                    :disabled="selectedLead.status === '{{ $st }}'"
                                    class="focus-ring rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800"
                                    x-text="$t('leadStatus.{{ $st }}')"></button>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" @click="createProposalFor(selectedLead)"
                        class="focus-ring inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="file-text" :size="18" /> <span x-text="$t('leadDetail.createProposal')"></span>
                    </button>
                </div>
            </template>
        </div>
    </div>
</div>
