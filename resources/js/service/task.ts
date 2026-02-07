import axios from "@/lib/axios";
import type { TaskPayloadDto } from "@/types/task-payload";

export const storeTask = async (data: TaskPayloadDto) => {
    try {
        const response = await axios.post('/tasks', data);
        return response.data;
    } catch (error) {
        throw error;
    }
}

export const updateTask = async (id: number, data: TaskPayloadDto) => {
    try {
        const response = await axios.put(`/tasks/${id}`, data);
        return response.data;
    } catch (error) {
        throw error;
    }
}

export const deleteTask = async (id: number) => {
    try {
        const response = await axios.delete(`/tasks/${id}`);
        return response.data;
    } catch (error) {
        throw error;
    }
}

export const reorderTasks = async (tasks: Array<{ id: number; priority: number }>) => {
    try {
        const response = await axios.post('/tasks/reorder', { tasks });
        return response.data;
    } catch (error) {
        throw error;
    }
}
