import type { TCalendar } from '@/models/calendar'
import type { TUser } from '@/models/session'

import { useQueryCache } from '@pinia/colada'
import { createRouter, createWebHistory } from 'vue-router'

import { ownCalendarQuery } from '@/queries/calendar/calendarQueries'
import { sessionQuery } from '@/queries/session/sessionQueries'
import { routeNames, routes } from '@/router/routes'
import { loadUserHome } from '@/router/userHome'

const loadUser = async (): Promise<TUser | null> => {
    const queryCache = useQueryCache()
    const { data } = await queryCache.refresh(queryCache.ensure(sessionQuery))

    return data?.user ?? null
}

const loadCalendar = async (userId: string): Promise<TCalendar | null> => {
    const queryCache = useQueryCache()
    const { data } = await queryCache.refresh(queryCache.ensure(ownCalendarQuery(userId)))

    return data?.calendar ?? null
}

export const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior: () => ({ top: 0 }),
})

router.beforeEach(async (to) => {
    const { access } = to.meta

    if (!access) {
        return true
    }

    const user = await loadUser()

    if (!user) {
        const isOpenToGuests = access === 'guest' || access === 'withoutCalendar'

        return isOpenToGuests || { name: routeNames.login, query: { redirect: to.fullPath } }
    }

    if (access === 'user') {
        return true
    }

    if (access === 'guest') {
        return loadUserHome(useQueryCache(), user.id)
    }

    const calendar = await loadCalendar(user.id)

    if (access === 'withCalendar') {
        return calendar ? true : { name: routeNames.register }
    }

    return calendar ? { name: routeNames.schedule } : true
})
