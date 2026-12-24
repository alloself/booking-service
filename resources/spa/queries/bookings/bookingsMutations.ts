import type { TBooking } from '@/models/booking'

import { defineMutation, useMutation, useQueryCache } from '@pinia/colada'

import { bookingSchema } from '@/models/booking'
import { bookingsQueryKeys } from '@/queries/bookings/bookingsQueries'
import { calendarQueryKeys } from '@/queries/calendar/calendarQueries'
import { httpClient } from '@/queries/http/client'

interface ICreateBookingVariables {
    token: string
    startsAt: string
}

const postBooking = async ({ token, startsAt }: ICreateBookingVariables): Promise<TBooking> => {
    const response = await httpClient.post<unknown>(`/api/v1/calendars/${encodeURIComponent(token)}/bookings`, {
        starts_at: startsAt,
    })

    return bookingSchema.parse(response.data)
}

const postBookingCancellation = async (bookingId: string): Promise<TBooking> => {
    const response = await httpClient.post<unknown>(`/api/v1/bookings/${bookingId}/cancel`)

    return bookingSchema.parse(response.data)
}

const useRefreshBookings = (): (() => Promise<void>) => {
    const queryCache = useQueryCache()

    return async (): Promise<void> => {
        await Promise.all([
            queryCache.invalidateQueries({ key: bookingsQueryKeys.root }),
            queryCache.invalidateQueries({ key: calendarQueryKeys.public }),
        ])
    }
}

export const useCreateBookingMutation = defineMutation(() =>
    useMutation({ mutation: postBooking, onSettled: useRefreshBookings() }),
)

export const useCancelBookingMutation = defineMutation(() =>
    useMutation({ mutation: postBookingCancellation, onSettled: useRefreshBookings() }),
)
