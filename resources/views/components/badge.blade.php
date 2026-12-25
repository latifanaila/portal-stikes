@props(['tone' => 'primary'])

@php
    $tones = [
        'primary' => 'bg-primary-container text-on-primary-container',
        'tertiary' => 'bg-tertiary-container text-on-tertiary-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-error-container text-on-error-container',
        'surface' => 'bg-surface text-primary',
        'neutral' => 'bg-surface-container-low text-on-surface-variant',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-3 py-1 font-label text-label-sm whitespace-nowrap '.($tones[$tone] ?? $tones['primary'])]) }}>
    {{ $slot }}
</span>
