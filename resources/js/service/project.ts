import axios from "axios";
import type { ProjectPayloadDto } from "@/types/project-payload";

export const storeProject = async (data: ProjectPayloadDto) => {
    try {
        const response = await axios.post('/projects', data);
        return response.data;
    } catch (error) {
        throw error;
    }
}

export const updateProject = async (id: number, data: ProjectPayloadDto) => {
    try {
        const response = await axios.put(`/projects/${id}`, data);
        return response.data;
    } catch (error) {
        throw error;
    }
}

export const deleteProject = async (id: number) => {
    try {
        const response = await axios.delete(`/projects/${id}`);
        return response.data;
    } catch (error) {
        throw error;
    }
}