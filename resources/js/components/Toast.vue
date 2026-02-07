<script setup lang="ts">
import { CheckCircle2, XCircle, AlertCircle, Info, X } from 'lucide-vue-next';
import { useToast } from '@/composables/useToast';

const { toasts, remove } = useToast();

const getIcon = (type: string) => {
    switch (type) {
        case 'success':
            return CheckCircle2;
        case 'error':
            return XCircle;
        case 'warning':
            return AlertCircle;
        default:
            return Info;
    }
};

const getColorClasses = (type: string) => {
    switch (type) {
        case 'success':
            return 'bg-success/10 text-success border-success/20';
        case 'error':
            return 'bg-danger/10 text-danger border-danger/20';
        case 'warning':
            return 'bg-warning/10 text-warning border-warning/20';
        default:
            return 'bg-info/10 text-info border-info/20';
    }
};
</script>

<template>
    <div
        class="pointer-events-none fixed inset-x-0 top-0 z-50 flex flex-col items-center gap-2 p-4"
    >
        <TransitionGroup
            name="toast"
            tag="div"
            class="flex w-full max-w-md flex-col gap-2"
        >
            <div
                v-for="toast in toasts"
                :key="toast.id"
                :class="[
                    'pointer-events-auto flex items-center gap-3 rounded-lg border px-4 py-3 shadow-lg',
                    getColorClasses(toast.type),
                ]"
            >
                <component :is="getIcon(toast.type)" class="h-5 w-5 shrink-0" />
                <p class="flex-1 text-sm font-medium">{{ toast.message }}</p>
                <button
                    @click="remove(toast.id)"
                    class="shrink-0 rounded-sm opacity-70 transition-opacity hover:opacity-100"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </TransitionGroup>
    </div>
</template>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}

.toast-enter-from {
    opacity: 0;
    transform: translateY(-1rem);
}

.toast-leave-to {
    opacity: 0;
    transform: translateX(1rem);
}

.toast-move {
    transition: transform 0.3s ease;
}
</style>
