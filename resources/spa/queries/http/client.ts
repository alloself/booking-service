import type { AxiosError } from 'axios'

import axios from 'axios'

import { i18n } from '@/shared/i18n/i18n'

declare module 'axios' {
    interface InternalAxiosRequestConfig {
        isRetriedWithFreshCsrf?: boolean
    }
}

export const httpClient = axios.create({
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
})

export const primeCsrfCookie = async (): Promise<void> => {
    await httpClient.get('/sanctum/csrf-cookie')
}

httpClient.interceptors.request.use((config) => {
    config.headers.set('Accept-Language', i18n.global.locale.value)

    return config
})

httpClient.interceptors.response.use(undefined, async (error: AxiosError) => {
    const { config, response } = error
    const canRetryWithFreshCsrf = response?.status === 419 && config && !config.isRetriedWithFreshCsrf

    if (!canRetryWithFreshCsrf) {
        throw error
    }

    config.isRetriedWithFreshCsrf = true
    await primeCsrfCookie()

    return httpClient.request(config)
})
