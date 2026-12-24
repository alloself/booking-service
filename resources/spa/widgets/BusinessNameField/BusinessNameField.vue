<template>
    <FormField :label="t('register.businessName')" input-id="business-name" :hint="t('register.businessNameHint')">
        <Input id="business-name" v-model="businessName" autocomplete="organization" maxlength="120" />
    </FormField>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n'

import FormField from '@/shared/forms/FormField.vue'
import { Input } from '@/shared/ui/input'

const { t } = useI18n()
const businessName = defineModel<string>({ required: true })
</script>
