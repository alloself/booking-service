const languageTags: Record<string, string> = { ru: 'ru-RU', en: 'en-GB' }

const createFormat = (locale: string, options: Intl.DateTimeFormatOptions): Intl.DateTimeFormat =>
    new Intl.DateTimeFormat(languageTags[locale], options)

export const formatTime = (locale: string, startsAt: string, timezone: string): string =>
    createFormat(locale, { hour: '2-digit', minute: '2-digit', timeZone: timezone }).format(new Date(startsAt))

export const formatDateTime = (locale: string, startsAt: string, timezone: string): string =>
    createFormat(locale, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        hour: '2-digit',
        minute: '2-digit',
        timeZone: timezone,
    }).format(new Date(startsAt))

export const formatCalendarDate = (locale: string, date: string, options: Intl.DateTimeFormatOptions): string =>
    createFormat(locale, { ...options, timeZone: 'UTC' }).format(new Date(`${date}T00:00:00Z`))

export const formatTimezone = (locale: string, timezone: string): string => {
    const offset = createFormat(locale, { timeZone: timezone, timeZoneName: 'shortOffset' })
        .formatToParts(new Date())
        .find((part) => part.type === 'timeZoneName')

    return offset ? `${timezone}, ${offset.value}` : timezone
}

const monday = Date.UTC(2024, 0, 1)
const dayMilliseconds = 86_400_000

export const formatWeekday = (locale: string, weekday: number): string => {
    const name = createFormat(locale, { weekday: 'long', timeZone: 'UTC' }).format(
        new Date(monday + (weekday - 1) * dayMilliseconds),
    )

    return name.charAt(0).toUpperCase() + name.slice(1)
}
