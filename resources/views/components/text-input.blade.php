@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/20 bg-white/10 text-white placeholder:text-blue-100/50 focus:border-cyan-300 focus:ring-cyan-300 rounded-none shadow-none']) }}>
