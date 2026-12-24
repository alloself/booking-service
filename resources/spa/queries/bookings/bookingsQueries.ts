import type { TBooking } from '@/models/booking'

import { defineQueryOptions } from '@pinia/colada'
import { z } from 'zod'

import { bookingSchema } from '@/models/booking'
import { httpClient } from '@/queries/http/client'

export const bookingsQueryKeys = {
    root: ['bookings'],
    ofUser: (userId: string) => ['bookings', userId],
}

const getMyBookings = async (signal: AbortSignal): Promise<TBooking[]> => {
    const response = await httpClient.get<unknown>('/api/v1/bookings', { signal })

    return z.array(bookingSchema).parse(response.data)
}

export const myBookingsQuery = defineQueryOptions((userId: string) => ({
    key: bookingsQueryKeys.ofUser(userId),
    query: ({ signal }) => getMyBookings(signal),
    enabled: userId !== '',
}))
