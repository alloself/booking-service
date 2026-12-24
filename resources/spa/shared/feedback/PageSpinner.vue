<template>
    <div class="flex justify-center py-16">
        <Spinner class="size-8 text-primary" :aria-label="label" />
    </div>
</template>

<script setup lang="ts">
import { Spinner } from '@/shared/ui/spinner'

defineProps<{ label: string }>()
</script>
