@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/20 bg-white/10 text-black placeholder:text-blue-100/50 focus:border-blue-300 focus:ring-blue-300 rounded-none shadow-none']) }}>
