import { mount } from '@vue/test-utils'
import { vMaska } from 'maska/vue'
import { describe, expect, it } from 'vitest'

import { formatPhone, isPhoneComplete, phoneMaskOptions } from '@/shared/formatters/phone'
import { Input } from '@/shared/ui/input'

describe('телефон', () => {
    it.each([
        ['+79991234567', '+7 (999) 123-45-67'],
        ['89991234567', '+7 (999) 123-45-67'],
        ['8 (999) 123-45-67', '+7 (999) 123-45-67'],
        ['79991234567', '+7 (999) 123-45-67'],
        ['9991234567', '+7 (999) 123-45-67'],
        ['8001234567', '+7 (800) 123-45-67'],
        ['+7999123456789', '+7 (999) 123-45-67'],
        ['+375291234567', '+375291234567'],
    ])('приводит %s к виду %s', (value, expected) => {
        expect(formatPhone(value)).toBe(expected)
    })

    it.each([
        ['+7 (999) 123-45-67', true],
        ['+7 (999) 123-45-6', false],
        ['+375291234567', true],
        ['+37529', false],
        ['', false],
    ])('проверяет, введён ли номер целиком: %s', (value, expected) => {
        expect(isPhoneComplete(value)).toBe(expected)
    })

    it('форматирует номер прямо в поле ввода', async () => {
        const wrapper = mount(
            {
                components: { Input },
                directives: { maska: vMaska },
                data: () => ({ phone: '', phoneMaskOptions }),
                template: '<Input v-model="phone" v-maska="phoneMaskOptions" />',
            },
            { attachTo: document.body },
        )

        await wrapper.find('input').setValue('89991234567')

        expect(wrapper.find('input').element.value).toBe('+7 (999) 123-45-67')
        expect(wrapper.vm.phone).toBe('+7 (999) 123-45-67')
    })
})
