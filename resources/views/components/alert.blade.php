@props([
'type' => 'success'
])

<div @class([
    'mb-6 rounded-lg border px-4 py-3 text-sm',
    'border-green-200 bg-green-50 text-green-800' => $type === 'success',
    'border-red-200 bg-red-50 text-red-800' => $type === 'error',
    'border-blue-200 bg-blue-50 text-blue-800' => $type === 'info',
    'border-amber-200 bg-amber-50 text-amber-800' => $type === 'warning',
])>
    {{ $slot }}
</div>
