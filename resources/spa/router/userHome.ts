import type { QueryCache } from '@pinia/colada'

import { ownCalendarQuery } from '@/queries/calendar/calendarQueries'
import { routeNames } from '@/router/routes'

export const loadUserHome = async (queryCache: QueryCache, userId: string): Promise<{ name: string }> => {
    const { data } = await queryCache.refresh(queryCache.ensure(ownCalendarQuery(userId)))

    return { name: data?.calendar ? routeNames.schedule : routeNames.bookings }
}
