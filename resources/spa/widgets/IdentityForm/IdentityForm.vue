<template>
    <form v-if="!isCodeStep" class="grid gap-5" novalidate @submit="handleDetailsSubmit">
        <div v-if="mode === 'register'" class="grid items-start gap-5 sm:grid-cols-2">
            <FormField :label="t('identity.firstName')" input-id="first-name" :error="errors.first_name">
                <Input
                    id="first-name"
                    v-model="firstName"
                    v-bind="firstNameAttrs"
                    autocomplete="given-name"
                    :aria-invalid="Boolean(errors.first_name)"
                    aria-describedby="first-name-message"
                />
            </FormField>
            <FormField :label="t('identity.lastName')" input-id="last-name" :error="errors.last_name">
                <Input
                    id="last-name"
                    v-model="lastName"
                    v-bind="lastNameAttrs"
                    autocomplete="family-name"
                    :aria-invalid="Boolean(errors.last_name)"
                    aria-describedby="last-name-message"
                />
            </FormField>
        </div>
        <FormField :label="t('identity.phone')" input-id="phone" :error="errors.phone">
            <Input
                id="phone"
                v-model="phone"
                v-maska="phoneMaskOptions"
                v-bind="phoneAttrs"
                type="tel"
                autocomplete="tel"
                placeholder="+7 (999) 123-45-67"
                :aria-invalid="Boolean(errors.phone)"
                aria-describedby="phone-message"
            />
        </FormField>
        <Field v-if="mode === 'login'" orientation="horizontal">
            <Checkbox id="remember" v-model="remember" />
            <FieldLabel for="remember">{{ t('identity.remember') }}</FieldLabel>
        </Field>
        <slot />
        <ErrorAlert v-if="requestError" :message="requestError" />
        <LoadingButton type="submit" size="lg" :is-loading="isSendingCode">{{ t('identity.getCode') }}</LoadingButton>
    </form>

    <form v-else class="mx-auto grid w-full max-w-md gap-5" novalidate @submit.prevent="handleCodeSubmit">
        <FormField :label="t('identity.code', { phone })" input-id="code" :error="codeError">
            <InputOTP
                id="code"
                v-model="code"
                autofocus
                autocomplete="one-time-code"
                :maxlength="codeLength"
                :pattern="REGEXP_ONLY_DIGITS"
                :aria-invalid="Boolean(codeError)"
                aria-describedby="code-message"
            >
                <InputOTPGroup class="w-full">
                    <InputOTPSlot
                        v-for="position in codeLength"
                        :key="position"
                        class="h-14 flex-1 text-xl"
                        :index="position - 1"
                        :aria-invalid="Boolean(codeError)"
                    />
                </InputOTPGroup>
            </InputOTP>
        </FormField>
        <ErrorAlert v-if="requestError" :message="requestError" />
        <LoadingButton type="submit" size="lg" :is-loading="isSigningIn">{{ submitLabel }}</LoadingButton>
        <Button type="button" variant="ghost" @click="handleBack">{{ t('identity.changeDetails') }}</Button>
    </form>
</template>

<script setup lang="ts">
import type { TIdentityMode, TUser } from '@/models/session'

import { vMaska } from 'maska/vue'
import { useForm } from 'vee-validate'
import { computed, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { REGEXP_ONLY_DIGITS } from 'vue-input-otp'

import { useSendCodeMutation, useSignInMutation } from '@/queries/session/sessionMutations'
import ErrorAlert from '@/shared/feedback/ErrorAlert.vue'
import { phoneMaskOptions } from '@/shared/formatters/phone'
import FormField from '@/shared/forms/FormField.vue'
import LoadingButton from '@/shared/forms/LoadingButton.vue'
import { getErrorMessage, getValidationErrors } from '@/shared/http/apiErrors'
import { Button } from '@/shared/ui/button'
import { Checkbox } from '@/shared/ui/checkbox'
import { Field, FieldLabel } from '@/shared/ui/field'
import { Input } from '@/shared/ui/input'
import { InputOTP, InputOTPGroup, InputOTPSlot } from '@/shared/ui/input-otp'
import { createIdentitySchema } from '@/widgets/IdentityForm/IdentityForm.forms'

const { mode, submitLabel } = defineProps<{
    mode: TIdentityMode
    submitLabel: string
}>()

const emit = defineEmits<{ signedIn: [user: TUser] }>()

const codeLength = 4

const { t } = useI18n()

const { defineField, errors, handleSubmit, setErrors, values } = useForm({
    validationSchema: computed(() =>
        createIdentitySchema(mode, {
            phone: t('identity.errors.phone'),
            firstName: t('identity.errors.firstName'),
            lastName: t('identity.errors.lastName'),
            tooLong: t('identity.errors.tooLong'),
        }),
    ),
    initialValues: { phone: '', first_name: '', last_name: '', remember: true },
})
const [phone, phoneAttrs] = defineField('phone')
const [firstName, firstNameAttrs] = defineField('first_name')
const [lastName, lastNameAttrs] = defineField('last_name')
const [remember] = defineField('remember')

const { mutateAsync: sendCode, asyncStatus: sendCodeStatus } = useSendCodeMutation()
const { mutateAsync: signIn, asyncStatus: signInStatus } = useSignInMutation()

const isCodeStep = ref(false)
const code = ref('')
const codeError = ref('')
const requestError = ref('')

const isSendingCode = computed(() => sendCodeStatus.value === 'loading')
const isSigningIn = computed(() => signInStatus.value === 'loading')

const showError = (error: unknown): void => {
    const { code: serverCodeError, ...detailErrors } = getValidationErrors(error)
    const hasDetailErrors = Object.keys(detailErrors).length > 0

    if (serverCodeError) {
        code.value = ''
        codeError.value = serverCodeError
        return
    }

    if (hasDetailErrors) {
        isCodeStep.value = false
        setErrors(detailErrors)
        return
    }

    requestError.value = getErrorMessage(error)
}

const handleDetailsSubmit = handleSubmit(async () => {
    requestError.value = ''

    try {
        await sendCode(phone.value ?? '')
        code.value = ''
        codeError.value = ''
        isCodeStep.value = true
    } catch (error: unknown) {
        showError(error)
    }
})

const handleCodeSubmit = async (): Promise<void> => {
    if (isSigningIn.value) {
        return
    }

    codeError.value = ''
    requestError.value = ''

    try {
        const user = await signIn({
            mode,
            input: {
                phone: values.phone ?? '',
                first_name: values.first_name ?? '',
                last_name: values.last_name ?? '',
                code: code.value,
                remember: values.remember ?? true,
            },
        })

        emit('signedIn', user)
    } catch (error: unknown) {
        showError(error)
    }
}

const handleBack = (): void => {
    requestError.value = ''
    isCodeStep.value = false
}

watch(code, async (enteredCode) => {
    if (enteredCode.length === codeLength) {
        await handleCodeSubmit()
    }
})
</script>
