<template>
    <div v-if="calendar" class="grid gap-6">
        <header class="grid gap-1">
            <h1 class="text-2xl font-bold tracking-tight">{{ calendar.title }}</h1>
            <p class="text-muted-foreground first-letter:uppercase">{{ detailsLabel }}</p>
            <p class="text-sm text-muted-foreground">{{ timezoneLabel }}</p>
        </header>

        <Card v-if="createdBooking">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <CircleCheck class="size-5 text-primary" />
                    {{ t('booking.doneTitle') }}
                </CardTitle>
                <CardDescription>{{ createdBookingLabel }}</CardDescription>
            </CardHeader>
            <CardContent class="flex flex-wrap gap-3">
                <Button as-child>
                    <RouterLink :to="{ name: routeNames.bookings }">{{ t('nav.myBookings') }}</RouterLink>
                </Button>
                <Button variant="outline" @click="createdBooking = null">{{ t('booking.bookAnother') }}</Button>
            </CardContent>
        </Card>

        <Alert v-else-if="!hasSlots">
            <Info />
            <AlertDescription>{{ t('booking.noSlots') }}</AlertDescription>
        </Alert>

        <template v-else>
            <SlotPicker v-model:selected-start="selectedStart" :calendar="calendar" />
            <Card v-if="selectedStart">
                <CardHeader>
                    <CardTitle>{{ selectedStartLabel }}</CardTitle>
                    <CardDescription v-if="!needsIdentity">
                        {{ t('booking.client', { client: clientLabel }) }}
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <IdentityForm
                        v-if="needsIdentity"
                        mode="register"
                        :submit-label="t('booking.submit')"
                        @signed-in="handleBook"
                    />
                    <LoadingButton v-else size="lg" class="w-full" :is-loading="isBooking" @click="handleBook">
                        {{ t('booking.submit') }}
                    </LoadingButton>
                </CardContent>
            </Card>
        </template>
    </div>

    <ErrorAlert v-else-if="error" :message="loadErrorMessage" />
    <PageSpinner v-else :label="t('booking.loading')" />
</template>

<script setup lang="ts">
import type { TBooking } from '@/models/booking'

import { CircleCheck, Info } from '@lucide/vue'
import { useQuery, useQueryCache } from '@pinia/colada'
import { computed, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { toast } from 'vue-sonner'

import { useCreateBookingMutation } from '@/queries/bookings/bookingsMutations'
import { publicCalendarQuery } from '@/queries/calendar/calendarQueries'
import { sessionQueryKeys } from '@/queries/session/sessionQueries'
import { useCurrentUser } from '@/queries/session/useCurrentUser'
import { routeNames } from '@/router/routes'
import ErrorAlert from '@/shared/feedback/ErrorAlert.vue'
import PageSpinner from '@/shared/feedback/PageSpinner.vue'
import { formatDateTime, formatTimezone } from '@/shared/formatters/dates'
import { formatPhone } from '@/shared/formatters/phone'
import LoadingButton from '@/shared/forms/LoadingButton.vue'
import { getErrorMessage, getErrorStatus, isSessionExpired } from '@/shared/http/apiErrors'
import { Alert, AlertDescription } from '@/shared/ui/alert'
import { Button } from '@/shared/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/ui/card'
import IdentityForm from '@/widgets/IdentityForm/IdentityForm.vue'
import SlotPicker from '@/widgets/SlotPicker/SlotPicker.vue'

const { token } = defineProps<{ token: string }>()

const { t, locale } = useI18n()
const queryCache = useQueryCache()
const { user } = useCurrentUser()
const { data: calendar, error } = useQuery(() => publicCalendarQuery(token))
const { mutateAsync: createBooking, asyncStatus } = useCreateBookingMutation()

const selectedStart = ref('')
const createdBooking = ref<TBooking | null>(null)
const needsIdentity = ref(false)

const isBooking = computed(() => asyncStatus.value === 'loading')
const hasSlots = computed(() =>
    (calendar.value?.days ?? []).some((day) => day.slots.some((slot) => slot.free_seats > 0)),
)
const clientLabel = computed(() =>
    user.value ? `${user.value.first_name} ${user.value.last_name}, ${formatPhone(user.value.phone)}` : '',
)
const loadErrorMessage = computed(() =>
    getErrorStatus(error.value) === 404 ? t('booking.notFound') : getErrorMessage(error.value),
)
const detailsLabel = computed(() => {
    if (!calendar.value) {
        return ''
    }

    const { capacity, format, owner_name: owner, title } = calendar.value
    const details = t('booking.details', {
        format: format === 'group' ? t('booking.group', { capacity }) : t('booking.individual'),
    })

    return owner === title ? details : t('booking.detailsWithOwner', { owner, details })
})
const timezoneLabel = computed(() =>
    calendar.value ? t('booking.timezone', { timezone: formatTimezone(locale.value, calendar.value.timezone) }) : '',
)
const selectedStartLabel = computed(() =>
    calendar.value && selectedStart.value
        ? formatDateTime(locale.value, selectedStart.value, calendar.value.timezone)
        : '',
)
const createdBookingLabel = computed(() =>
    createdBooking.value
        ? formatDateTime(locale.value, createdBooking.value.starts_at, createdBooking.value.calendar.timezone)
        : '',
)

watch(selectedStart, (startsAt) => {
    if (startsAt) {
        needsIdentity.value = !user.value
    }
})

const handleBook = async (): Promise<void> => {
    try {
        createdBooking.value = await createBooking({ token, startsAt: selectedStart.value })
        selectedStart.value = ''
    } catch (bookingError: unknown) {
        await handleBookingError(bookingError)
    }
}

const handleBookingError = async (bookingError: unknown): Promise<void> => {
    if (isSessionExpired(bookingError)) {
        needsIdentity.value = true
        toast.error(getErrorMessage(bookingError))
        await queryCache.invalidateQueries({ key: sessionQueryKeys.root })
        return
    }

    if (getErrorStatus(bookingError) === 409) {
        selectedStart.value = ''
    } else {
        needsIdentity.value = !user.value
    }

    toast.error(getErrorMessage(bookingError))
}
</script>
