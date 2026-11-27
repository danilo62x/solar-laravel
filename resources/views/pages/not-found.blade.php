{{-- 404 — mirrors solar/react pages/app/NotFoundPage.tsx --}}
<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center" style="background-color: var(--tx-body-bg)" x-data>
        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
            <x-icon name="alert-triangle" :size="30" />
        </span>
        <h1 class="mt-6 text-title-md font-bold text-heading">404</h1>
        <p class="mt-2 max-w-md text-muted" x-text="$t('notFound.message')"></p>
        <a href="{{ route('home') }}"
            class="mt-8 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
            <x-icon name="home" :size="18" /> <span x-text="$t('notFound.back')"></span>
        </a>
    </div>
</x-layout.blank>
