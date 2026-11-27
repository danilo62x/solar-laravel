{{-- Settings — mirrors solar/react pages/app/SettingsPage.tsx --}}
<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [
        ['icon' => 'user', 'key' => 'settings.tabs.profile'],
        ['icon' => 'building', 'key' => 'settings.tabs.company'],
        ['icon' => 'solar-panel', 'key' => 'settings.tabs.equipment'],
        ['icon' => 'bell', 'key' => 'settings.tabs.notifications'],
    ])
    @php($notifKeys = ['newLeads', 'proposalAccepted', 'installUpdates', 'monthlyReport'])

    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.settings']]" />

        <div class="flex gap-1 overflow-x-auto border-b border-themed no-scrollbar" role="tablist">
            @foreach ($tabs as $i => $tb)
                <button type="button" @click="tab = {{ $i }}"
                    :class="tab === {{ $i }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'"
                    class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition">
                    <x-icon name="{{ $tb['icon'] }}" :size="16" /> <span x-text="$t('{{ $tb['key'] }}')"></span>
                </button>
            @endforeach
        </div>

        <div class="pt-5">
            {{-- Profile --}}
            <div x-show="tab === 0" class="surface-card max-w-xl space-y-4 rounded-2xl border p-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                    <input x-model="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                    <input x-model="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <button type="button" @click="$store.auth.updateProfile({ name, email }); $store.ui.notifySuccess($t('settings.saved'))"
                    class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Company --}}
            <div x-show="tab === 1" class="surface-card max-w-xl space-y-4 rounded-2xl border p-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.companyName')"></label>
                    <input x-model="company" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('settings.cnpj')"></label>
                    <input value="12.345.678/0001-90" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <button type="button" @click="$store.auth.updateProfile({ company }); $store.ui.notifySuccess($t('settings.saved'))"
                    class="focus-ring rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Equipment --}}
            <div x-show="tab === 2" class="surface-card overflow-hidden rounded-2xl border">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed">
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('settings.kind')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('settings.brand')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('settings.model')"></th>
                            <th class="px-5 py-3 font-medium text-muted" x-text="$t('settings.power')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="eq in $store.solar.equipment" :key="eq.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="eq.kind === 'painel' ? 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'">
                                        <span x-text="$t('equipment.' + eq.kind)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="eq.brand"></td>
                                <td class="px-5 py-3 text-heading" x-text="eq.model"></td>
                                <td class="px-5 py-3 text-body" x-text="eq.kind === 'painel' ? eq.power + ' Wp' : eq.power + ' kW'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 3" class="surface-card max-w-xl space-y-4 rounded-2xl border p-6">
                <label class="flex items-center justify-between gap-4">
                    <span>
                        <span class="block text-sm font-medium text-heading" x-text="$t('settings.darkMode')"></span>
                        <span class="block text-xs text-muted" x-text="$t('settings.darkModeDesc')"></span>
                    </span>
                    <button type="button" @click="$store.ui.setDarkMode(!$store.ui.darkMode)"
                        class="relative h-6 w-11 rounded-full transition" :class="$store.ui.darkMode ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                        <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition" :class="$store.ui.darkMode ? 'left-[22px]' : 'left-0.5'"></span>
                    </button>
                </label>
                @foreach ($notifKeys as $k)
                    <label class="flex items-center justify-between gap-4 border-t border-themed pt-4">
                        <span class="text-sm text-body" x-text="$t('settings.notif.{{ $k }}')"></span>
                        <input type="checkbox" checked class="h-4 w-4 rounded border-themed accent-brand-500" />
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function settingsPage() {
            return {
                tab: 0,
                name: ($store.auth.user || {}).name || '',
                email: ($store.auth.user || {}).email || '',
                company: ($store.auth.user || {}).company || '',
            };
        }
    </script>
    @endpush
</x-layout.app>
