@props([
'title',
'description' => null
])

<div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $title }}</h1>

        @if($description)
        <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>

    <div class="flex shrink-0 items-center gap-2">
        {{$slot}}
    </div>
</div>
