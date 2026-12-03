<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center border border-pink-200 bg-pink-200 px-4 py-2 font-mono text-[10px] font-medium uppercase tracking-wider text-[#08132f] transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-200 focus:ring-offset-2 focus:ring-offset-[#0b1e49]']) }}>
    {{ $slot }}
</button>
