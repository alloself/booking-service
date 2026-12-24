import { isAxiosError } from 'axios'
import { z } from 'zod'

import { i18n } from '@/shared/i18n/i18n'

const messageSchema = z.object({ message: z.string().min(1) })
const validationSchema = z.object({ errors: z.record(z.string(), z.array(z.string())) })

export const getErrorStatus = (error: unknown): number | undefined =>
    isAxiosError(error) ? error.response?.status : undefined

export const isSessionExpired = (error: unknown): boolean => [401, 419].includes(getErrorStatus(error) ?? 0)

export const getErrorBody = (error: unknown): unknown => (isAxiosError(error) ? error.response?.data : undefined)

export const getValidationErrors = (error: unknown): Record<string, string> => {
    const parsed = validationSchema.safeParse(getErrorBody(error))

    if (getErrorStatus(error) !== 422 || !parsed.success) {
        return {}
    }

    return Object.fromEntries(Object.entries(parsed.data.errors).map(([field, messages]) => [field, messages[0] ?? '']))
}

export const getErrorMessage = (error: unknown): string => {
    const { t } = i18n.global
    const status = getErrorStatus(error)
    const parsed = messageSchema.safeParse(getErrorBody(error))
    const hasReadableMessage = status === 409 || status === 422

    if (hasReadableMessage && parsed.success) {
        return parsed.data.message
    }

    if (isSessionExpired(error)) {
        return t('errors.sessionExpired')
    }

    return status === 429 ? t('errors.tooManyRequests') : t('errors.unknown')
}
