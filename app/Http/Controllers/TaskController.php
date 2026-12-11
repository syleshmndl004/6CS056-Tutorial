<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Gate::allows('access-admin')
            ? Task::query()
            : $request->user()->tasks();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->string('search')->toString().'%');
        }

        $tasks = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'data' => $tasks->items(),
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'total' => $tasks->total(),
            ]);
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->tasks()->create($validated);

        return Redirect::route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    public function show(Task $task): View
    {
        Gate::authorize('manage-task', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        Gate::authorize('manage-task', $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('manage-task', $task);

        $task->update($request->validated());

        return Redirect::route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function delete(Task $task): View
    {
        Gate::authorize('manage-task', $task);

        return view('tasks.partials.delete-confirmation', compact('task'));
    }

    public function destroy(Request $request, Task $task): RedirectResponse|Response
    {
        Gate::authorize('manage-task', $task);

        $task->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return Redirect::route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
