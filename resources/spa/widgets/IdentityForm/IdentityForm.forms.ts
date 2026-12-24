import type { TIdentityMode } from '@/models/session'

import { z } from 'zod'

import { isPhoneComplete } from '@/shared/formatters/phone'

interface IIdentityMessages {
    phone: string
    firstName: string
    lastName: string
    tooLong: string
}

const maxNameLength = 80

export const createIdentitySchema = (mode: TIdentityMode, messages: IIdentityMessages) => {
    const minNameLength = mode === 'register' ? 1 : 0
    const createNameSchema = (message: string) =>
        z.string().trim().min(minNameLength, message).max(maxNameLength, messages.tooLong)

    return z.object({
        phone: z.string().trim().refine(isPhoneComplete, messages.phone),
        first_name: createNameSchema(messages.firstName),
        last_name: createNameSchema(messages.lastName),
        remember: z.boolean(),
    })
}
