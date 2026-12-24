import type { Locator, Page } from '@playwright/test'

import { expect } from '@playwright/test'

export interface IPerson {
    firstName: string
    lastName: string
    phone: string
}

const phoneDigits = 9

export const createPerson = (firstName: string, lastName: string): IPerson => ({
    firstName,
    lastName,
    phone: `+79${String(Math.floor(Math.random() * 10 ** phoneDigits)).padStart(phoneDigits, '0')}`,
})

export const confirmCode = async (page: Page): Promise<void> => {
    await page.getByRole('button', { name: 'Получить код' }).click()
    await page.getByLabel(/Код из СМС/).pressSequentially('0000')
}

export const fillPerson = async (page: Page, person: IPerson): Promise<void> => {
    await page.getByLabel('Имя', { exact: true }).fill(person.firstName)
    await page.getByLabel('Фамилия').fill(person.lastName)
    await page.getByLabel('Телефон').fill(person.phone)
}

export const openCalendar = async (page: Page, owner: IPerson, businessName: string): Promise<void> => {
    await page.goto('/')
    await page.getByRole('link', { name: 'Создать аккаунт' }).click()
    await fillPerson(page, owner)
    await page.getByLabel('Название бизнеса').fill(businessName)
    await confirmCode(page)
    await expect(page.getByRole('heading', { name: businessName })).toBeVisible()
}

export const publishSchedule = async (page: Page): Promise<string> => {
    await page.getByRole('button', { name: 'Сохранить и получить ссылку' }).click()

    return page.getByRole('link', { name: /\/c\// }).innerText()
}

export const timeSlots = (page: Page): Locator => page.getByRole('group', { name: 'Время' }).getByRole('button')

export const bookFirstSlot = async (page: Page, calendarUrl: string, client: IPerson): Promise<void> => {
    await page.goto(calendarUrl)
    await timeSlots(page).first().click()
    await fillPerson(page, client)
    await confirmCode(page)
    await expect(page.getByText('Вы записаны')).toBeVisible()
}
