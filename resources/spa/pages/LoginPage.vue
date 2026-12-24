<template>
    <Card class="mx-auto w-full max-w-md">
        <CardHeader>
            <h1 class="text-xl leading-none font-semibold">{{ t('login.title') }}</h1>
        </CardHeader>
        <CardContent class="grid gap-5">
            <IdentityForm mode="login" :submit-label="t('nav.login')" @signed-in="handleSignedIn" />
            <p class="text-center text-sm text-muted-foreground">
                {{ t('login.noAccount') }}
                <RouterLink
                    class="font-medium text-primary underline-offset-4 hover:underline"
                    :to="{ name: routeNames.register }"
                >
                    {{ t('login.register') }}
                </RouterLink>
            </p>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import type { TUser } from '@/models/session'

import { useQueryCache } from '@pinia/colada'
import { useI18n } from 'vue-i18n'
import { useRoute, useRouter } from 'vue-router'

import { routeNames } from '@/router/routes'
import { loadUserHome } from '@/router/userHome'
import { Card, CardContent, CardHeader } from '@/shared/ui/card'
import IdentityForm from '@/widgets/IdentityForm/IdentityForm.vue'

const { t } = useI18n()
const route = useRoute()
const router = useRouter()
const queryCache = useQueryCache()

const handleSignedIn = async (user: TUser): Promise<void> => {
    const { redirect } = route.query
    const hasRedirect = typeof redirect === 'string' && redirect.startsWith('/')

    await router.replace(hasRedirect ? redirect : await loadUserHome(queryCache, user.id))
}
</script>
