{{-- Lead list row — mirrors solar/react components/solar/LeadRow.tsx.
     Used inside an x-for over `lead`; calls openLead(lead) in the parent scope. --}}
<button type="button" @click="openLead(lead)"
    class="flex w-full items-center gap-3 rounded-xl px-2 py-2.5 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15">
        <x-icon name="user" :size="18" />
    </span>
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-heading" x-text="lead.name"></p>
        <p class="truncate text-xs text-muted"><span x-text="lead.city"></span>/<span x-text="lead.state"></span> · <span x-text="$t('origin.' + lead.origin)"></span></p>
    </div>
    <div class="flex flex-col items-end gap-1">
        <span class="text-sm font-semibold text-heading" x-text="$currency(lead.bill)"></span>
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
            :class="window.soPillClass('lead', lead.status)">
            <span x-text="$t('leadStatus.' + lead.status)"></span>
        </span>
    </div>
</button>
