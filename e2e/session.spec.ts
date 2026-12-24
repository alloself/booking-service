import { expect, test } from '@playwright/test'

import {
    bookFirstSlot,
    confirmCode,
    createPerson,
    fillPerson,
    openCalendar,
    publishSchedule,
    timeSlots,
} from './support/actors'

test('просит войти и возвращает на нужную страницу', async ({ page, browser }) => {
    const owner = createPerson('Иван', 'Петров')
    await openCalendar(page, owner, 'Барбершоп')

    const otherPage = await (await browser.newContext()).newPage()
    await otherPage.goto('/bookings')
    await expect(otherPage).toHaveURL(/\/login\?redirect=/)
    await otherPage.getByLabel('Телефон').fill(owner.phone)
    await confirmCode(otherPage)

    await expect(otherPage).toHaveURL(/\/bookings$/)
    await expect(otherPage.getByText('Записей пока нет.')).toBeVisible()
})

test('переводит интерфейс и ошибки сервера на английский', async ({ page }) => {
    await page.goto('/login')
    await page.getByRole('button', { name: 'Switch to English' }).click()
    await expect(page.getByRole('heading', { name: 'Sign in' })).toBeVisible()

    await page.reload()
    await page.getByLabel('Phone').fill(createPerson('No', 'Name').phone)
    await page.getByRole('button', { name: 'Get a code' }).click()
    await page.getByLabel(/Code from the text message/).pressSequentially('0000')

    await expect(page.getByText('This phone number is not registered yet.')).toBeVisible()
})

test('показывает понятную страницу для неверной ссылки', async ({ page }) => {
    await page.goto('/c/unknown-calendar')

    await expect(page.getByText('Календарь не найден. Проверьте ссылку.')).toBeVisible()
})

test('после окончания сессии просит подтвердить телефон и сохраняет выбранное время', async ({ page, browser }) => {
    const client = createPerson('Анна', 'Смирнова')
    await openCalendar(page, createPerson('Иван', 'Петров'), 'Барбершоп')
    const calendarUrl = await publishSchedule(page)
    const clientPage = await (await browser.newContext()).newPage()
    await bookFirstSlot(clientPage, calendarUrl, client)

    await clientPage.getByRole('button', { name: 'Записаться ещё' }).click()
    await timeSlots(clientPage).nth(1).click()
    await clientPage.context().clearCookies()
    await clientPage.getByRole('button', { name: 'Записаться', exact: true }).click()
    await expect(clientPage.getByText('Сессия закончилась. Подтвердите телефон ещё раз.')).toBeVisible()

    await fillPerson(clientPage, client)
    await confirmCode(clientPage)
    await expect(clientPage.getByText('Вы записаны')).toBeVisible()
    await expect(clientPage.getByRole('main')).toContainText('11:00')
})

test('форматирует телефон и после неверного кода даёт ввести его ещё раз', async ({ page }) => {
    const owner = createPerson('Иван', 'Петров')
    await page.goto('/register')
    await fillPerson(page, owner)
    await page.getByLabel('Телефон').fill('')
    await page.getByLabel('Телефон').pressSequentially(owner.phone.replace('+7', '8'))
    await expect(page.getByLabel('Телефон')).toHaveValue(/^\+7 \(9\d{2}\) \d{3}-\d{2}-\d{2}$/)

    await page.getByRole('button', { name: 'Получить код' }).click()
    await expect(page.getByLabel(/Код из СМС/)).toBeFocused()
    await page.keyboard.type('1234')
    await expect(page.getByText('Неверный или устаревший код.')).toBeVisible()
    await expect(page.getByLabel(/Код из СМС/)).toHaveValue('')

    await page.keyboard.type('0000')
    await expect(page.getByRole('heading', { name: 'Иван Петров' })).toBeVisible()
})

test('помнит вход после окончания сессии, только если об этом попросили', async ({ page, browser }) => {
    const owner = createPerson('Иван', 'Петров')
    await openCalendar(page, owner, 'Барбершоп')
    await page.context().clearCookies({ name: /session$/ })
    await page.reload()
    await expect(page.getByRole('heading', { name: 'Барбершоп' })).toBeVisible()
    await publishSchedule(page)

    const otherPage = await (await browser.newContext()).newPage()
    await otherPage.goto('/login')
    await otherPage.getByLabel('Телефон').fill(owner.phone)
    await otherPage.getByRole('checkbox', { name: 'Запомнить меня' }).uncheck()
    await confirmCode(otherPage)
    await expect(otherPage.getByRole('heading', { name: 'Барбершоп' })).toBeVisible()
    await otherPage.context().clearCookies({ name: /session$/ })
    await otherPage.reload()
    await expect(otherPage).toHaveURL(/\/login\?redirect=/)
})

test('выходит из аккаунта и не показывает форму входа тому, кто уже вошёл', async ({ page }) => {
    await openCalendar(page, createPerson('Иван', 'Петров'), 'Барбершоп')
    await page.goto('/login')
    await expect(page).toHaveURL(/\/schedule$/)

    await page.getByRole('button', { name: 'Выйти' }).click()
    await expect(page.getByRole('navigation').getByRole('link', { name: 'Войти' })).toBeVisible()
    await page.goto('/schedule')
    await expect(page).toHaveURL(/\/login\?redirect=/)
})
