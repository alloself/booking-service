import type { AxiosResponse } from 'axios'

import { AxiosError, AxiosHeaders } from 'axios'
import { describe, expect, it } from 'vitest'

import { getErrorMessage, getErrorStatus, getValidationErrors } from '@/shared/http/apiErrors'

const createApiError = (status: number, data: unknown): AxiosError => {
    const config = { headers: new AxiosHeaders() }
    const response: AxiosResponse = { status, data, statusText: '', headers: {}, config }

    return new AxiosError('Request failed', undefined, config, undefined, response)
}

describe('ошибки API', () => {
    it('показывает сообщение сервера для конфликта', () => {
        const error = createApiError(409, { code: 'slot_full', message: 'Мест нет' })

        expect(getErrorStatus(error)).toBe(409)
        expect(getErrorMessage(error)).toBe('Мест нет')
    })

    it('не показывает техническое сообщение при сбое сервера', () => {
        const error = createApiError(500, { message: 'SQLSTATE[08006]' })

        expect(getErrorMessage(error)).toBe('Не получилось выполнить запрос. Попробуйте ещё раз.')
    })

    it('объясняет лимит запросов и обрыв сети', () => {
        expect(getErrorMessage(createApiError(429, {}))).toBe('Слишком много запросов. Подождите минуту.')
        expect(getErrorMessage(new Error('Network Error'))).toBe('Не получилось выполнить запрос. Попробуйте ещё раз.')
    })

    it.each([401, 419])('просит подтвердить телефон, если сессии больше нет: %i', (status) => {
        expect(getErrorMessage(createApiError(status, {}))).toBe('Сессия закончилась. Подтвердите телефон ещё раз.')
    })

    it('отдаёт первую ошибку каждого поля только для 422', () => {
        const body = { message: 'Ошибка', errors: { phone: ['Неверный номер', 'Ещё одна'] } }

        expect(getValidationErrors(createApiError(422, body))).toEqual({ phone: 'Неверный номер' })
        expect(getValidationErrors(createApiError(409, body))).toEqual({})
    })
})
