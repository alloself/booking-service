import type { IIdentityInput, TIdentityMode, TUser } from '@/models/session'

import { defineMutation, useMutation, useQueryCache } from '@pinia/colada'

import { replaceQueryData } from '@/queries/replaceQueryData'
import { sessionQueryKeys } from '@/queries/session/sessionQueries'
import { getMyProfile, postLogout, postSignIn, postVerificationCode } from '@/queries/session/sessionRequests'
import { isSamePhone } from '@/shared/formatters/phone'

interface ISignInVariables {
    mode: TIdentityMode
    input: IIdentityInput
}

const signIn = async ({ mode, input }: ISignInVariables): Promise<TUser> => {
    await postSignIn(mode, input)
    const user = await getMyProfile()

    if (isSamePhone(user.phone, input.phone)) {
        return user
    }

    await postLogout()
    await postSignIn(mode, input)

    return getMyProfile()
}

export const useSendCodeMutation = defineMutation(() => useMutation({ mutation: postVerificationCode }))

export const useSignInMutation = defineMutation(() => {
    const queryCache = useQueryCache()

    return useMutation({
        mutation: signIn,
        onSuccess: (user): void => replaceQueryData(queryCache, sessionQueryKeys.root, { user }),
    })
})

export const useLogoutMutation = defineMutation(() => {
    const queryCache = useQueryCache()

    return useMutation({
        mutation: postLogout,
        onSuccess: (): void => replaceQueryData(queryCache, sessionQueryKeys.root, { user: null }),
    })
})
