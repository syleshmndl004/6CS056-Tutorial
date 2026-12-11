<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        @auth
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                + Create Task
            </a>
        @endauth
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="card">

        <label class="form-label" for="task-search">Search tasks</label>
        <input id="task-search" class="form-control task-search" type="search" placeholder="Search tasks..." autocomplete="off">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tasks as $task)

                    <tr>
                        <td>
                            <strong>{{ $task->title }}</strong>
                        </td>

                        <td>
                            <span class="badge badge-{{ $task->status }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>

                        <td>
                            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline">
                                    View
                                </a>

                                @can('manage-task', $task)
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit</a>

                                    <button type="button" class="btn btn-danger" data-id="{{ $task->id }}"
                                        onclick="openDeleteModal(this)">Delete</button>
                                @endcan

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <h3>No tasks found</h3>
                                <p>Create your first task to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div id="task-pagination" class="pagination" data-current-page="{{ $tasks->currentPage() }}" data-last-page="{{ $tasks->lastPage() }}">
            <button type="button" class="btn btn-secondary" data-page="{{ max(1, $tasks->currentPage() - 1) }}" @disabled($tasks->onFirstPage())>Previous</button>
            <span id="pagination-summary">Page {{ $tasks->currentPage() }} of {{ $tasks->lastPage() }}</span>
            <button type="button" class="btn btn-secondary" data-page="{{ min($tasks->lastPage(), $tasks->currentPage() + 1) }}" @disabled(!$tasks->hasMorePages())>Next</button>
        </div>

    </div>

    <x-modal id="task-modal" />

    @push('scripts')
        <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush

</x-layouts.app>
