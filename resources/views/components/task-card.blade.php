@props(['task'])

<article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <h2 class="line-clamp-2 text-lg font-semibold text-slate-900">{{ $task->title }}</h2>

    <p class="mt-3 line-clamp-2 text-base leading-6 text-slate-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <div class="mt-5 flex items-center justify-between gap-3">
        <span @class([
            'shrink-0 rounded-full px-2.5 py-1 text-sm font-medium',
            'bg-amber-100 text-amber-800' => $task->status === 'pending',
            'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
            'bg-green-100 text-green-800' => $task->status === 'completed',
        ])>
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
        <span class="text-right text-sm text-slate-500">
            Due: <strong class="font-semibold text-slate-700">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</strong>
        </span>
    </div>

    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View</a>

        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-3 py-2 text-sm font-medium text-white hover:bg-brand-600">Edit</a>
            <button type="button" class="ml-auto inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100" data-id="{{ $task->id }}" onclick="openDeleteModal(this)">Delete</button>
        @endcan
    </div>
</article>
