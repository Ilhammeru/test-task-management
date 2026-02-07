<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Edit, GripVertical, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import GlobalConfirmationModal from '@/components/GlobalConfirmationModal.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import Label from '@/components/ui/label/Label.vue';
import { useToast } from '@/composables/useToast';
import AppLayout from '@/layouts/AppLayout.vue';
import { deleteTask, reorderTasks } from '@/service/task';
import { type BreadcrumbItem } from '@/types';
import type { ProjectListDto } from '@/types/project-list';
import type { TaskListDto } from '@/types/task-list';
import TaskForm from './TaskForm.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Tasks', href: '' },
];

const props = defineProps<{
    tasks: TaskListDto[];
    projects: ProjectListDto[];
    selectedProjectId?: number | null;
}>();

const isDialogOpen = ref(false);
const selectedTask = ref<TaskListDto | null>(null);
const isDeleteDialogOpen = ref(false);
const taskToDelete = ref<TaskListDto | null>(null);
const isDeleting = ref(false);
const { success, error } = useToast();

const deleteDescription = computed(() => `Are you sure you want to delete "${taskToDelete.value?.title}"? This action cannot be undone.`);
    
// Project filter
const selectedProject = ref<number | null>(props.selectedProjectId || null);
const localTasks = ref<TaskListDto[]>([...props.tasks]);

// Update local tasks
watch(() => props.tasks, (newTasks) => {
    localTasks.value = [...newTasks];
});

