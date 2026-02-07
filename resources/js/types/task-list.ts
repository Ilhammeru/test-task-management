export interface TaskListDto {
    id: number;
    title: string;
    priority: number;
    projectId: number;
    projectName: string | null;
    createdAt: string;
}
