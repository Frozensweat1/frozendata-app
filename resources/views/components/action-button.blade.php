@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => null,
    'icon' => null,
    'wireTarget' => null,
    'loadingText' => 'Please wait...',
])

@php
    $target = $wireTarget ?: $attributes->get('wire:target');
    $classes = trim('btn btn-'.$variant.' '.($size ? 'btn-'.$size : ''));
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([$classes])->merge($target ? ['wire:target' => $target, 'wire:loading.attr' => 'disabled'] : []) }}
>
    @if ($icon)
        <i
            class="{{ $icon }} me-2"
            aria-hidden="true"
            @if ($target)
                wire:loading.remove
                wire:target="{{ $target }}"
            @endif
        ></i>
    @endif

    <span
        @if ($target)
            wire:loading.remove
            wire:target="{{ $target }}"
        @endif
    >
        {{ $slot }}
    </span>

    @if ($target)
        <span wire:loading.inline-flex wire:target="{{ $target }}" class="align-items-center gap-2">
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            <span>{{ $loadingText }}</span>
        </span>
    @endif
</button>
