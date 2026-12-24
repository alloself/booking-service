import type { TPublicCalendar } from '@/models/calendar'
import type { VueWrapper } from '@vue/test-utils'

import { mount } from '@vue/test-utils'
import { describe, expect, it } from 'vitest'

import { i18n } from '@/shared/i18n/i18n'
import SlotPicker from '@/widgets/SlotPicker/SlotPicker.vue'

const createCalendar = (overrides: Partial<TPublicCalendar> = {}): TPublicCalendar => ({
    token: 'demo',
    title: 'Йога',
    owner_name: 'Мария Соколова',
    timezone: 'Europe/Moscow',
    format: 'group',
    capacity: 3,
    days: [
        { date: '2026-12-28', slots: [{ starts_at: '2026-12-28T07:00:00+00:00', free_seats: 0 }] },
        {
            date: '2026-12-29',
            slots: [
                { starts_at: '2026-12-29T07:00:00+00:00', free_seats: 2 },
                { starts_at: '2026-12-29T08:00:00+00:00', free_seats: 0 },
            ],
        },
    ],
    ...overrides,
})

const mountPicker = (calendar: TPublicCalendar): VueWrapper =>
    mount(SlotPicker, { props: { calendar, selectedStart: '' }, global: { plugins: [i18n] } })

const findButton = (wrapper: VueWrapper, text: string) =>
    wrapper.findAll('button').find((button) => button.text().includes(text))

describe('выбор времени', () => {
    it('открывает первый день, в котором есть места', () => {
        const wrapper = mountPicker(createCalendar())

        expect(findButton(wrapper, '29 дек')?.attributes('aria-pressed')).toBe('true')
        expect(findButton(wrapper, '28 дек')?.attributes('disabled')).toBeDefined()
    })

    it('показывает остаток мест и не даёт выбрать занятое время', () => {
        const wrapper = mountPicker(createCalendar())

        expect(findButton(wrapper, '10:00')?.text()).toContain('2 места')
        expect(findButton(wrapper, '11:00')?.text()).toContain('мест нет')
        expect(findButton(wrapper, '11:00')?.attributes('disabled')).toBeDefined()
    })

    it('в индивидуальном формате пишет «свободно» вместо числа мест', () => {
        const wrapper = mountPicker(createCalendar({ format: 'individual', capacity: 1 }))

        expect(findButton(wrapper, '10:00')?.text()).toContain('свободно')
    })

    it('сообщает о выбранном времени', async () => {
        const wrapper = mountPicker(createCalendar())

        await findButton(wrapper, '10:00')?.trigger('click')

        expect(wrapper.emitted('update:selectedStart')).toEqual([['2026-12-29T07:00:00+00:00']])
    })
})
