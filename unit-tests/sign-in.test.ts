import type { IIdentityInput } from '@/models/session'
import type { InternalAxiosRequestConfig } from 'axios'

import { PiniaColada } from '@pinia/colada'
import { mount } from '@vue/test-utils'
import { AxiosError } from 'axios'
import { createPinia } from 'pinia'
import { afterEach, describe, expect, it } from 'vitest'
import { defineComponent } from 'vue'

import { httpClient } from '@/queries/http/client'
import { useSignInMutation } from '@/queries/session/sessionMutations'

const originalAdapter = httpClient.defaults.adapter
const input: IIdentityInput = {
    phone: '+7 (999) 123-45-67',
    code: '0000',
    first_name: '',
    last_name: '',
    remember: true,
}

const createProfile = (phone: string) => ({ id: phone, first_name: 'Анна', last_name: 'Смирнова', phone })

const answer = (respond: (path: string) => { status: number; data?: unknown }): string[] => {
    const requests: string[] = []

    httpClient.defaults.adapter = (config: InternalAxiosRequestConfig) => {
        const path = config.url ?? ''
        requests.push(path)
        const { status, data } = respond(path)
        const response = { status, data, statusText: '', headers: {}, config }

        return status < 400
            ? Promise.resolve(response)
            : Promise.reject(new AxiosError('', undefined, config, undefined, response))
    }

    return requests
}

const mountSignIn = () =>
    mount(defineComponent({ setup: () => ({ signIn: useSignInMutation().mutateAsync }), template: '<p />' }), {
        global: { plugins: [createPinia(), PiniaColada] },
    })

afterEach(() => {
    httpClient.defaults.adapter = originalAdapter
})

describe('вход', () => {
    it('повторяет запрос с новым CSRF-токеном один раз', async () => {
        const requests = answer((path) => ({ status: path === '/logout' ? 419 : 204 }))

        await expect(httpClient.post('/logout')).rejects.toMatchObject({ response: { status: 419 } })

        expect(requests).toEqual(['/logout', '/sanctum/csrf-cookie', '/logout'])
    })

    it('выходит из чужого аккаунта и входит в тот, чей телефон ввели', async () => {
        const profiles = [createProfile('+79990000000'), createProfile('+79991234567')]
        const requests = answer((path) =>
            path === '/api/v1/me' ? { status: 200, data: profiles.shift() } : { status: 204 },
        )

        const user = await mountSignIn().vm.signIn({ mode: 'login', input })

        expect(user.phone).toBe('+79991234567')
        expect(requests.filter((path) => path !== '/sanctum/csrf-cookie')).toEqual([
            '/login',
            '/api/v1/me',
            '/logout',
            '/login',
            '/api/v1/me',
        ])
    })
})
