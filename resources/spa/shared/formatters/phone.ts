import type { MaskInputOptions } from 'maska'

import { Mask } from 'maska'

const russianMask = '+7 (###) ###-##-##'
const internationalMask = '+###############'
const completePhonePattern = /^\+(7\d{10}|[1-689]\d{9,14})$/

const selectMask = (value: string): string => (/^\+(?!7)/.test(value) ? internationalMask : russianMask)

const addCountryCode = (value: string): string => value.replace(/^[78](?!\d{9}$)/, '+7')

const phoneMask = new Mask({ mask: selectMask })

export const phoneMaskOptions: MaskInputOptions = { mask: selectMask, preProcess: addCountryCode }

export const formatPhone = (value: string): string => phoneMask.masked(addCountryCode(value))

const getPhoneDigits = (value: string): string => value.replace(/\D/g, '')

export const isSamePhone = (first: string, second: string): boolean => getPhoneDigits(first) === getPhoneDigits(second)

export const isPhoneComplete = (value: string): boolean => completePhonePattern.test(value.replace(/[^\d+]/g, ''))
