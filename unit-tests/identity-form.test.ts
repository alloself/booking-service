import { describe, expect, it } from 'vitest'

import { createIdentitySchema } from '@/widgets/IdentityForm/IdentityForm.forms'

const messages = { phone: 'phone', firstName: 'first', lastName: 'last', tooLong: 'long' }
const client = { phone: '+7 (999) 123-45-67', first_name: ' Анна ', last_name: 'Смирнова', remember: true }

describe('форма телефона', () => {
    it('для входа нужен только телефон', () => {
        const schema = createIdentitySchema('login', messages)

        expect(schema.safeParse({ ...client, first_name: '', last_name: '' }).success).toBe(true)
    })

    it('для регистрации нужны имя и фамилия', () => {
        const result = createIdentitySchema('register', messages).safeParse({ ...client, first_name: '  ' })

        expect(result.error?.issues.map((issue) => issue.message)).toEqual(['first'])
    })

    it('убирает пробелы вокруг имени и проверяет длину номера', () => {
        const schema = createIdentitySchema('register', messages)

        expect(schema.parse(client).first_name).toBe('Анна')
        expect(schema.safeParse({ ...client, phone: '12345' }).error?.issues[0]?.message).toBe('phone')
    })
})
