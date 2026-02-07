<?php

namespace App\Http\Repositories;

class ProjectRepository {
    public function list(string $select = '*', string $where = '', array $relation = [], string $orderBy = '')
    {
        $query = \App\Models\Project::query();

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
        return \App\Models\Project::create($data);
    }

    public function update(int $projectId, array $data)
    {
        return \App\Models\Project::where('id', $projectId)->update($data);
    }

    public function delete(int $projectId)
    {
        return \App\Models\Project::where('id', $projectId)->delete();
    }
}