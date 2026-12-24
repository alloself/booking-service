import { expect, test } from '@playwright/test'

import { bookFirstSlot, createPerson, openCalendar, publishSchedule, timeSlots } from './support/actors'

const crmUrl = process.env.CRM_URL ?? 'http://localhost:8001'

test('запись по ссылке занимает место, уходит в CRM и освобождается после отмены', async ({
    page,
    browser,
    request,
}) => {
    const client = createPerson('Анна', 'Смирнова')
    await openCalendar(page, createPerson('Иван', 'Петров'), 'Барбершоп')
    const calendarUrl = await publishSchedule(page)

    const clientPage = await (await browser.newContext()).newPage()
    await bookFirstSlot(clientPage, calendarUrl, client)

    const visitorPage = await (await browser.newContext()).newPage()
    await visitorPage.goto(calendarUrl)
    await expect(timeSlots(visitorPage).first()).toBeDisabled()
    await expect(timeSlots(visitorPage).first()).toContainText('занято')
    await expect.poll(async () => (await request.get(crmUrl)).text()).toContain(client.phone)

    await clientPage.getByRole('main').getByRole('link', { name: 'Мои записи' }).click()
    await expect(clientPage.getByRole('heading', { name: 'Барбершоп' })).toBeVisible()
    await clientPage.getByRole('button', { name: 'Отменить', exact: true }).click()
    await clientPage.getByRole('alertdialog').getByRole('button', { name: 'Отменить запись' }).click()
    await expect(clientPage.getByText('Отменена', { exact: true })).toBeVisible()

    await visitorPage.reload()
    await expect(timeSlots(visitorPage).first()).toBeEnabled()
})

test('группа принимает не больше участников, чем указано', async ({ page, browser }) => {
    await openCalendar(page, createPerson('Мария', 'Соколова'), 'Йога')
    await page.getByRole('radio', { name: /Групповой/ }).click()
    await page.getByLabel('Максимум участников').fill('2')
    const calendarUrl = await publishSchedule(page)

    for (const [seatsBefore, firstName] of [
        ['2 места', 'Анна'],
        ['1 место', 'Олег'],
    ]) {
        const clientPage = await (await browser.newContext()).newPage()
        await clientPage.goto(calendarUrl)
        await expect(timeSlots(clientPage).first()).toContainText(seatsBefore ?? '')
        await bookFirstSlot(clientPage, calendarUrl, createPerson(firstName ?? '', 'Участник'))
    }

    await page.goto(calendarUrl)
    await expect(timeSlots(page).first()).toBeDisabled()
    await expect(timeSlots(page).first()).toContainText('мест нет')
})
