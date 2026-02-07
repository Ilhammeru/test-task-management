<script setup lang="ts">
import { ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import DialogDescription from '@/components/ui/dialog/DialogDescription.vue';
import DialogFooter from '@/components/ui/dialog/DialogFooter.vue';
import DialogHeader from '@/components/ui/dialog/DialogHeader.vue';
import DialogTitle from '@/components/ui/dialog/DialogTitle.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useToast } from '@/composables/useToast';
import { storeTask, updateTask } from '@/service/task';
import type { ProjectListDto } from '@/types/project-list';
import type { TaskListDto } from '@/types/task-list';
import type { TaskPayloadDto } from '@/types/task-payload';

const formData = ref<TaskPayloadDto>({ title: '', project_id: 0 });
const errors = ref<Record<string, string>>({});
const { success, error } = useToast();

const props = defineProps<{
    modelValue: boolean;
    selectedTask: TaskListDto | null;
    projects: ProjectListDto[];
    defaultProjectId?: number | null;
}>();

const isDialogOpen = ref(props.modelValue);
const title = ref('Create New Task');
const formDescription = ref('Add a new task to your project.');

const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void;
    (e: 'refresh'): void;
}>();

const handleSubmit = async () => {
    let response;
    // Clear previous errors
    errors.value = {};

    try {
        // Post data
        if (props.selectedTask) {
            // Update existing task
            response = await updateTask(props.selectedTask.id, formData.value);
        } else {
            // Create new task
            response = await storeTask(formData.value);
        }

        if (response && response.success) {
            // Show success notification
            emit('update:modelValue', false);
            emit('refresh');
        }

        handleNotification(response);
    } catch (err: any) {
        // Handle validation errors (422)
        if (err.response?.status === 422 && err.response?.data?.errors) {
            // Laravel returns errors as { field: ["error message"] }
            const validationErrors = err.response.data.errors;
            Object.keys(validationErrors).forEach((field) => {
                errors.value[field] = validationErrors[field][0]; // Get first error message
            });
            error('Please fix the validation errors.');
        } else {
            // Show error notification for other errors
            error('Failed to save task. Please try again.');
        }
        console.error('Error saving task:', err);
    }
};

const handleNotification = (response: any) => {
    if (response.success) {
        success(response.message);
    } else {
        error(response.message);
    }
}

// Change the model value from watcher
watch(
    () => props.modelValue,
    (newVal) => {
        isDialogOpen.value = newVal;
    },
);

// Update parent model value when dialog closes or opens
watch(isDialogOpen, (newVal) => {
    if (newVal !== props.modelValue) {
        emit('update:modelValue', newVal);
    }
});

// Look task id props changes
watch(
    () => props.selectedTask,
    (newVal) => {
        errors.value = {}; // Clear errors
        if (newVal) {
            title.value = 'Edit Task';
            formDescription.value = 'Update task details.';
            formData.value = { 
                title: newVal.title,
                project_id: newVal.projectId 
            };
        } else {
            title.value = 'Create New Task';
            formDescription.value = 'Add a new task to your project.';
            formData.value = { 
                title: '',
                project_id: props.defaultProjectId || props.projects[0]?.id || 0
            };
        }
    },
    { immediate: true }
);

// Watch for default project ID changes
watch(
    () => props.defaultProjectId,
    (newVal) => {
        if (newVal && !props.selectedTask) {
            formData.value.project_id = newVal;
        }
    }
);
</script>

<template>
    <Dialog v-model:open="isDialogOpen">
        <DialogContent class="sm:max-w-[425px]">
            <DialogHeader>
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription>
                    {{ formDescription }}
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div class="space-y-2">
                    <Label for="title">Task Name</Label>
                    <Input
                        id="title"
                        v-model="formData.title"
                        placeholder="Enter task name"
                        required
                    />
                    <InputError :message="errors.title" />
                </div>

                <div class="space-y-2">
                    <Label for="project_id">Project</Label>
                    <select
                        id="project_id"
                        v-model="formData.project_id"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
                        required
                    >
                        <option value="" disabled>Select a project</option>
                        <option 
                            v-for="project in projects" 
                            :key="project.id" 
                            :value="project.id"
                        >
                            {{ project.name }}
                        </option>
                    </select>
                    <InputError :message="errors.project_id" />
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="emit('update:modelValue', false)"
                    >
                        Cancel
                    </Button>
                    <Button type="submit">
                        {{ selectedTask ? 'Update' : 'Create' }} Task
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
