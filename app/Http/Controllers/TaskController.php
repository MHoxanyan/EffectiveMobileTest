<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskFormRequest;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = TaskService::getList();
        return response()->json([
            'data' => TaskResource::collection($task),
            'pagination' => [
                'total' => $task->total(),
                'per_page' => $task->perPage(),
                'current_page' => $task->currentPage(),
                'last_page' => $task->lastPage(),
            ],
            'status' => true,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskFormRequest $request)
    {
        $task = TaskService::store($request->makeDTO());
        return response()->json([
            'data' => new TaskResource($task),
            'status' => true,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return response()
            ->json([
                    'data' => TaskResource::make(TaskService::find($id)),
                ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskFormRequest $request, int $id)
    {
        $task = TaskService::update($request->makeDTO(), $id);
        return response()->json([
            'data' => TaskResource::make($task),
            'status' => true,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TaskService::destroy($id);
        return response()->json([], 204);
    }
}
