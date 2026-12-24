import type { TUser } from '@/models/session'
import type { ComputedRef } from 'vue'

import { useQuery } from '@pinia/colada'
import { computed } from 'vue'

import { sessionQuery } from '@/queries/session/sessionQueries'

interface ICurrentUser {
    user: ComputedRef<TUser | null>
    userId: ComputedRef<string>
}

export const useCurrentUser = (): ICurrentUser => {
    const { data: session } = useQuery(sessionQuery)
    const user = computed(() => session.value?.user ?? null)

    return { user, userId: computed(() => user.value?.id ?? '') }
}
