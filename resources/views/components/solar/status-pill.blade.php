@props([
    'kind' => 'lead',
    'status' => '',
])
{{-- Status pill — mirrors solar/react components/solar/StatusPill.tsx --}}
@php($maps = [
    'lead' => [
        'novo' => ['color' => 'brand', 'icon' => 'plus-circle'],
        'contatado' => ['color' => 'gray', 'icon' => 'phone'],
        'proposta' => ['color' => 'warning', 'icon' => 'file-text'],
        'fechado' => ['color' => 'success', 'icon' => 'check-circle'],
        'perdido' => ['color' => 'error', 'icon' => 'x'],
    ],
    'proposal' => [
        'rascunho' => ['color' => 'gray', 'icon' => 'edit'],
        'enviada' => ['color' => 'brand', 'icon' => 'send'],
        'aceita' => ['color' => 'success', 'icon' => 'check-circle'],
        'recusada' => ['color' => 'error', 'icon' => 'x'],
    ],
    'project' => [
        'homologacao' => ['color' => 'warning', 'icon' => 'file-text'],
        'instalacao' => ['color' => 'brand', 'icon' => 'solar-panel'],
        'concluido' => ['color' => 'success', 'icon' => 'check-circle'],
    ],
])
@php($cfg = $maps[$kind][$status] ?? ['color' => 'gray', 'icon' => 'info'])
<x-ui.badge :color="$cfg['color']" :icon="$cfg['icon']">
    <span x-text="$t('{{ $kind }}Status.{{ $status }}')"></span>
</x-ui.badge>
