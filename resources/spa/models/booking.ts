import { z } from 'zod'

export const bookingSchema = z.object({
    id: z.string(),
    starts_at: z.string(),
    is_canceled: z.boolean(),
    is_cancelable: z.boolean(),
    calendar: z.object({
        token: z.string(),
        title: z.string(),
        timezone: z.string(),
    }),
})

export type TBooking = z.infer<typeof bookingSchema>