// Handle project filter change
const handleProjectFilter = (projectId: number | null) => {
    selectedProject.value = projectId;
    const params = projectId ? { project_id: projectId } : {};
    router.get('/tasks', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

// Drag and drop state
const draggedTask = ref<TaskListDto | null>(null);
const dragOverIndex = ref<number | null>(null);

const handleDragStart = (task: TaskListDto) => {
    draggedTask.value = task;
};

const handleDragOver = (event: DragEvent, index: number) => {
    event.preventDefault();
    dragOverIndex.value = index;
};

const handleDragLeave = () => {
    dragOverIndex.value = null;
};

const handleDrop = async (event: DragEvent, dropIndex: number) => {
    event.preventDefault();
    dragOverIndex.value = null;

    if (!draggedTask.value) return;

    const draggedIndex = localTasks.value.findIndex(t => t.id === draggedTask.value!.id);
    if (draggedIndex === -1 || draggedIndex === dropIndex) {
        draggedTask.value = null;
        return;
    }

    // Create new array with reordered tasks
    const newTasks = [...localTasks.value];
    const [removed] = newTasks.splice(draggedIndex, 1);
    newTasks.splice(dropIndex, 0, removed);

    // Update priorities (1-indexed)
    const updates = newTasks.map((task, index) => ({
        id: task.id,
        priority: index + 1
    }));

    localTasks.value = newTasks.map((task, index) => ({
        ...task,
        priority: index + 1
    }));

    try {
        const response = await reorderTasks(updates);
        if (response.success) {
            success(response.message || 'Tasks reordered successfully');
        } else {
            error(response.message || 'Failed to reorder tasks');
            localTasks.value = [...props.tasks];
        }
    } catch (err: any) {
        error(err.response?.data?.message || 'Failed to reorder tasks. Please try again.');
        localTasks.value = [...props.tasks];
    }

    draggedTask.value = null;
};

const handleDragEnd = () => {
    draggedTask.value = null;
    dragOverIndex.value = null;
};

const openCreateDialog = () => {
    selectedTask.value = null;
    isDialogOpen.value = true;
};

const editTask = (task: TaskListDto) => {
    selectedTask.value = task;
    isDialogOpen.value = true;
};

const confirmDelete = (task: TaskListDto) => {
    taskToDelete.value = task;
    isDeleteDialogOpen.value = true;
};

const handleDelete = async () => {
    if (!taskToDelete.value) return;
    
    isDeleting.value = true;
    
    try {
        const response = await deleteTask(taskToDelete.value.id);
        
        if (response.success) {
            success(response.message || 'Task deleted successfully');
            isDeleteDialogOpen.value = false;
            taskToDelete.value = null;
            refresh();
        } else {
            error(response.message || 'Failed to delete task');
        }
    } catch (err: any) {
        error(err.response?.data?.message || 'Failed to delete task. Please try again.');
    } finally {
        isDeleting.value = false;
    }
};

const refresh = () => {
    const params = selectedProject.value ? { project_id: selectedProject.value } : {};
    router.get('/tasks', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

watch(
    () => isDeleteDialogOpen.value,
    (newVal) => {
        if (!newVal) {
            taskToDelete.value = null;
            isDeleting.value = false;
        }
    }
);
</script>

<template>
    <Head title="Tasks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex items-center justify-center px-6 py-8">
            <div class="w-full max-w-4xl space-y-6">

                <!-- Start filter section -->
                <div class="flex items-center justify-between gap-4">
                    <div class="flex-1">
                        <Label for="project-filter" class="mb-2 block text-sm font-medium">
                            Filter by Project
                        </Label>
                        <select
                            id="project-filter"
                            v-model="selectedProject"
                            @change="handleProjectFilter(selectedProject)"
                            class="flex h-9 w-full max-w-xs rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        >
                            <option :value="null">All Projects</option>
                            <option 
                                v-for="project in projects" 
                                :key="project.id" 
                                :value="project.id"
                            >
                                {{ project.name }}
                            </option>
                        </select>
                    </div>
                    
                    <Button
                        variant="default"
                        class="gap-2"
                        @click="openCreateDialog"
                    >
                        <Plus class="h-4 w-4" />
                        Add Task
                    </Button>
                </div>
                <!-- End filter section -->

                <!-- Start list section -->
                <div class="space-y-2">
                    <div
                        v-for="(task, index) in localTasks"
                        :key="task.id"
                        draggable="true"
                        @dragstart="handleDragStart(task)"
                        @dragover="handleDragOver($event, index)"
                        @dragleave="handleDragLeave"
                        @drop="handleDrop($event, index)"
                        @dragend="handleDragEnd"
                        :class="[
                            'group relative transition-all',
                            dragOverIndex === index && draggedTask?.id !== task.id
                                ? 'border-t-2 border-primary pt-2'
                                : ''
                        ]"
                    >
                        <Card 
                            class="cursor-move transition-all hover:shadow-md"
                            :class="[
                                draggedTask?.id === task.id ? 'opacity-50' : ''
                            ]"
                        >
                            <CardContent class="flex items-center gap-4 p-4">
                                <!-- Drag handle -->
                                <GripVertical class="h-5 w-5 text-muted-foreground shrink-0 cursor-grab active:cursor-grabbing" />
                                
                                <!-- Priority badge -->
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                                    {{ task.priority }}
                                </div>

                                <!-- Task info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-semibold text-foreground truncate">
                                        {{ task.title }}
                                    </h3>
                                    <p class="text-sm text-muted-foreground">
                                        {{ task.projectName }}
                                    </p>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2 shrink-0">
                                    <Edit 
                                        class="h-4 w-4 cursor-pointer text-muted-foreground hover:text-foreground transition-colors" 
                                        @click.stop="editTask(task)"
                                    />
                                    <Trash2 
                                        class="h-4 w-4 cursor-pointer text-muted-foreground hover:text-destructive transition-colors" 
                                        @click.stop="confirmDelete(task)"
                                    />
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
                <!-- End list section -->

                <div
                    v-if="localTasks.length === 0"
                    class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/20 py-16 text-center"
                >
                    <p class="text-sm text-muted-foreground">
                        {{ selectedProject 
                            ? 'No tasks in this project yet. Create your first task to get started.' 
                            : 'No tasks yet. Create your first task to get started.'
                        }}
                    </p>
                </div>
            </div>
        </div>

        <TaskForm 
            v-model="isDialogOpen"
            :selected-task="selectedTask"
            :projects="projects"
            :default-project-id="selectedProject"
            @update:model-value="selectedTask = null"
            @refresh="refresh"
        />

        <!-- Confirmation modal -->
        <GlobalConfirmationModal
            v-model="isDeleteDialogOpen"
            title="Delete Task"
            :description="deleteDescription"
            :loading="isDeleting"
            confirm-button-text="Delete"
            cancel-button-text="Cancel"
            @confirm="handleDelete"
        />
    </AppLayout>
</template>

