<?php

namespace App\Http\Services;

use Illuminate\Support\Collection;

class ProjectService {
    public function __construct(
        protected \App\Http\Repositories\ProjectRepository $projectRepository
    ) 
    {}

    /**
     * List projects
     *
     * @return array
     */
    public function list(): array
    {
        $projects = $this->projectRepository->list(
            select: 'id,name',
            relation: [
                'tasks:id,project_id'
            ],
            orderBy: 'id DESC'
        );

        $output = [];
        foreach ($projects as $project) {
            $output[] = [
                'id' => $project->id,
                'name' => $project->name,
                'taskCount' => $project->tasks->count(),
            ];
        }

        return $output;
    }

    /**
     * Store new project
     *
     * @param array $data Array ['name' => projectName]
     * @return array
     */
    public function store(array $data): array
    {
        try {
            $this->projectRepository->store(data: $data);

            return generateResponse(
                success: true,
                message: 'Project created successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }

    /**
     * Update existing project
     *
     * @param integer $projectId
     * @param array $data Array ['name' => projectName]
     * @return array
     */
    public function update(int $projectId, array $data): array
    {
        try {
            $this->projectRepository->update(projectId: $projectId, data: $data);

            return generateResponse(
                success: true,
                message: 'Project updated successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }

    /**
     * Delete a project
     *
     * @param integer $projectId
     * @return array
     */
    public function destroy(int $projectId): array
    {
        try {
            $this->projectRepository->delete(projectId: $projectId);

            return generateResponse(
                success: true,
                message: 'Project deleted successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }
}