import { expect, test } from '@playwright/test'

import { bookFirstSlot, createPerson, openCalendar, publishSchedule } from './support/actors'

test('предупреждает о записях вне нового расписания и сохраняет ссылку', async ({ page, browser }) => {
    await openCalendar(page, createPerson('Иван', 'Петров'), 'Студия')
    const calendarUrl = await publishSchedule(page)
    const clientPage = await (await browser.newContext()).newPage()
    await bookFirstSlot(clientPage, calendarUrl, createPerson('Анна', 'Смирнова'))

    for (const weekday of ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота']) {
        await page.getByRole('switch', { name: weekday }).click()
    }

    await page.getByRole('button', { name: 'Сохранить расписание' }).click()
    const dialog = page.getByRole('alertdialog')
    await expect(dialog).toContainText('Таких записей: 1.')
    await dialog.getByRole('button', { name: 'Сохранить' }).click()
    await expect(page.getByText('Расписание сохранено').last()).toBeVisible()

    await page.reload()
    await expect(page.getByRole('switch', { name: 'Понедельник' })).not.toBeChecked()
    await expect(page.getByRole('switch', { name: 'Суббота' })).toBeChecked()
    await expect(page.getByRole('link', { name: calendarUrl })).toBeVisible()

    await clientPage.goto('/bookings')
    await expect(clientPage.getByRole('button', { name: 'Отменить', exact: true })).toBeVisible()
})

test('добавляет перерыв и не принимает пересекающиеся интервалы', async ({ page }) => {
    await openCalendar(page, createPerson('Иван', 'Петров'), 'Мастерская')
    await page.getByRole('button', { name: 'Добавить перерыв' }).first().click()
    await expect(page.getByRole('combobox', { name: 'Понедельник, конец' }).first()).toHaveText('13:00')

    await page.getByRole('combobox', { name: 'Понедельник, начало' }).last().click()
    await page.getByRole('option', { name: '12:00' }).click()
    await page.getByRole('button', { name: 'Сохранить и получить ссылку' }).click()

    await expect(page.getByText('Интервалы одного дня не должны пересекаться.')).toBeVisible()
})
