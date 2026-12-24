import type { TOwnCalendar, TPublicCalendar } from '@/models/calendar'

import { defineQueryOptions } from '@pinia/colada'

import { ownCalendarSchema, publicCalendarSchema } from '@/models/calendar'
import { httpClient } from '@/queries/http/client'

export const calendarQueryKeys = {
    own: (userId: string) => ['own-calendar', userId],
    public: ['public-calendar'],
    publicDetail: (token: string) => ['public-calendar', token],
}

const getOwnCalendar = async (signal: AbortSignal): Promise<TOwnCalendar> => {
    const response = await httpClient.get<unknown>('/api/v1/calendar', { signal })

    return ownCalendarSchema.parse(response.data)
}

const getPublicCalendar = async (token: string, signal: AbortSignal): Promise<TPublicCalendar> => {
    const response = await httpClient.get<unknown>(`/api/v1/calendars/${encodeURIComponent(token)}`, { signal })

    return publicCalendarSchema.parse(response.data)
}

export const ownCalendarQuery = defineQueryOptions((userId: string) => ({
    key: calendarQueryKeys.own(userId),
    query: ({ signal }) => getOwnCalendar(signal),
    enabled: userId !== '',
    staleTime: 60_000,
}))

export const publicCalendarQuery = defineQueryOptions((token: string) => ({
    key: calendarQueryKeys.publicDetail(token),
    query: ({ signal }) => getPublicCalendar(token, signal),
}))
