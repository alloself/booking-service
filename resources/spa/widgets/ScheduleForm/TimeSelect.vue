<template>
    <Select v-model="time">
        <SelectTrigger class="w-24" :aria-label="label">
            <SelectValue />
        </SelectTrigger>
        <SelectContent class="max-h-72">
            <SelectItem v-for="option in timeOptions" :key="option" :value="option">{{ option }}</SelectItem>
        </SelectContent>
    </Select>
</template>

<script setup lang="ts">
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/ui/select'
import { timeOptions } from '@/widgets/ScheduleForm/ScheduleForm.helpers'

defineProps<{ label: string }>()
const time = defineModel<string>({ required: true })
</script>
