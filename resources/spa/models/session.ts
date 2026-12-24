import { z } from 'zod'

export const userSchema = z.object({
    id: z.string(),
    first_name: z.string(),
    last_name: z.string(),
    phone: z.string(),
})

export type TUser = z.infer<typeof userSchema>

export interface ISession {
    user: TUser | null
}

export type TIdentityMode = 'login' | 'register'

export interface IIdentityInput {
    phone: string
    code: string
    first_name: string
    last_name: string
    remember: boolean
}
