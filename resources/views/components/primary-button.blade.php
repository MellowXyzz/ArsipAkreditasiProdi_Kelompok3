<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center border border-cyan-200 bg-cyan-200 px-5 py-2 font-mono text-[10px] font-medium uppercase tracking-wider text-[#08132f] transition duration-200 hover:border-pink-200 hover:bg-pink-200 focus:outline-none focus:ring-2 focus:ring-cyan-200 focus:ring-offset-2 focus:ring-offset-[#0b1e49]']) }}>
    {{ $slot }}
</button>
