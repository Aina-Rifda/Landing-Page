<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-emerald-900 border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-wider hover:bg-emerald-800 focus:bg-emerald-800 active:bg-emerald-950 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
