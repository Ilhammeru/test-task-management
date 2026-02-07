<?php

namespace App\Http\Services;

use Illuminate\Support\Collection;

class TaskService {
    public function __construct(
        protected \App\Http\Repositories\TaskRepository $taskRepository
    ) 
    {}

    /**
     * List tasks
     *
     * @param int|null $projectId Filter by project
     * @return array
     */
    public function list(?int $projectId = null): array
    {
        $where = '';
        if ($projectId) {
            $where = "project_id = {$projectId}";
        }

        $tasks = $this->taskRepository->list(
            select: 'id,title,priority,project_id,created_at',
            where: $where,
            relation: [
                'project:id,name'
            ],
            orderBy: 'priority ASC, created_at DESC'
        );

        $output = [];
        foreach ($tasks as $task) {
            $output[] = [
                'id' => $task->id,
                'title' => $task->title,
                'priority' => $task->priority,
                'projectId' => $task->project_id,
                'projectName' => $task->project->name ?? null,
                'createdAt' => $task->created_at->toDateTimeString(),
            ];
        }

        return $output;
    }

    /**
     * Store new task
     *
     * @param array $data
     * @return array
     */
    public function store(array $data): array
    {
        try {
            // Get max priority for the project
            $maxPriority = \App\Models\Task::where('project_id', $data['project_id'])
                ->max('priority') ?? 0;
            
            $data['priority'] = $maxPriority + 1;

            $this->taskRepository->store(data: $data);

            return generateResponse(
                success: true,
                message: 'Task created successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }

    /**
     * Update existing task
     *
     * @param integer $taskId
     * @param array $data
     * @return array
     */
    public function update(int $taskId, array $data): array
    {
        try {
            $this->taskRepository->update(taskId: $taskId, data: $data);

            return generateResponse(
                success: true,
                message: 'Task updated successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }

    /**
     * Delete a task
     *
     * @param integer $taskId
     * @return array
     */
    public function destroy(int $taskId): array
    {
        try {
            $this->taskRepository->delete(taskId: $taskId);

            return generateResponse(
                success: true,
                message: 'Task deleted successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }

    /**
     * Reorder tasks - update priorities based on new order
     *
     * @param array $taskOrders Array of ['id' => taskId, 'priority' => newPriority]
     * @return array
     */
    public function reorder(array $taskOrders): array
    {
        try {
            $this->taskRepository->updateBatch($taskOrders);

            return generateResponse(
                success: true,
                message: 'Tasks reordered successfully',
            );
        } catch (\Throwable $th) {
            return generateResponse(
                success: false,
                message: formatThrowableMessage($th),
            );
        }
    }
}