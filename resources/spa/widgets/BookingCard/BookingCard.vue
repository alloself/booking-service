<template>
    <Card class="py-4" :class="{ 'text-muted-foreground': !booking.is_cancelable }">
        <CardContent class="flex flex-wrap items-center justify-between gap-3 px-5">
            <div class="grid gap-0.5">
                <h3 class="font-semibold">{{ booking.calendar.title }}</h3>
                <p>{{ startsAtLabel }}</p>
                <p v-if="booking.is_cancelable" class="text-sm text-muted-foreground">{{ timezoneLabel }}</p>
            </div>
            <LoadingButton
                v-if="booking.is_cancelable"
                variant="outline"
                class="text-destructive hover:text-destructive"
                :is-loading="isCanceling"
                @click="emit('cancel')"
            >
                {{ t('myBookings.cancel') }}
            </LoadingButton>
            <Badge v-else variant="secondary">{{ statusLabel }}</Badge>
        </CardContent>
    </Card>
</template>

<script setup lang="ts">
import type { TBooking } from '@/models/booking'

import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

import { formatDateTime, formatTimezone } from '@/shared/formatters/dates'
import LoadingButton from '@/shared/forms/LoadingButton.vue'
import { Badge } from '@/shared/ui/badge'
import { Card, CardContent } from '@/shared/ui/card'

const { booking } = defineProps<{ booking: TBooking; isCanceling: boolean }>()
const emit = defineEmits<{ cancel: [] }>()

const { t, locale } = useI18n()

const startsAtLabel = computed(() => formatDateTime(locale.value, booking.starts_at, booking.calendar.timezone))
const timezoneLabel = computed(() => formatTimezone(locale.value, booking.calendar.timezone))
const statusLabel = computed(() => (booking.is_canceled ? t('myBookings.canceled') : t('myBookings.finished')))
</script>
