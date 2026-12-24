<template>
    <div v-if="calendar" class="grid gap-6">
        <h1 class="text-2xl font-bold tracking-tight">{{ calendar.title }}</h1>
        <Card v-if="calendar.token">
            <CardHeader>
                <CardTitle>{{ t('schedule.linkTitle') }}</CardTitle>
            </CardHeader>
            <CardContent class="flex flex-wrap items-center justify-between gap-3">
                <a
                    class="wrap-anywhere text-primary underline-offset-4 hover:underline"
                    :href="calendarUrl"
                    target="_blank"
                    rel="noopener"
                    >{{ calendarUrl }}</a
                >
                <Button variant="outline" @click="copy(calendarUrl)">
                    <component :is="copied ? Check : Copy" />
                    {{ copied ? t('schedule.copied') : t('schedule.copyLink') }}
                </Button>
            </CardContent>
        </Card>
        <ScheduleForm :calendar="calendar" />
    </div>
</template>

<script setup lang="ts">
import { Check, Copy } from '@lucide/vue'
import { useQuery } from '@pinia/colada'
import { useClipboard } from '@vueuse/core'
import { computed, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { useRouter } from 'vue-router'

import { ownCalendarQuery } from '@/queries/calendar/calendarQueries'
import { useCurrentUser } from '@/queries/session/useCurrentUser'
import { routeNames } from '@/router/routes'
import { Button } from '@/shared/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/ui/card'
import ScheduleForm from '@/widgets/ScheduleForm/ScheduleForm.vue'

const { t } = useI18n()
const router = useRouter()
const { userId } = useCurrentUser()
const { data: ownCalendar } = useQuery(() => ownCalendarQuery(userId.value))
const { copy, copied } = useClipboard({ legacy: true })

const calendar = computed(() => ownCalendar.value?.calendar)
const calendarUrl = computed(() => {
    const token = calendar.value?.token

    return token
        ? new URL(router.resolve({ name: routeNames.calendar, params: { token } }).href, window.location.origin).href
        : ''
})

watch(calendarUrl, () => window.scrollTo({ top: 0, behavior: 'smooth' }))
</script>
