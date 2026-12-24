<template>
    <Alert variant="destructive">
        <CircleAlert />
        <AlertDescription>{{ message }}</AlertDescription>
    </Alert>
</template>

<script setup lang="ts">
import { CircleAlert } from '@lucide/vue'

import { Alert, AlertDescription } from '@/shared/ui/alert'

defineProps<{ message: string }>()
</script>
