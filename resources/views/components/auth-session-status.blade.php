@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-cyan-200']) }}>
        {{ $status }}
    </div>
@endif
