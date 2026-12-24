<template>
    <div class="grid gap-6">
        <h1 class="text-2xl font-bold tracking-tight">{{ t('myBookings.title') }}</h1>
        <ErrorAlert v-if="error" :message="getErrorMessage(error)" />
        <PageSpinner v-else-if="!bookings" :label="t('myBookings.loading')" />
        <p v-else-if="bookings.length === 0" class="text-muted-foreground">{{ t('myBookings.empty') }}</p>
        <template v-else>
            <section v-if="upcomingBookings.length > 0" class="grid gap-3">
                <h2 class="text-lg font-semibold">{{ t('myBookings.upcoming') }}</h2>
                <BookingCard
                    v-for="booking in upcomingBookings"
                    :key="booking.id"
                    :booking="booking"
                    :is-canceling="booking.id === cancelingId"
                    @cancel="handleCancelRequest(booking)"
                />
            </section>
            <section v-if="pastBookings.length > 0" class="grid gap-3">
                <h2 class="text-lg font-semibold">{{ t('myBookings.past') }}</h2>
                <BookingCard
                    v-for="booking in pastBookings"
                    :key="booking.id"
                    :booking="booking"
                    :is-canceling="false"
                />
            </section>
        </template>
        <ConfirmDialog
            v-model:open="isCancelOpen"
            is-destructive
            :title="t('myBookings.cancelTitle')"
            :description="bookingToCancelLabel"
            :confirm-label="t('myBookings.cancelConfirm')"
            :cancel-label="t('myBookings.cancelKeep')"
            @confirm="handleCancelConfirm"
        />
    </div>
</template>

<script setup lang="ts">
import type { TBooking } from '@/models/booking'

import { useQuery } from '@pinia/colada'
import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { toast } from 'vue-sonner'

import { useCancelBookingMutation } from '@/queries/bookings/bookingsMutations'
import { myBookingsQuery } from '@/queries/bookings/bookingsQueries'
import { useCurrentUser } from '@/queries/session/useCurrentUser'
import ConfirmDialog from '@/shared/feedback/ConfirmDialog.vue'
import ErrorAlert from '@/shared/feedback/ErrorAlert.vue'
import PageSpinner from '@/shared/feedback/PageSpinner.vue'
import { formatDateTime } from '@/shared/formatters/dates'
import { getErrorMessage } from '@/shared/http/apiErrors'
import BookingCard from '@/widgets/BookingCard/BookingCard.vue'

const { t, locale } = useI18n()
const { userId } = useCurrentUser()
const { data: bookings, error } = useQuery(() => myBookingsQuery(userId.value))
const { mutateAsync: cancelBooking, asyncStatus, variables } = useCancelBookingMutation()

const bookingToCancel = ref<TBooking | null>(null)
const isCancelOpen = ref(false)

const upcomingBookings = computed(() => (bookings.value ?? []).filter((booking) => booking.is_cancelable))
const pastBookings = computed(() => (bookings.value ?? []).filter((booking) => !booking.is_cancelable).reverse())
const cancelingId = computed(() => (asyncStatus.value === 'loading' ? variables.value : undefined))
const bookingToCancelLabel = computed(() => {
    if (!bookingToCancel.value) {
        return ''
    }

    const { calendar, starts_at: startsAt } = bookingToCancel.value

    return `${calendar.title}, ${formatDateTime(locale.value, startsAt, calendar.timezone)}`
})

const handleCancelRequest = (booking: TBooking): void => {
    bookingToCancel.value = booking
    isCancelOpen.value = true
}

const handleCancelConfirm = async (): Promise<void> => {
    if (!bookingToCancel.value) {
        return
    }

    try {
        await cancelBooking(bookingToCancel.value.id)
        toast.success(t('myBookings.canceledToast'))
    } catch (cancelError: unknown) {
        toast.error(getErrorMessage(cancelError))
    }
}
</script>
