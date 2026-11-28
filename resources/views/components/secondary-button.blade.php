<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-brand-200 rounded-lg font-semibold text-xs text-brand-700 uppercase tracking-widest hover:bg-brand-50 focus:bg-brand-50 active:bg-brand-100 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
