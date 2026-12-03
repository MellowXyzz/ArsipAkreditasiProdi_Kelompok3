@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-[#F8B010]']) }}>
    {{ $value ?? $slot }}
</label>