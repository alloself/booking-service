import type { IOpenCalendarInput, IScheduleInput, TOwnCalendar } from '@/models/calendar'
import type { ISession } from '@/models/session'
import type { QueryCache } from '@pinia/colada'

import { defineMutation, useMutation, useQueryCache } from '@pinia/colada'

import { ownCalendarSchema } from '@/models/calendar'
import { calendarQueryKeys } from '@/queries/calendar/calendarQueries'
import { httpClient } from '@/queries/http/client'
import { replaceQueryData } from '@/queries/replaceQueryData'
import { sessionQueryKeys } from '@/queries/session/sessionQueries'

const postCalendar = async (input: IOpenCalendarInput): Promise<TOwnCalendar> => {
    const response = await httpClient.post<unknown>('/api/v1/calendar', input)

    return ownCalendarSchema.parse(response.data)
}

const putSchedule = async (input: IScheduleInput): Promise<TOwnCalendar> => {
    const response = await httpClient.put<unknown>('/api/v1/calendar/schedule', input)

    return ownCalendarSchema.parse(response.data)
}

const storeOwnCalendar = (queryCache: QueryCache, ownCalendar: TOwnCalendar): void => {
    const session = queryCache.getQueryData<ISession>(sessionQueryKeys.root)

    if (session?.user) {
        replaceQueryData(queryCache, calendarQueryKeys.own(session.user.id), ownCalendar)
    }
}

export const useOpenCalendarMutation = defineMutation(() => {
    const queryCache = useQueryCache()

    return useMutation({
        mutation: postCalendar,
        onSuccess: (ownCalendar): void => storeOwnCalendar(queryCache, ownCalendar),
    })
})

export const useChangeScheduleMutation = defineMutation(() => {
    const queryCache = useQueryCache()

    return useMutation({
        mutation: putSchedule,
        onSuccess: async (ownCalendar): Promise<void> => {
            storeOwnCalendar(queryCache, ownCalendar)
            await queryCache.invalidateQueries({ key: calendarQueryKeys.public })
        },
    })
})
