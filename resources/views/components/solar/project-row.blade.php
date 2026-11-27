{{-- Project card — mirrors solar/react components/solar/ProjectRow.tsx.
     Used inside an x-for over `p`; calls advance(p.id) in the parent scope. --}}
<div class="surface-card flex flex-col gap-4 rounded-2xl border p-5 shadow-theme-sm">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15">
                <x-icon name="solar-panel" :size="20" />
            </span>
            <div>
                <p class="text-sm font-semibold text-heading" x-text="p.client"></p>
                <p class="text-xs text-muted"><span x-text="p.city"></span> · <span x-text="$kwp(p.kwp)"></span></p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="window.soPillClass('project', p.status)">
            <span x-text="$t('projectStatus.' + p.status)"></span>
        </span>
    </div>

    <div>
        <div class="mb-1 flex items-center justify-between text-xs text-muted">
            <span x-text="p.team"></span>
            <span class="font-medium text-heading"><span x-text="p.progress"></span>%</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
            <div class="h-full rounded-full" :class="p.status === 'concluido' ? 'bg-success-500' : 'bg-brand-500'" :style="`width: ${p.progress}%`"></div>
        </div>
    </div>

    <div class="flex items-center justify-between border-t border-themed pt-3 text-xs text-muted">
        <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" :size="14" /> <span x-text="$date(p.startDate)"></span></span>
        <template x-if="p.status !== 'concluido'">
            <button type="button" @click.stop="advance(p.id)"
                class="focus-ring inline-flex items-center gap-1 rounded-lg border border-themed px-2.5 py-1 font-medium text-brand-600 transition hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10">
                <span x-text="$t('projects.advance')"></span> <x-icon name="arrow-right" :size="13" />
            </button>
        </template>
        <template x-if="p.status === 'concluido'">
            <span class="inline-flex items-center gap-1.5 text-success-600 dark:text-success-500"><x-icon name="check-circle" :size="14" /> <span x-text="$date(p.endDate)"></span></span>
        </template>
    </div>
</div>
