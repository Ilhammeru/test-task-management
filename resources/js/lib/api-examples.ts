/**
 * Axios Usage Examples
 * 
 * Import axios from the configured instance:
 * import axios from '@/lib/axios'
 */

import axios from '@/lib/axios';

// Example API calls

/**
 * GET request
 */
export const getProjects = async () => {
    try {
        const response = await axios.get('/api/projects');
        return response.data;
    } catch (error) {
        console.error('Error fetching projects:', error);
        throw error;
    }
};

/**
 * POST request
 */
export const createProject = async (data: { name: string; description: string }) => {
    try {
        const response = await axios.post('/api/projects', data);
        return response.data;
    } catch (error) {
        console.error('Error creating project:', error);
        throw error;
    }
};

/**
 * PUT request
 */
export const updateProject = async (id: number, data: { name: string; description: string }) => {
    try {
        const response = await axios.put(`/api/projects/${id}`, data);
        return response.data;
    } catch (error) {
        console.error('Error updating project:', error);
        throw error;
    }
};

/**
 * DELETE request
 */
export const deleteProject = async (id: number) => {
    try {
        const response = await axios.delete(`/api/projects/${id}`);
        return response.data;
    } catch (error) {
        console.error('Error deleting project:', error);
        throw error;
    }
};

/**
 * Usage in Vue component:
 * 
 * import { createProject } from '@/lib/api-examples'
 * 
 * const handleSubmit = async () => {
 *     try {
 *         const result = await createProject({ name: 'My Project', description: 'Description' });
 *         console.log('Success:', result);
 *     } catch (error) {
 *         console.error('Failed:', error);
 *     }
 * }
 */
