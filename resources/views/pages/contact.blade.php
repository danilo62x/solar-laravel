{{-- Contact — mirrors solar/react pages/public/ContactPage.tsx --}}
<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($channels = [
        ['icon' => 'phone', 'key' => 'phone', 'value' => '(11) 4002-8922'],
        ['icon' => 'mail', 'key' => 'email', 'value' => 'contato@solartech.com.br'],
        ['icon' => 'map-pin', 'key' => 'address', 'value' => 'Av. das Nações, 1200 — Campinas/SP'],
    ])

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8" x-data="{ sent: false }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <div class="space-y-4">
                @foreach ($channels as $c)
                    <div class="surface-card flex items-center gap-4 rounded-2xl border p-5 shadow-theme-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $c['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-xs text-muted" x-text="$t('contact.{{ $c['key'] }}')"></p>
                            <p class="text-sm font-medium text-heading">{{ $c['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <form @submit.prevent="$store.ui.notifySuccess($t('contact.sent')); sent = true"
                class="surface-card space-y-4 rounded-2xl border p-6 shadow-theme-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <input required :placeholder="$t('contact.form.name')" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body placeholder:text-muted" />
                    <input required type="email" :placeholder="$t('contact.form.email')" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body placeholder:text-muted" />
                </div>
                <input :placeholder="$t('contact.form.phone')" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body placeholder:text-muted" />
                <textarea required rows="4" :placeholder="$t('contact.form.message')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body placeholder:text-muted"></textarea>
                <button type="submit" :disabled="sent"
                    class="focus-ring inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                    <x-icon name="send" :size="18" /> <span x-text="sent ? $t('contact.form.sentBtn') : $t('contact.form.submit')"></span>
                </button>
            </form>
        </div>
    </div>
</x-layout.public>
