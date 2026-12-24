<template>
    <AlertDialog v-model:open="isOpen">
        <AlertDialogContent>
            <AlertDialogHeader>
                <AlertDialogTitle>{{ title }}</AlertDialogTitle>
                <AlertDialogDescription>{{ description }}</AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>{{ cancelLabel }}</AlertDialogCancel>
                <AlertDialogAction :class="actionClass" @click="emit('confirm')">
                    {{ confirmLabel }}
                </AlertDialogAction>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>

<script setup lang="ts">
import { computed } from 'vue'

import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/shared/ui/alert-dialog'
import { buttonVariants } from '@/shared/ui/button'

const { isDestructive = false } = defineProps<{
    title: string
    description: string
    confirmLabel: string
    cancelLabel: string
    isDestructive?: boolean
}>()
const isOpen = defineModel<boolean>('open', { required: true })
const emit = defineEmits<{ confirm: [] }>()

const actionClass = computed(() => buttonVariants({ variant: isDestructive ? 'destructive' : 'default' }))
</script>
