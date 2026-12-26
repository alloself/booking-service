<template>
    <div class="mx-auto flex min-h-svh max-w-3xl flex-col px-4 pb-12">
        <p v-if="isPublicDemo" class="mt-3 rounded-md bg-muted px-3 py-2 text-center text-sm text-muted-foreground">
            {{ t('app.demoNotice') }}
        </p>
        <header class="mb-8 flex flex-wrap items-center justify-between gap-x-2 gap-y-1 border-b py-3">
            <RouterLink class="flex items-center gap-2 font-semibold" :to="{ name: routeNames.home }">
                <CalendarCheck class="size-5 text-primary" />
                {{ t('app.title') }}
            </RouterLink>
            <nav
                class="-mx-3 flex flex-wrap items-center sm:mx-0 sm:ml-auto"
                :class="user ? 'order-last w-full sm:order-none sm:w-auto' : 'ml-auto'"
                :aria-label="t('app.mainMenu')"
            >
                <template v-if="user">
                    <Button variant="ghost" size="sm" as-child>
                        <RouterLink :to="{ name: routeNames.bookings }">{{ t('nav.myBookings') }}</RouterLink>
                    </Button>
                    <Button v-if="ownCalendar" variant="ghost" size="sm" as-child>
                        <RouterLink :to="ownerLink.to">{{ ownerLink.label }}</RouterLink>
                    </Button>
                    <Button variant="ghost" size="sm" @click="handleLogout">{{ t('nav.logout') }}</Button>
                </template>
                <template v-else>
                    <Button class="hidden sm:inline-flex" variant="ghost" size="sm" as-child>
                        <RouterLink :to="{ name: routeNames.register }">{{ t('nav.register') }}</RouterLink>
                    </Button>
                    <Button variant="ghost" size="sm" as-child>
                        <RouterLink :to="{ name: routeNames.login }">{{ t('nav.login') }}</RouterLink>
                    </Button>
                </template>
            </nav>
            <Button
                class="-mr-3"
                variant="ghost"
                size="sm"
                :aria-label="t('app.switchLanguage')"
                :lang="nextLocale"
                @click="setLocale(nextLocale)"
            >
                <Languages />
                {{ nextLocale.toUpperCase() }}
            </Button>
        </header>
        <main class="flex-1">
            <slot />
        </main>
    </div>
</template>

<script setup lang="ts">
import type { TLocale } from '@/shared/i18n/i18n'

import { CalendarCheck, Languages } from '@lucide/vue'
import { useQuery } from '@pinia/colada'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useRouter } from 'vue-router'
import { toast } from 'vue-sonner'

import { ownCalendarQuery } from '@/queries/calendar/calendarQueries'
import { useLogoutMutation } from '@/queries/session/sessionMutations'
import { useCurrentUser } from '@/queries/session/useCurrentUser'
import { routeNames } from '@/router/routes'
import { getErrorMessage } from '@/shared/http/apiErrors'
import { setLocale } from '@/shared/i18n/i18n'
import { Button } from '@/shared/ui/button'

const isPublicDemo = 'publicDemo' in document.documentElement.dataset

const { t, locale } = useI18n()
const router = useRouter()
const { user, userId } = useCurrentUser()
const { data: ownCalendar } = useQuery(() => ownCalendarQuery(userId.value))
const { mutateAsync: logout } = useLogoutMutation()

const nextLocale = computed<TLocale>(() => (locale.value === 'ru' ? 'en' : 'ru'))
const ownerLink = computed(() =>
    ownCalendar.value?.calendar
        ? { to: { name: routeNames.schedule }, label: t('nav.mySchedule') }
        : { to: { name: routeNames.register }, label: t('nav.createCalendar') },
)

const handleLogout = async (): Promise<void> => {
    try {
        await logout()
        await router.push({ name: routeNames.home })
    } catch (error: unknown) {
        toast.error(getErrorMessage(error))
    }
}
</script>
