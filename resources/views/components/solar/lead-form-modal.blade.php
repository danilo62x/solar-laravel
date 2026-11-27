@props([
    'origin' => 'site',
])
{{-- Lead form modal — mirrors solar/react components/solar/LeadFormModal.tsx.
     Controlled by an external Alpine boolean `leadOpen` in the parent scope;
     prefills bill/city/roof from $store.sim when origin is the public site. --}}
@php($roofs = ['ceramico', 'metalico', 'laje', 'fibrocimento', 'solo'])
@php($origins = ['site', 'indicacao', 'anuncio', 'feira', 'whatsapp'])
<div x-show="leadOpen" x-cloak x-transition.opacity
    class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
    @click.self="leadOpen = false" @keydown.escape.window="leadOpen = false">
    <div class="surface-card relative w-full max-w-2xl overflow-hidden rounded-2xl border shadow-theme-xl"
        x-data="leadForm({ origin: '{{ $origin }}' })" @lead-open.window="reset()">
        <header class="flex items-center justify-between border-b border-themed px-5 py-4">
            <div>
                <h3 class="text-base font-semibold text-heading" x-text="$t('leadForm.newTitle')"></h3>
                <p class="mt-0.5 text-xs text-muted" x-text="$t('leadForm.newSubtitle')"></p>
            </div>
            <button type="button" @click="leadOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" aria-label="Fechar">
                <x-icon name="x" :size="20" />
            </button>
        </header>

        <form class="space-y-4 px-5 py-5" @submit.prevent="submit()">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.name')"></label>
                    <input x-model="form.name" required :placeholder="$t('leadForm.namePh')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.email')"></label>
                    <input x-model="form.email" type="email" required placeholder="email@exemplo.com" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.phone')"></label>
                    <input x-model="form.phone" required placeholder="(11) 99999-9999" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.bill')"></label>
                    <input x-model.number="form.bill" type="number" required placeholder="450" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.city')"></label>
                    <input x-model="form.city" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.state')"></label>
                    <input x-model="form.state" placeholder="SP" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.roof')"></label>
                    <select x-model="form.roof" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                        @foreach ($roofs as $r)<option value="{{ $r }}" x-text="$t('roof.{{ $r }}')"></option>@endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.origin')"></label>
                <select x-model="form.origin" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                    @foreach ($origins as $o)<option value="{{ $o }}" x-text="$t('origin.{{ $o }}')"></option>@endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('leadForm.note')"></label>
                <input x-model="form.note" :placeholder="$t('leadForm.notePh')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-themed pt-4">
                <button type="button" @click="leadOpen = false" class="focus-ring rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('leadForm.submit')"></button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function leadForm({ origin }) {
        const blank = () => ({
            name: '', email: '', phone: '',
            city: origin === 'site' ? ($store.sim.inputs.city || '') : '',
            state: '',
            bill: origin === 'site' ? $store.sim.inputs.bill : 450,
            roof: origin === 'site' ? $store.sim.inputs.roof : 'ceramico',
            origin, note: '',
        });
        return {
            form: blank(),
            reset() { this.form = blank(); },
            submit() {
                if (!this.form.name || !this.form.email || !this.form.phone || !this.form.city || !this.form.bill) {
                    $store.ui.notifyError($t('form.required'));
                    return;
                }
                $store.solar.addLead({ ...this.form, bill: Number(this.form.bill) });
                $store.ui.notifySuccess($t('leadForm.created'));
                leadOpen = false;
            },
        };
    }
</script>
@endpush
