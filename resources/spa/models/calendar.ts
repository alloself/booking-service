import { z } from 'zod'

export const bookingFormatSchema = z.enum(['individual', 'group'])

export const scheduleIntervalSchema = z.object({
    weekday: z.number().int(),
    starts_at: z.string(),
    ends_at: z.string(),
})

export const calendarSchema = z.object({
    token: z.string().nullable(),
    title: z.string(),
    timezone: z.string(),
    format: bookingFormatSchema,
    capacity: z.number().int(),
    intervals: z.array(scheduleIntervalSchema),
})

export const ownCalendarSchema = z.object({
    calendar: calendarSchema.nullable(),
})

export const publicCalendarSchema = z.object({
    token: z.string(),
    title: z.string(),
    owner_name: z.string(),
    timezone: z.string(),
    format: bookingFormatSchema,
    capacity: z.number().int(),
    days: z.array(
        z.object({
            date: z.string(),
            slots: z.array(z.object({ starts_at: z.string(), free_seats: z.number().int() })),
        }),
    ),
})

export const scheduleConflictSchema = z.object({
    conflicting_bookings: z.number().int(),
})

export type TBookingFormat = z.infer<typeof bookingFormatSchema>
export type TScheduleInterval = z.infer<typeof scheduleIntervalSchema>
export type TCalendar = z.infer<typeof calendarSchema>
export type TOwnCalendar = z.infer<typeof ownCalendarSchema>
export type TPublicCalendar = z.infer<typeof publicCalendarSchema>

export interface IOpenCalendarInput {
    business_name: string
    timezone: string
}

export interface IScheduleInput {
    format: TBookingFormat
    capacity: number | null
    intervals: TScheduleInterval[]
    keep_conflicting_bookings: boolean
}
