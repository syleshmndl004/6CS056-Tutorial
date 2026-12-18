@props([
'type' => 'button',
'variant' => 'primary'
])

<button type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60',
        'bg-brand-500 text-white hover:bg-brand-600 focus:ring-brand-500' => $variant === 'primary',
        'bg-slate-100 text-slate-700 hover:bg-slate-200 focus:ring-slate-400' => $variant === 'secondary',
        'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-400' => $variant === 'outline',
        'bg-red-100 text-red-700 hover:bg-red-200 focus:ring-red-500' => $variant === 'danger',
    ]) }}>

    {{ $slot }}

</button>
