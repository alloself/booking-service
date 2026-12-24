<template>
    <Field :data-invalid="Boolean(error)">
        <FieldLabel :for="inputId">{{ label }}</FieldLabel>
        <slot />
        <FieldError v-if="error" :id="`${inputId}-message`">{{ error }}</FieldError>
        <FieldDescription v-else-if="hint" :id="`${inputId}-message`">{{ hint }}</FieldDescription>
    </Field>
</template>

<script setup lang="ts">
import { Field, FieldDescription, FieldError, FieldLabel } from '@/shared/ui/field'

defineProps<{
    label: string
    inputId: string
    error?: string
    hint?: string
}>()
</script>
