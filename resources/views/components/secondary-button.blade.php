<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex min-h-11 items-center border border-white/25 bg-white/5 px-4 py-2 font-mono text-[10px] font-medium uppercase tracking-wider text-blue-50 transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-cyan-200 focus:ring-offset-2 focus:ring-offset-[#0b1e49] disabled:opacity-25']) }}>
    {{ $slot }}
</button>
