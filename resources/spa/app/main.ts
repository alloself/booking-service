import { PiniaColada } from '@pinia/colada'
import { createPinia } from 'pinia'
import { createApp } from 'vue'

import App from '@/app/App.vue'
import '@/app/app.css'
import { router } from '@/router/router'
import { i18n } from '@/shared/i18n/i18n'

createApp(App).use(createPinia()).use(PiniaColada).use(i18n).use(router).mount('#app')
