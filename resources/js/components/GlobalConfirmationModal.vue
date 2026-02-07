<script setup lang="ts">
import { ref, watch } from 'vue';
import Button from './ui/button/Button.vue';
import Dialog from './ui/dialog/Dialog.vue';
import DialogClose from './ui/dialog/DialogClose.vue';
import DialogContent from './ui/dialog/DialogContent.vue';
import DialogDescription from './ui/dialog/DialogDescription.vue';
import DialogFooter from './ui/dialog/DialogFooter.vue';
import DialogHeader from './ui/dialog/DialogHeader.vue';
import DialogTitle from './ui/dialog/DialogTitle.vue';

const props = defineProps<{
    modelValue: boolean;
    title: string;
    description: string;
    confirmButtonText?: string;
    loading: boolean;
    cancelButtonText?: string;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void;
    (e: 'confirm'): void;
}>();

const isOpen = ref(false)

watch(
    () => props.modelValue,
    (newVal) => {
        isOpen.value = newVal;
    },
);

// Update parent model value when dialog closes or opens
watch(isOpen, (newVal) => {
    if (newVal !== props.modelValue) {
        emit('update:modelValue', newVal);
    }
});
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription>
                    {{ description }}
                </DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2">
                <DialogClose as-child>
                    <Button 
                        variant="secondary"
                        :disabled="loading"
                    >
                        {{ cancelButtonText || 'Cancel' }}
                    </Button>
                </DialogClose>
                <Button 
                    variant="destructive"
                    :disabled="loading"
                    @click="emit('confirm')"
                >
                    {{ loading ? (confirmButtonText || 'Deleting...') : (confirmButtonText || 'Delete') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>