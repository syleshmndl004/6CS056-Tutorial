@props(['task'])

<article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="flex items-start justify-between gap-4">
        <h2 class="line-clamp-2 text-lg font-semibold text-slate-900">{{ $task->title }}</h2>
        <span @class([
            'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold',
            'bg-amber-100 text-amber-800' => $task->status === 'pending',
            'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
            'bg-green-100 text-green-800' => $task->status === 'completed',
        ])>
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </div>

    <p class="mt-3 line-clamp-3 min-h-18 text-sm leading-6 text-slate-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <div class="mt-4 border-t border-slate-100 pt-4 text-sm">
        <span class="font-medium text-slate-500">Due date</span>
        <span class="ml-2 text-slate-700">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</span>
    </div>

    <div class="mt-auto flex flex-wrap gap-2 pt-5">
        <a href="{{ route('tasks.show', $task) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View</a>

        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">Edit</a>
            <button type="button" class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100" data-id="{{ $task->id }}" onclick="openDeleteModal(this)">Delete</button>
        @endcan
    </div>
</article>
