import { describe, expect, it } from 'vitest'

import {
    canAddBreak,
    splitByBreak,
    timeOptions,
    toScheduleDays,
    toScheduleIntervals,
} from '@/widgets/ScheduleForm/ScheduleForm.helpers'

describe('дни расписания', () => {
    it('при первой настройке предлагает Пн–Пт с 10:00 до 18:00', () => {
        const intervals = toScheduleIntervals(toScheduleDays([]))

        expect(intervals).toHaveLength(5)
        expect(intervals[0]).toEqual({ weekday: 1, starts_at: '10:00', ends_at: '18:00' })
        expect(intervals.at(-1)?.weekday).toBe(5)
    })

    it('не меняет сохранённое расписание при открытии и сохранении', () => {
        const saved = [
            { weekday: 2, starts_at: '09:00', ends_at: '12:00' },
            { weekday: 2, starts_at: '13:00', ends_at: '17:30' },
            { weekday: 6, starts_at: '11:00', ends_at: '15:00' },
        ]

        expect(toScheduleIntervals(toScheduleDays(saved))).toEqual(saved)
    })

    it('предлагает время с шагом 30 минут', () => {
        expect(timeOptions).toHaveLength(48)
        expect(timeOptions.slice(0, 3)).toEqual(['00:00', '00:30', '01:00'])
        expect(timeOptions.at(-1)).toBe('23:30')
    })
})

describe('перерыв', () => {
    it('делит последний интервал и оставляет часовой перерыв', () => {
        expect(splitByBreak([{ starts_at: '10:00', ends_at: '18:00' }])).toEqual([
            { starts_at: '10:00', ends_at: '13:00' },
            { starts_at: '14:00', ends_at: '18:00' },
        ])
    })

    it('не делит интервал, в котором после перерыва не хватит часа', () => {
        const short = [{ starts_at: '10:00', ends_at: '12:30' }]

        expect(canAddBreak(short)).toBe(false)
        expect(splitByBreak(short)).toEqual(short)
    })

    it('в самом коротком подходящем интервале оставляет по часу с каждой стороны', () => {
        expect(splitByBreak([{ starts_at: '10:00', ends_at: '13:00' }])).toEqual([
            { starts_at: '10:00', ends_at: '11:00' },
            { starts_at: '12:00', ends_at: '13:00' },
        ])
    })
})
