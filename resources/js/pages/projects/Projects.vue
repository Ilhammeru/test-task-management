<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Edit, Plus, Trash2 } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import GlobalConfirmationModal from '@/components/GlobalConfirmationModal.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import CardContent from '@/components/ui/card/CardContent.vue';
import { useToast } from '@/composables/useToast';
import AppLayout from '@/layouts/AppLayout.vue';
import { deleteProject } from '@/service/project';
import { type BreadcrumbItem } from '@/types';
import type { ProjectListDto } from '@/types/project-list';
import ProjectForm from './ProjectForm.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Projects', href: '' },
];

// Receive projects from controller via Inertia props
const props = defineProps<{
    projects: ProjectListDto[];
}>();

const isDialogOpen = ref(false);
const selectedProject = ref<ProjectListDto | null>(null);
const isDeleteDialogOpen = ref(false);
const deleteDescription = ref('');
const projectToDelete = ref<ProjectListDto | null>(null);
const isDeleting = ref(false);
const { success, error } = useToast();

const editProject = (project: ProjectListDto) => {
    // Get project from current project lists
    selectedProject.value = props.projects.find(p => p.id === project.id) || null;
    isDialogOpen.value = true;
}

const confirmDelete = (project: ProjectListDto) => {
    projectToDelete.value = project;
    isDeleteDialogOpen.value = true;
    deleteDescription.value = `Are you sure you want to delete "${project.name}"? This action cannot be undone and all tasks associated with this project will also be deleted.`;
}

const handleDelete = async () => {
    if (!projectToDelete.value) return;
    
    isDeleting.value = true;
    
    try {
        const response = await deleteProject(projectToDelete.value.id);
        
        if (response.success) {
            success(response.message || 'Project deleted successfully');
            isDeleteDialogOpen.value = false;
            projectToDelete.value = null;
            router.reload();
        } else {
            error(response.message || 'Failed to delete project');
        }
    } catch (err: any) {
        error('Failed to delete project. Please try again.');
        console.error('Error deleting project:', err);
    } finally {
        isDeleting.value = false;
    }
}

const refresh = () => {
    router.reload();
}

watch(
    () => isDeleteDialogOpen.value,
    (newVal) => {
        if (!newVal) {
            projectToDelete.value = null;
            isDeleting.value = false;
        }
    }
);
</script>

<template>
    <Head title="Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex items-center justify-center px-6 py-8">
            <div class="w-full max-w-4xl space-y-6">
                <div class="flex justify-end">
                    <Button
                        variant="default"
                        class="gap-2"
                        @click="isDialogOpen = true"
                    >
                        <Plus class="h-4 w-4" />
                        Add Project
                    </Button>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <Card
                        v-for="project in projects"
                        :key="project.id"
                        class="cursor-pointer transition-all hover:shadow-md"
                    >
                        <CardContent>
                            <div class="flex align-middle justify-between">
                                <div class="px-6">
                                    <h3 class="text-lg font-semibold text-foreground">
                                        {{ project.name }}
                                    </h3>
                                    <p class="mt-2 text-sm text-muted-foreground">
                                        {{ project.taskCount }}
                                        task{{ project.taskCount !== 1 ? 's' : '' }}
                                    </p>
                                </div>

                                <div class="flex gap-2">
                                    <Edit 
                                        class="h-4 w-4 cursor-pointer text-muted-foreground hover:text-foreground transition-colors" 
                                        @click.prevent="editProject(project)"
                                    />
                                    <Trash2 
                                        class="h-4 w-4 cursor-pointer text-muted-foreground hover:text-destructive transition-colors" 
                                        @click.prevent="confirmDelete(project)"
                                    />
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div
                    v-if="projects.length === 0"
                    class="flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-muted/20 py-16 text-center"
                >
                    <p class="text-sm text-muted-foreground">
                        No projects yet. Create your first project to get
                        started.
                    </p>
                </div>
            </div>
        </div>

        <ProjectForm v-model="isDialogOpen"
            :selected-project="selectedProject"
            @update:model-value="selectedProject = null"
            @refresh="refresh"></ProjectForm>

        <!-- Confirmation modal -->
        <GlobalConfirmationModal
            v-model="isDeleteDialogOpen"
            title="Delete Project"
            :description="deleteDescription"
            :loading="isDeleting"
            confirm-button-text="Delete"
            cancel-button-text="Cancel"
            @confirm="handleDelete"
        />
    </AppLayout>
</template>

