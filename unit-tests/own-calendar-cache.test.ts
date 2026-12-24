import type { TOwnCalendar } from '@/models/calendar'

import { PiniaColada, useQuery, useQueryCache } from '@pinia/colada'
import { flushPromises, mount } from '@vue/test-utils'
import { createPinia } from 'pinia'
import { describe, expect, it, vi } from 'vitest'
import { defineComponent } from 'vue'

import { useOpenCalendarMutation } from '@/queries/calendar/calendarMutations'
import { ownCalendarQuery } from '@/queries/calendar/calendarQueries'
import { httpClient } from '@/queries/http/client'
import { sessionQueryKeys } from '@/queries/session/sessionQueries'

const user = { id: 'owner', first_name: 'Иван', last_name: 'Петров', phone: '+79991234567' }
const created: TOwnCalendar = {
    calendar: {
        token: null,
        title: 'Барбершоп',
        timezone: 'Europe/Moscow',
        format: 'individual',
        capacity: 1,
        intervals: [],
    },
}

const OwnerPage = defineComponent({
    setup: () => {
        useQueryCache().setQueryData(sessionQueryKeys.root, { user })
        const { data } = useQuery(() => ownCalendarQuery(user.id))
        const { mutateAsync } = useOpenCalendarMutation()

        return { data, openCalendar: () => mutateAsync({ business_name: 'Барбершоп', timezone: 'Europe/Moscow' }) }
    },
    template: '<p>{{ data?.calendar?.title }}</p>',
})

describe('свой календарь', () => {
    it('не теряется, если чтение началось раньше создания, а ответило позже', async () => {
        const lateAnswers: (() => void)[] = []
        vi.spyOn(httpClient, 'get').mockImplementation(
            () =>
                new Promise<{ data: TOwnCalendar }>((resolve) => {
                    lateAnswers.push(() => resolve({ data: { calendar: null } }))
                }),
        )
        vi.spyOn(httpClient, 'post').mockResolvedValue({ data: created })
        const wrapper = mount(OwnerPage, { global: { plugins: [createPinia(), PiniaColada] } })

        await wrapper.vm.openCalendar()
        expect(lateAnswers).toHaveLength(1)
        lateAnswers.forEach((answer) => answer())
        await flushPromises()

        expect(wrapper.text()).toBe('Барбершоп')
    })
})
