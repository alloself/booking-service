import type { TScheduleInterval } from '@/models/calendar'
import type { IDayInterval, IScheduleDay } from '@/widgets/ScheduleForm/ScheduleForm.type'

const weekdays = [1, 2, 3, 4, 5, 6, 7]
const lastDefaultWorkday = 5
const breakMinutes = 60
const minMinutesForBreak = 180
const halfHoursInDay = 48

const toMinutes = (time: string): number => {
    const [hours, minutes] = time.split(':').map(Number)

    return (hours ?? 0) * 60 + (minutes ?? 0)
}

const toTime = (minutes: number): string => {
    const hours = Math.floor(minutes / 60)

    return `${String(hours).padStart(2, '0')}:${String(minutes % 60).padStart(2, '0')}`
}

const createDefaultInterval = (): IDayInterval => ({ starts_at: '10:00', ends_at: '18:00' })

export const timeOptions = Array.from({ length: halfHoursInDay }, (_, index) => toTime(index * 30))

export const toScheduleDays = (intervals: TScheduleInterval[]): IScheduleDay[] => {
    const isFirstSetup = intervals.length === 0

    return weekdays.map((weekday) => {
        const dayIntervals = intervals
            .filter((interval) => interval.weekday === weekday)
            .map(({ starts_at, ends_at }) => ({ starts_at, ends_at }))
        const isWorking = isFirstSetup ? weekday <= lastDefaultWorkday : dayIntervals.length > 0

        return {
            weekday,
            isWorking,
            intervals: dayIntervals.length > 0 ? dayIntervals : [createDefaultInterval()],
        }
    })
}

export const toScheduleIntervals = (days: IScheduleDay[]): TScheduleInterval[] =>
    days
        .filter((day) => day.isWorking)
        .flatMap((day) => day.intervals.map((interval) => ({ weekday: day.weekday, ...interval })))

export const canAddBreak = (intervals: IDayInterval[]): boolean => {
    const lastInterval = intervals.at(-1)

    return lastInterval
        ? toMinutes(lastInterval.ends_at) - toMinutes(lastInterval.starts_at) >= minMinutesForBreak
        : false
}

export const splitByBreak = (intervals: IDayInterval[]): IDayInterval[] => {
    const lastInterval = intervals.at(-1)

    if (!lastInterval || !canAddBreak(intervals)) {
        return intervals
    }

    const start = toMinutes(lastInterval.starts_at)
    const end = toMinutes(lastInterval.ends_at)
    const hoursBeforeBreak = Math.floor((end - start - breakMinutes) / 2 / 60)
    const breakStart = start + hoursBeforeBreak * 60

    return [
        ...intervals.slice(0, -1),
        { starts_at: lastInterval.starts_at, ends_at: toTime(breakStart) },
        { starts_at: toTime(breakStart + breakMinutes), ends_at: lastInterval.ends_at },
    ]
}
