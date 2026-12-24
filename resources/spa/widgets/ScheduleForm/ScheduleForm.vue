<template>
    <form class="grid gap-6" @submit.prevent="save(false)">
        <Card>
            <CardHeader>
                <CardTitle>{{ t('schedule.format') }}</CardTitle>
            </CardHeader>
            <CardContent class="grid gap-5">
                <RadioGroup v-model="format" class="grid gap-3 sm:grid-cols-2" :aria-label="t('schedule.format')">
                    <FieldLabel v-for="option in formatOptions" :key="option.value" :for="`format-${option.value}`">
                        <Field orientation="horizontal">
                            <FieldContent>
                                <FieldTitle>{{ option.label }}</FieldTitle>
                                <FieldDescription>{{ option.hint }}</FieldDescription>
                            </FieldContent>
                            <RadioGroupItem :id="`format-${option.value}`" :value="option.value" />
                        </Field>
                    </FieldLabel>
                </RadioGroup>
                <FormField
                    v-if="isGroup"
                    :label="t('schedule.capacity')"
                    input-id="capacity"
                    :error="serverErrors.capacity"
                >
                    <NumberField id="capacity" v-model="capacity" class="w-36" :min="2" :max="100">
                        <NumberFieldContent>
                            <NumberFieldDecrement />
                            <NumberFieldInput />
                            <NumberFieldIncrement />
                        </NumberFieldContent>
                    </NumberField>
                </FormField>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle>{{ t('schedule.workingTime') }}</CardTitle>
                <CardDescription>{{ t('schedule.workingTimeHint', { timezone: timezoneLabel }) }}</CardDescription>
            </CardHeader>
            <CardContent>
                <ScheduleDayRow
                    v-for="(day, index) in days"
                    :key="day.weekday"
                    v-model:day="days[index]!"
                    @copy-to-working-days="handleCopy(day)"
                />
                <ErrorAlert v-if="serverErrors.intervals" class="mt-3" :message="serverErrors.intervals" />
            </CardContent>
        </Card>

        <ErrorAlert v-if="requestError" :message="requestError" />
        <LoadingButton type="submit" size="lg" :is-loading="isSaving">{{ submitLabel }}</LoadingButton>

        <ConfirmDialog
            v-model:open="isConflictOpen"
            :title="t('schedule.conflictTitle')"
            :description="t('schedule.conflictText', { count: conflictingBookings })"
            :confirm-label="t('schedule.conflictConfirm')"
            :cancel-label="t('schedule.conflictCancel')"
            @confirm="save(true)"
        />
    </form>
</template>

<script setup lang="ts">
import type { TBookingFormat, TCalendar } from '@/models/calendar'
import type { IScheduleDay } from '@/widgets/ScheduleForm/ScheduleForm.type'

import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import { toast } from 'vue-sonner'

import { scheduleConflictSchema } from '@/models/calendar'
import { useChangeScheduleMutation } from '@/queries/calendar/calendarMutations'
import ConfirmDialog from '@/shared/feedback/ConfirmDialog.vue'
import ErrorAlert from '@/shared/feedback/ErrorAlert.vue'
import { formatTimezone } from '@/shared/formatters/dates'
import FormField from '@/shared/forms/FormField.vue'
import LoadingButton from '@/shared/forms/LoadingButton.vue'
import { getErrorBody, getErrorMessage, getValidationErrors } from '@/shared/http/apiErrors'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/shared/ui/card'
import { Field, FieldContent, FieldDescription, FieldLabel, FieldTitle } from '@/shared/ui/field'
import {
    NumberField,
    NumberFieldContent,
    NumberFieldDecrement,
    NumberFieldIncrement,
    NumberFieldInput,
} from '@/shared/ui/number-field'
import { RadioGroup, RadioGroupItem } from '@/shared/ui/radio-group'
import ScheduleDayRow from '@/widgets/ScheduleForm/ScheduleDayRow.vue'
import { toScheduleDays, toScheduleIntervals } from '@/widgets/ScheduleForm/ScheduleForm.helpers'

const { calendar } = defineProps<{ calendar: TCalendar }>()

const defaultGroupCapacity = 10

const { t, locale } = useI18n()
const { mutateAsync: changeSchedule, asyncStatus } = useChangeScheduleMutation()

const format = ref<TBookingFormat>(calendar.format)
const capacity = ref(calendar.format === 'group' ? calendar.capacity : defaultGroupCapacity)
const days = ref<IScheduleDay[]>(toScheduleDays(calendar.intervals))
const serverErrors = ref<Record<string, string>>({})
const requestError = ref('')
const conflictingBookings = ref(0)
const isConflictOpen = ref(false)

const isGroup = computed(() => format.value === 'group')
const isSaving = computed(() => asyncStatus.value === 'loading')
const timezoneLabel = computed(() => formatTimezone(locale.value, calendar.timezone))
const submitLabel = computed(() => (calendar.token ? t('schedule.save') : t('schedule.saveAndPublish')))
const formatOptions = computed(() => [
    { value: 'individual', label: t('schedule.individual'), hint: t('schedule.individualHint') },
    { value: 'group', label: t('schedule.group'), hint: t('schedule.groupHint') },
])

const showError = (error: unknown): void => {
    const conflict = scheduleConflictSchema.safeParse(getErrorBody(error))

    if (conflict.success) {
        conflictingBookings.value = conflict.data.conflicting_bookings
        isConflictOpen.value = true
        return
    }

    serverErrors.value = getValidationErrors(error)

    if (!serverErrors.value.capacity && !serverErrors.value.intervals) {
        requestError.value = getErrorMessage(error)
    }
}

const save = async (shouldKeepConflicts: boolean): Promise<void> => {
    serverErrors.value = {}
    requestError.value = ''

    try {
        await changeSchedule({
            format: format.value,
            capacity: isGroup.value ? capacity.value : null,
            intervals: toScheduleIntervals(days.value),
            keep_conflicting_bookings: shouldKeepConflicts,
        })
        toast.success(t('schedule.saved'))
    } catch (error: unknown) {
        showError(error)
    }
}

const handleCopy = (source: IScheduleDay): void => {
    days.value
        .filter((day) => day.isWorking && day.weekday !== source.weekday)
        .forEach((day) => {
            day.intervals = source.intervals.map((interval) => ({ ...interval }))
        })
}
</script>
