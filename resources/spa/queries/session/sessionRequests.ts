import type { IIdentityInput, TIdentityMode, TUser } from '@/models/session'

import { userSchema } from '@/models/session'
import { httpClient, primeCsrfCookie } from '@/queries/http/client'
import { getErrorStatus } from '@/shared/http/apiErrors'

const signInPaths: Record<TIdentityMode, string> = {
    login: '/login',
    register: '/register',
}

export const getMyProfile = async (signal?: AbortSignal): Promise<TUser> => {
    const response = await httpClient.get<unknown>('/api/v1/me', { signal })

    return userSchema.parse(response.data)
}

export const postVerificationCode = async (phone: string): Promise<void> => {
    await httpClient.post('/api/v1/verification-codes', { phone })
}

export const postSignIn = async (mode: TIdentityMode, input: IIdentityInput): Promise<void> => {
    await primeCsrfCookie()
    await httpClient.post(signInPaths[mode], input)
}

export const postLogout = async (): Promise<void> => {
    try {
        await httpClient.post('/logout')
    } catch (error: unknown) {
        if (getErrorStatus(error) !== 401) {
            throw error
        }
    }
}
