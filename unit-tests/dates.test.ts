import { describe, expect, it } from 'vitest'

import {
    formatCalendarDate,
    formatDateTime,
    formatTime,
    formatTimezone,
    formatWeekday,
} from '@/shared/formatters/dates'

describe('форматирование дат', () => {
    it('показывает время в поясе календаря, а не браузера', () => {
        expect(formatTime('ru', '2026-12-28T07:00:00+00:00', 'Europe/Moscow')).toBe('10:00')
        expect(formatTime('ru', '2026-12-28T20:00:00+00:00', 'Asia/Vladivostok')).toBe('06:00')
    })

    it('переходит на следующий день вместе с поясом', () => {
        expect(formatDateTime('ru', '2026-12-28T20:00:00+00:00', 'Asia/Vladivostok')).toContain('29 декабря')
    })

    it('пишет дату на выбранном языке', () => {
        expect(formatCalendarDate('ru', '2026-12-28', { day: 'numeric', month: 'long' })).toBe('28 декабря')
        expect(formatCalendarDate('en', '2026-12-28', { day: 'numeric', month: 'long' })).toBe('28 December')
    })

    it('считает понедельник первым днём недели', () => {
        expect([1, 7].map((weekday) => formatWeekday('ru', weekday))).toEqual(['Понедельник', 'Воскресенье'])
        expect(formatWeekday('en', 1)).toBe('Monday')
    })

    it('добавляет к поясу смещение', () => {
        expect(formatTimezone('en', 'Europe/Moscow')).toBe('Europe/Moscow, GMT+3')
    })
})
