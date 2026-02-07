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
import { handleValidation } from '@/lib/handleValidation';
import { storeProject, updateProject } from '@/service/project';
import type { ProjectListDto } from '@/types/project-list';
import type { ProjectPayloadDto } from '@/types/project-payload';

const formData = ref<ProjectPayloadDto>({ name: ''});
const errors = ref<Record<string, string>>({});
const { success, error } = useToast();

const props = defineProps<{
    modelValue: boolean;
    selectedProject: ProjectListDto | null;
}>();

const isDialogOpen = ref(props.modelValue);
const title = ref('Create New Project');
const formDescription = ref('Add new project to organize your tasks.');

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
        if (props.selectedProject) {
            // Update existing project
            response = await updateProject(props.selectedProject.id, formData.value);
        } else {
            // Create new project
            response = await storeProject(formData.value);
        }

        // Show success notification
        emit('update:modelValue', false);
        emit('refresh');

        handleNotification(response);
    } catch (err: any) {
        handleError(err);
    }
};

const handleError = (error: any) => {
    // Handle validation errors (422)
    if (error.response?.status === 422 && error.response?.data?.errors) {
        errors.value = handleValidation(error.response);
    } else {
        // Show error notification for other errors
        error(error.response?.data?.message || 'An error occurred while saving the project.');
    }
}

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

// Look project id props changes
watch(
    () => props.selectedProject,
    (newVal) => {
        errors.value = {}; // Clear errors
        if (newVal) {
            title.value = 'Edit Project';
            formDescription.value = 'Update project details.';
            formData.value = { name: newVal.name };
        } else {
            title.value = 'Create New Project';
            formDescription.value = 'Add new project to organize your tasks.';
            formData.value = { name: ''};
        }
    },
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
                    <Label for="name">Project Name</Label>
                    <Input
                        id="name"
                        v-model="formData.name"
                        placeholder="Enter project name"
                        required
                    />
                    <InputError :message="errors.name" />
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="emit('update:modelValue', false)"
                    >
                        Cancel
                    </Button>
                    <Button type="submit">Create Project</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>