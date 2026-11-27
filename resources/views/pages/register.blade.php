{{-- Register — mirrors solar/react pages/public/RegisterPage.tsx --}}
<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.registerTitle" subtitleKey="auth.registerSubtitle">
        <x-slot:footer>
            <span x-text="$t('auth.haveAccount')"></span>
            <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginCta')"></a>
        </x-slot:footer>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-5"
            @submit="$store.auth.setUser({ id: 1, name: $refs.name.value, email: $refs.email.value, role: 'Administrador', company: 'Minha Integradora' })">
            @csrf

            @error('global')
                <p class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">{{ $message }}</p>
            @enderror

            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.name')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="building" :size="18" /></span>
                    <input x-ref="name" name="name" required value="{{ old('name') }}" :placeholder="$t('auth.namePh')"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('name')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                    <input x-ref="email" name="email" type="email" required value="{{ old('email') }}" placeholder="voce@integradora.com"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('email')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                    <input name="password" type="password" required placeholder="••••••••"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
                @error('password')<p class="mt-1 text-xs text-error-500">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring"
                x-text="$t('auth.registerCta')"></button>
        </form>
    </x-ui.auth-shell>
</x-layout.blank>
