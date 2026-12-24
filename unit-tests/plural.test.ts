import { afterEach, describe, expect, it } from 'vitest'

import { i18n, setLocale } from '@/shared/i18n/i18n'

describe('количество мест', () => {
    afterEach(() => setLocale('ru'))

    it.each([
        [0, 'мест нет'],
        [1, '1 место'],
        [3, '3 места'],
        [5, '5 мест'],
        [11, '11 мест'],
        [21, '21 место'],
        [22, '22 места'],
        [100, '100 мест'],
    ])('склоняет по-русски: %i', (count, expected) => {
        expect(i18n.global.t('booking.places', count)).toBe(expected)
    })

    it('переключается на английский и запоминает выбор', () => {
        setLocale('en')

        expect(i18n.global.t('booking.places', 1)).toBe('1 place')
        expect(document.documentElement.lang).toBe('en')
        expect(localStorage.getItem('booking-locale')).toBe('en')
    })
})
