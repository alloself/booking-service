<template>
    <div class="grid min-w-0 gap-5">
        <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pt-1 pb-3" role="group" :aria-label="t('booking.date')">
            <Button
                v-for="day in dayOptions"
                :key="day.date"
                type="button"
                class="h-auto min-w-16 flex-col gap-0 px-3 py-2"
                :variant="day.isSelected ? 'default' : 'outline'"
                :aria-pressed="day.isSelected"
                :disabled="day.isFull"
                @click="handleDayClick(day.date)"
            >
                <span class="text-xs opacity-80">{{ day.weekday }}</span>
                <span>{{ day.label }}</span>
            </Button>
        </div>
        <div
            class="grid grid-cols-[repeat(auto-fill,minmax(6.5rem,1fr))] gap-2"
            role="group"
            :aria-label="t('booking.time')"
        >
            <Button
                v-for="slot in slotOptions"
                :key="slot.startsAt"
                type="button"
                class="h-auto flex-col gap-0 py-2"
                :variant="slot.isSelected ? 'default' : 'outline'"
                :aria-pressed="slot.isSelected"
                :disabled="slot.isFull"
                @click="selectedStart = slot.startsAt"
            >
                <span class="text-base">{{ slot.time }}</span>
                <span class="text-xs opacity-80">{{ slot.seatsLabel }}</span>
            </Button>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { TPublicCalendar } from '@/models/calendar'

import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'

import { formatCalendarDate, formatTime } from '@/shared/formatters/dates'
import { Button } from '@/shared/ui/button'

const { calendar } = defineProps<{ calendar: TPublicCalendar }>()
const selectedStart = defineModel<string>('selectedStart', { required: true })

const { t, locale } = useI18n()

const chosenDate = ref('')

const daysWithState = computed(() =>
    calendar.days.map((day) => ({ ...day, isFull: day.slots.every((slot) => slot.free_seats === 0) })),
)
const activeDay = computed(
    () =>
        daysWithState.value.find((day) => day.date === chosenDate.value) ??
        daysWithState.value.find((day) => !day.isFull),
)
const dayOptions = computed(() =>
    daysWithState.value.map((day) => ({
        date: day.date,
        isFull: day.isFull,
        isSelected: day.date === activeDay.value?.date,
        weekday: formatCalendarDate(locale.value, day.date, { weekday: 'short' }),
        label: formatCalendarDate(locale.value, day.date, { day: 'numeric', month: 'short' }),
    })),
)

const getSeatsLabel = (freeSeats: number): string => {
    if (calendar.format === 'group') {
        return t('booking.places', freeSeats)
    }

    return freeSeats === 0 ? t('booking.full') : t('booking.free')
}

const slotOptions = computed(() =>
    (activeDay.value?.slots ?? []).map((slot) => ({
        startsAt: slot.starts_at,
        time: formatTime(locale.value, slot.starts_at, calendar.timezone),
        isFull: slot.free_seats === 0,
        isSelected: slot.starts_at === selectedStart.value,
        seatsLabel: getSeatsLabel(slot.free_seats),
    })),
)

const handleDayClick = (date: string): void => {
    chosenDate.value = date
    selectedStart.value = ''
}
</script>
