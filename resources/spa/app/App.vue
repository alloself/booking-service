<template>
    <AppLayout>
        <RouterView />
    </AppLayout>
    <Toaster position="top-center" rich-colors />
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout/AppLayout.vue'
import { Toaster } from '@/shared/ui/sonner'
</script>
