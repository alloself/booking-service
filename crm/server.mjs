import { createHmac, timingSafeEqual } from 'node:crypto'
import { createServer } from 'node:http'

const port = 8001
const secret = process.env.WEBHOOK_SECRET ?? ''
const maxBodyBytes = 64 * 1024
const maxAgeSeconds = 300
const maxStoredEvents = 200
const events = new Map()

const readBody = async (request) => {
    const chunks = []
    let size = 0

    for await (const chunk of request) {
        size += chunk.length

        if (size > maxBodyBytes) {
            throw new Error('Body is too large')
        }

        chunks.push(chunk)
    }

    return Buffer.concat(chunks).toString('utf8')
}

const isSignatureValid = (request, body) => {
    const timestamp = String(request.headers['x-webhook-timestamp'] ?? '')
    const received = Buffer.from(String(request.headers['x-webhook-signature'] ?? ''))
    const digest = createHmac('sha256', secret).update(`${timestamp}.${body}`).digest('hex')
    const expected = Buffer.from(`sha256=${digest}`)
    const isFresh = Math.abs(Date.now() / 1000 - Number(timestamp)) <= maxAgeSeconds

    return isFresh && received.length === expected.length && timingSafeEqual(received, expected)
}

const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (character) => `&#${character.charCodeAt(0)};`)

const formatTime = (value, timezone) =>
    new Intl.DateTimeFormat('ru-RU', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: timezone,
    }).format(new Date(value))

const renderEvent = ({ event, receivedAt }) => `
    <article>
        <h2>${escapeHtml(event.data.client.first_name)} ${escapeHtml(event.data.client.last_name)}, ${escapeHtml(event.data.client.phone)}</h2>
        <p>${escapeHtml(event.data.calendar.title)}: ${escapeHtml(formatTime(event.data.starts_at, event.data.timezone))} (${escapeHtml(event.data.timezone)})</p>
        <p class="meta">Принято ${escapeHtml(receivedAt.toISOString())}, подпись верна</p>
        <details><summary>Тело запроса</summary><pre>${escapeHtml(JSON.stringify(event, null, 2))}</pre></details>
    </article>`

const renderPage = () => `<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="refresh" content="5">
    <title>Внешняя CRM (имитация)</title>
    <style>
        body { max-width: 760px; margin: 0 auto; padding: 24px 16px; font: 16px/1.5 system-ui, sans-serif; color: #1f2937; }
        article { margin: 16px 0; padding: 16px; border: 1px solid #d1d5db; border-radius: 8px; }
        h2 { margin: 0; font-size: 18px; }
        p { margin: 4px 0; }
        .meta { color: #6b7280; font-size: 14px; }
        pre { overflow: auto; padding: 12px; background: #f3f4f6; border-radius: 6px; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Внешняя CRM (имитация)</h1>
    <p>Принято вебхуков: ${events.size}. Страница обновляется каждые 5 секунд.</p>
    ${[...events.values()].reverse().map(renderEvent).join('') || '<p>Пока пусто. Создайте запись в сервисе.</p>'}
</body>
</html>`

const receiveWebhook = async (request, response) => {
    const body = await readBody(request)

    if (!isSignatureValid(request, body)) {
        response.writeHead(401).end('Invalid signature')
        return
    }

    const event = JSON.parse(body)

    if (!events.has(event.id)) {
        events.set(event.id, { event, receivedAt: new Date() })
        console.log(`Accepted ${event.event} ${event.id}`)
    }

    if (events.size > maxStoredEvents) {
        events.delete(events.keys().next().value)
    }

    response.writeHead(204).end()
}

const server = createServer(async (request, response) => {
    try {
        if (request.method === 'POST' && request.url === '/webhooks') {
            await receiveWebhook(request, response)
            return
        }

        if (request.method === 'GET' && request.url === '/') {
            response.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }).end(renderPage())
            return
        }

        response.writeHead(404).end()
    } catch (error) {
        console.error(error)
        response.writeHead(400).end()
    }
})

server.listen(port, () => console.log(`CRM mock is listening on ${port}`))

const stop = () => server.close(() => process.exit(0))

process.on('SIGTERM', stop)
process.on('SIGINT', stop)
