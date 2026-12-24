<template>
    <div class="grid gap-2 border-t py-3 first:border-t-0 sm:grid-cols-[11rem_1fr]">
        <div class="flex h-9 items-center gap-3">
            <Switch :id="switchId" v-model="day.isWorking" />
            <Label :for="switchId">{{ dayLabel }}</Label>
        </div>
        <div v-if="day.isWorking" class="grid gap-2">
            <div v-for="(interval, index) in day.intervals" :key="index" class="flex items-center gap-2">
                <TimeSelect v-model="interval.starts_at" :label="t('schedule.from', { day: dayLabel })" />
                <Minus class="size-4 text-muted-foreground" aria-hidden="true" />
                <TimeSelect v-model="interval.ends_at" :label="t('schedule.to', { day: dayLabel })" />
                <Button
                    v-if="day.intervals.length > 1"
                    type="button"
                    variant="ghost"
                    size="icon"
                    :aria-label="t('schedule.removeInterval', { day: dayLabel })"
                    @click="handleRemove(index)"
                >
                    <X />
                </Button>
            </div>
            <div class="flex flex-wrap gap-x-4">
                <Button
                    type="button"
                    variant="link"
                    size="sm"
                    class="px-0"
                    :disabled="!isBreakAvailable"
                    @click="handleAddBreak"
                >
                    {{ t('schedule.addBreak') }}
                </Button>
                <Button type="button" variant="link" size="sm" class="px-0" @click="emit('copyToWorkingDays')">
                    {{ t('schedule.copyToWorkingDays') }}
                </Button>
            </div>
        </div>
        <span v-else class="flex h-9 items-center text-sm text-muted-foreground">{{ t('schedule.dayOff') }}</span>
    </div>
</template>

<script setup lang="ts">
import type { IScheduleDay } from '@/widgets/ScheduleForm/ScheduleForm.type'

import { Minus, X } from '@lucide/vue'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

import { formatWeekday } from '@/shared/formatters/dates'
import { Button } from '@/shared/ui/button'
import { Label } from '@/shared/ui/label'
import { Switch } from '@/shared/ui/switch'
import { canAddBreak, splitByBreak } from '@/widgets/ScheduleForm/ScheduleForm.helpers'
import TimeSelect from '@/widgets/ScheduleForm/TimeSelect.vue'

const day = defineModel<IScheduleDay>('day', { required: true })
const emit = defineEmits<{ copyToWorkingDays: [] }>()

const { t, locale } = useI18n()

const switchId = computed(() => `weekday-${day.value.weekday}`)
const dayLabel = computed(() => formatWeekday(locale.value, day.value.weekday))
const isBreakAvailable = computed(() => canAddBreak(day.value.intervals))

const handleAddBreak = (): void => {
    day.value.intervals = splitByBreak(day.value.intervals)
}

const handleRemove = (index: number): void => {
    day.value.intervals.splice(index, 1)
}
</script>
