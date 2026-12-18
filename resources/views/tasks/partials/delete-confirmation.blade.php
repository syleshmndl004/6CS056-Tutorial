<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p class="mb-4">Are you sure you want to delete this task?</p>

    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Task</div>
    <div class="mb-4 mt-1 font-medium text-slate-900">{{ $task->title }}</div>

    <p class="mb-5 text-sm text-slate-500">This action cannot be undone.</p>

    <div class="flex flex-wrap gap-2">
        <button id="delete-button" data-id="{{ $task->id }}" type="button" class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700" onclick="confirmDelete(this)">
            Yes, Delete
        </button>
        <button type="button" class="inline-flex items-center justify-center rounded-lg bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200" data-modal-close>Cancel</button>
    </div>
</form>
