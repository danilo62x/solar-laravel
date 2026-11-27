{{-- Proposal create/edit modal — mirrors solar/react components/solar/ProposalFormModal.tsx.
     Controlled by parent Alpine `proposalForm` object exposing { open, editing, proposal, lead }.
     Expects the parent x-data to expose `pform` (this component's state) — see usage below. --}}
@php($statuses = ['rascunho', 'enviada', 'aceita', 'recusada'])
<div x-show="pform.open" x-cloak x-transition.opacity
    class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
    @click.self="pform.close()" @keydown.escape.window="pform.close()">
    <div class="surface-card relative w-full max-w-2xl overflow-hidden rounded-2xl border shadow-theme-xl">
        <header class="flex items-center justify-between border-b border-themed px-5 py-4">
            <div>
                <h3 class="text-base font-semibold text-heading" x-text="pform.editing ? $t('proposalForm.editTitle') : $t('proposalForm.newTitle')"></h3>
                <p class="mt-0.5 text-xs text-muted" x-text="pform.editing ? $t('proposalForm.editSubtitle') : $t('proposalForm.newSubtitle')"></p>
            </div>
            <button type="button" @click="pform.close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar"><x-icon name="x" :size="20" /></button>
        </header>

        <form class="space-y-4 px-5 py-5" @submit.prevent="pform.submit()">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.client')"></label>
                    <input x-model="pform.form.client" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.city')"></label>
                    <input x-model="pform.form.city" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.kwp')"></label>
                    <input x-model.number="pform.form.kwp" type="number" step="0.1" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="flex items-end">
                    <button type="button" @click="pform.recalc()"
                        class="focus-ring inline-flex h-[42px] w-full items-center justify-center gap-1.5 rounded-lg border border-themed text-sm font-medium text-brand-600 transition hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">
                        <x-icon name="refresh-cw" :size="15" /> <span x-text="$t('proposalForm.recalc')"></span>
                    </button>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.panels')"></label>
                    <input x-model.number="pform.form.panels" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.generation')"></label>
                    <input x-model.number="pform.form.generation" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.panelModel')"></label>
                    <select x-model="pform.form.panelModel" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <template x-for="p in $store.solar.panels()" :key="p.id">
                            <option :value="`${p.brand} ${p.model}`" x-text="`${p.brand} ${p.model}`"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.inverter')"></label>
                    <select x-model="pform.form.inverter" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        <template x-for="inv in $store.solar.inverters()" :key="inv.id">
                            <option :value="`${inv.brand} ${inv.model}`" x-text="`${inv.brand} ${inv.model}`"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.investment')"></label>
                    <input x-model.number="pform.form.investment" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.monthlySaving')"></label>
                    <input x-model.number="pform.form.monthlySaving" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.payback')"></label>
                    <input x-model.number="pform.form.paybackMonths" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('proposalForm.status')"></label>
                    <select x-model="pform.form.status" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        @foreach ($statuses as $s)<option value="{{ $s }}" x-text="$t('proposalStatus.{{ $s }}')"></option>@endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-themed pt-4">
                <button type="button" @click="pform.close()" class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="pform.editing ? $t('common.save') : $t('common.create')"></button>
            </div>
        </form>
    </div>
</div>
