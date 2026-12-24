import { createI18n } from 'vue-i18n'

import en from '@/shared/i18n/locales/en.json'
import ru from '@/shared/i18n/locales/ru.json'
import { selectRussianPlural } from '@/shared/i18n/plural'

export type TLocale = 'ru' | 'en'
export type TMessages = typeof ru

const storageKey = 'booking-locale'

const getStoredLocale = (): TLocale => (localStorage.getItem(storageKey) === 'en' ? 'en' : 'ru')

export const i18n = createI18n({
    legacy: false,
    locale: getStoredLocale(),
    fallbackLocale: 'ru',
    messages: { ru, en },
    pluralRules: { ru: selectRussianPlural },
})

const applyToDocument = (locale: TLocale): void => {
    document.documentElement.lang = locale
    document.title = i18n.global.t('app.title')
}

export const setLocale = (locale: TLocale): void => {
    i18n.global.locale.value = locale
    localStorage.setItem(storageKey, locale)
    applyToDocument(locale)
}

applyToDocument(i18n.global.locale.value)
