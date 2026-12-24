<template>
    <Button :disabled="isLoading">
        <Spinner v-if="isLoading" aria-hidden="true" />
        <slot />
    </Button>
</template>

<script setup lang="ts">
import { Button } from '@/shared/ui/button'
import { Spinner } from '@/shared/ui/spinner'

defineProps<{ isLoading: boolean }>()
</script>
