import type { RouteRecordRaw } from 'vue-router'

import HomePage from '@/pages/HomePage.vue'

export const routeNames = {
    home: 'home',
    register: 'register',
    login: 'login',
    schedule: 'schedule',
    bookings: 'bookings',
    calendar: 'calendar',
    notFound: 'not-found',
}

export const routes: RouteRecordRaw[] = [
    { path: '/', name: routeNames.home, component: HomePage },
    {
        path: '/register',
        name: routeNames.register,
        component: () => import('@/pages/RegisterPage.vue'),
        meta: { access: 'withoutCalendar' },
    },
    {
        path: '/login',
        name: routeNames.login,
        component: () => import('@/pages/LoginPage.vue'),
        meta: { access: 'guest' },
    },
    {
        path: '/schedule',
        name: routeNames.schedule,
        component: () => import('@/pages/SchedulePage.vue'),
        meta: { access: 'withCalendar' },
    },
    {
        path: '/bookings',
        name: routeNames.bookings,
        component: () => import('@/pages/MyBookingsPage.vue'),
        meta: { access: 'user' },
    },
    {
        path: '/c/:token',
        name: routeNames.calendar,
        component: () => import('@/pages/BookingPage.vue'),
        props: true,
    },
    { path: '/:path(.*)*', name: routeNames.notFound, component: () => import('@/pages/NotFoundPage.vue') },
]
