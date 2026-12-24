<template>
    <div class="mx-auto grid max-w-md gap-6 pt-6">
        <h1 class="text-3xl font-bold tracking-tight text-balance">{{ t('home.title') }}</h1>
        <p class="text-muted-foreground">{{ t('home.lead') }}</p>
        <div class="grid gap-3">
            <Button size="lg" as-child>
                <RouterLink :to="{ name: routeNames.register }">{{
                    user ? t('nav.createCalendar') : t('register.submit')
                }}</RouterLink>
            </Button>
            <Button size="lg" variant="outline" as-child>
                <RouterLink v-if="user" :to="{ name: routeNames.bookings }">{{ t('nav.myBookings') }}</RouterLink>
                <RouterLink v-else :to="{ name: routeNames.login }">{{ t('home.login') }}</RouterLink>
            </Button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n'

import { useCurrentUser } from '@/queries/session/useCurrentUser'
import { routeNames } from '@/router/routes'
import { Button } from '@/shared/ui/button'

const { t } = useI18n()
const { user } = useCurrentUser()
</script>
