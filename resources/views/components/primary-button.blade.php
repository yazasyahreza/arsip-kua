<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-[#1B6B4A] border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-[#0F3D2E] focus:bg-[#0F3D2E] active:bg-[#0B2E22] focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
