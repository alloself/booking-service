import 'vue-router'

declare module 'vue-router' {
    interface RouteMeta {
        access?: 'guest' | 'user' | 'withCalendar' | 'withoutCalendar'
    }
}
