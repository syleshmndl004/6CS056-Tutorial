@props([
'label',
'name',
'type' => 'text',
'value' => ''
])

<div class="mb-5">

    <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-slate-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class(['block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20']) }}>

    @error($name)
    <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
    @enderror

</div>
