<template>
    <Card class="mx-auto w-full max-w-md">
        <CardHeader>
            <h1 class="text-xl leading-none font-semibold">
                {{ needsIdentity ? t('register.title') : t('register.newCalendarTitle') }}
            </h1>
            <CardDescription>
                {{ needsIdentity ? t('register.lead') : t('register.newCalendarLead') }}
            </CardDescription>
        </CardHeader>
        <CardContent class="grid gap-5">
            <IdentityForm
                v-if="needsIdentity"
                mode="register"
                :submit-label="t('register.submit')"
                @signed-in="handleOpenCalendar"
            >
                <BusinessNameField v-model="businessName" />
            </IdentityForm>
            <form v-else class="grid gap-5" @submit.prevent="handleOpenCalendar">
                <BusinessNameField v-model="businessName" />
                <LoadingButton type="submit" size="lg" :is-loading="isOpening">
                    {{ t('nav.createCalendar') }}
                </LoadingButton>
            </form>
            <p v-if="needsIdentity" class="text-center text-sm text-muted-foreground">
                {{ t('register.hasAccount') }}
                <RouterLink
                    class="font-medium text-primary underline-offset-4 hover:underline"
                    :to="{ name: routeNames.login }"
                >
                    {{ t('register.login') }}
                </RouterLink>
            </p>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { useRouter } from 'vue-router'
import { toast } from 'vue-sonner'

import { useOpenCalendarMutation } from '@/queries/calendar/calendarMutations'
import { useCurrentUser } from '@/queries/session/useCurrentUser'
import { routeNames } from '@/router/routes'
import LoadingButton from '@/shared/forms/LoadingButton.vue'
import { getErrorMessage, getErrorStatus } from '@/shared/http/apiErrors'
import { Card, CardContent, CardDescription, CardHeader } from '@/shared/ui/card'
import BusinessNameField from '@/widgets/BusinessNameField/BusinessNameField.vue'
import IdentityForm from '@/widgets/IdentityForm/IdentityForm.vue'

const { t } = useI18n()
const router = useRouter()
const { user } = useCurrentUser()
const { mutateAsync: openCalendar, asyncStatus } = useOpenCalendarMutation()

const businessName = ref('')
const needsIdentity = ref(!user.value)

const isOpening = computed(() => asyncStatus.value === 'loading')

const handleOpenCalendar = async (): Promise<void> => {
    const { timeZone } = new Intl.DateTimeFormat().resolvedOptions()

    try {
        await openCalendar({ business_name: businessName.value.trim(), timezone: timeZone })
        await router.push({ name: routeNames.schedule })
    } catch (error: unknown) {
        const hasCalendarAlready = getErrorStatus(error) === 409
        needsIdentity.value = false
        toast.error(getErrorMessage(error))

        if (hasCalendarAlready) {
            await router.push({ name: routeNames.schedule })
        }
    }
}
</script>
