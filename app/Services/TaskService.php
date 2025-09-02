<?php

namespace App\Services;

use App\DTO\TaskDTO;
use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    /**
     * @param int $id
     * @return Task
     */
    public static function find(int $id): Task
    {
        return Task::query()->findOrFail($id);
    }

    /**
     * @param TaskDTO $DTO
     * @return Task
     */
    public static function store(TaskDTO $DTO): Task
    {
        return Task::query()->create([
            'title' => $DTO->title,
            'description' => $DTO->description,
            'status' => $DTO->status,
        ]);
    }

    /**
     * @param TaskDTO $DTO
     * @param int $id
     * @return Task
     */
    public static function update(TaskDTO $DTO, int $id): Task
    {
        $task = self::find($id);
        $task->update([
            'title' => $DTO->title,
            'description' => $DTO->description,
            'status' => $DTO->status,
        ]);
        return $task->refresh();
    }

    /**
     * @param int $id
     * @return bool
     */
    public static function destroy(int $id): bool
    {
        return Task::query()
            ->where('id', $id)
            ->delete();
    }

    /**
     * @return LengthAwarePaginator
     */
    public static function getList(): LengthAwarePaginator
    {
        return Task::query()->paginate();
    }
}
