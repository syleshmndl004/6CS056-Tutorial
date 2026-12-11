<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $tasks = Gate::allows('access-admin')
            ? Task::latest()->get()
            : $request->user()->tasks()->latest()->get();

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $createdTask = $request->user()->tasks()->create($request->validated());

        return (new TaskResource($createdTask))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Task $task): TaskResource
    {
        Gate::authorize('manage-task', $task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        Gate::authorize('manage-task', $task);

        $task->update($request->validated());

        return new TaskResource($task->refresh());
    }

    public function destroy(Task $task): Response
    {
        Gate::authorize('manage-task', $task);

        $task->delete();

        return response()->noContent();
    }
}
