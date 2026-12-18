<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600">Edit Task</a>
        @endcan
    </x-page-header>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <h2 class="mb-6 text-xl font-semibold text-slate-900">{{ $task->title }}</h2>

        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</div>

        <div class="mb-5 mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</div>

        <div class="mb-5 mt-2">
            <span @class([
                'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                'bg-amber-100 text-amber-800' => $task->status === 'pending',
                'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
                'bg-green-100 text-green-800' => $task->status === 'completed',
            ])>
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Due Date</div>

        <div class="mb-5 mt-1 text-sm text-slate-700">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Created At</div>

        <div class="mb-6 mt-1 text-sm text-slate-700">
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        <a href="{{ route('tasks.index') }}"
            class="inline-flex items-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>
