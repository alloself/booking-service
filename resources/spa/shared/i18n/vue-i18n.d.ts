import type { TMessages } from '@/shared/i18n/i18n'

declare module 'vue-i18n' {
    export interface DefineLocaleMessage extends TMessages {}
}
