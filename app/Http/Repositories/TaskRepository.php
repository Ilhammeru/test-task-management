<?php

namespace App\Http\Repositories;

class TaskRepository {
    public function list(string $select = '*', string $where = '', array $relation = [], string $orderBy = '')
    {
        $query = \App\Models\Task::query();

        $query->selectRaw($select);

        if (!empty($where)) {
            $query->whereRaw($where);
        }

        if (!empty($relation)) {
            $query->with($relation);
        }
        
        if (!empty($orderBy)) {
            $query->orderByRaw($orderBy);
        }

        return $query->get();
    }

    public function store(array $data)
    {
        return \App\Models\Task::create($data);
    }

    public function update(int $taskId, array $data)
    {
        return \App\Models\Task::where('id', $taskId)->update($data);
    }

    public function delete(int $taskId)
    {
        return \App\Models\Task::where('id', $taskId)->delete();
    }

    public function updateBatch(array $updates)
    {
        foreach ($updates as $update) {
            \App\Models\Task::where('id', $update['id'])->update(['priority' => $update['priority']]);
        }
    }
}