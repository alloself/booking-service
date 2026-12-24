import type { ISession } from '@/models/session'

import { defineQueryOptions } from '@pinia/colada'

import { getMyProfile } from '@/queries/session/sessionRequests'
import { getErrorStatus } from '@/shared/http/apiErrors'

export const sessionQueryKeys = {
    root: ['session'],
}

const getSession = async (signal: AbortSignal): Promise<ISession> => {
    try {
        return { user: await getMyProfile(signal) }
    } catch (error: unknown) {
        if (getErrorStatus(error) === 401) {
            return { user: null }
        }

        throw error
    }
}

export const sessionQuery = defineQueryOptions({
    key: sessionQueryKeys.root,
    query: ({ signal }) => getSession(signal),
    staleTime: 60_000,
})
