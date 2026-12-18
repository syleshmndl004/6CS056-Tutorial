<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        @auth
            <a href="{{ route('tasks.create') }}" class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-600">
                + Create Task
            </a>
        @endauth
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <label class="mb-2 block text-sm font-medium text-slate-700" for="task-search">Search tasks</label>
        <input id="task-search" class="mb-6 block w-full max-w-lg rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20" type="search" placeholder="Search tasks..." autocomplete="off">

        <div id="task-grid" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($tasks as $task)
                <x-task-card :task="$task" />
            @empty
                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                    <h2 class="text-lg font-semibold text-slate-800">No tasks found</h2>
                    <p class="mt-1 text-sm text-slate-500">Create your first task or try a different search term.</p>
                </div>
            @endforelse
        </div>

        <div id="task-pagination" class="mt-6 flex items-center justify-end gap-4" data-current-page="{{ $tasks->currentPage() }}" data-last-page="{{ $tasks->lastPage() }}">
            <button type="button" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-50" data-page="{{ max(1, $tasks->currentPage() - 1) }}" @disabled($tasks->onFirstPage())>Previous</button>
            <span id="pagination-summary" class="text-sm text-slate-600">Page {{ $tasks->currentPage() }} of {{ $tasks->lastPage() }}</span>
            <button type="button" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-50" data-page="{{ min($tasks->lastPage(), $tasks->currentPage() + 1) }}" @disabled(!$tasks->hasMorePages())>Next</button>
        </div>

    </section>

    <x-modal id="task-modal" />

    @push('scripts')
        <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush

</x-layouts.app>
