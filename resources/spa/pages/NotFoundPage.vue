<template>
    <div class="mx-auto grid max-w-md justify-items-start gap-4 pt-6">
        <h1 class="text-2xl font-bold tracking-tight">{{ t('notFound.title') }}</h1>
        <Button variant="outline" as-child>
            <RouterLink :to="{ name: routeNames.home }">{{ t('notFound.home') }}</RouterLink>
        </Button>
    </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n'

import { routeNames } from '@/router/routes'
import { Button } from '@/shared/ui/button'

const { t } = useI18n()
</script>
