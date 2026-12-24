import vueI18n from '@intlify/eslint-plugin-vue-i18n'
import { defineConfigWithVueTs, vueTsConfigs } from '@vue/eslint-config-typescript'
import prettier from 'eslint-config-prettier/flat'
import vue from 'eslint-plugin-vue'

export default defineConfigWithVueTs(
    {
        ignores: [
            'public/**',
            'vendor/**',
            'storage/**',
            'node_modules/**',
            'playwright-report/**',
            'test-results/**',
            'resources/spa/shared/ui/**',
        ],
    },
    vue.configs['flat/recommended'],
    vueTsConfigs.recommended,
    vueI18n.configs.recommended,
    {
        settings: {
            'vue-i18n': {
                localeDir: './resources/spa/shared/i18n/locales/*.json',
                messageSyntaxVersion: '^11.0.0',
            },
        },
        rules: {
            '@typescript-eslint/consistent-type-assertions': ['error', { assertionStyle: 'never' }],
            '@typescript-eslint/no-empty-object-type': ['error', { allowInterfaces: 'with-single-extends' }],
            '@intlify/vue-i18n/no-missing-keys-in-other-locales': 'error',
            '@intlify/vue-i18n/no-raw-text': ['error', { ignorePattern: '^[\\s\\p{P}]+$' }],
            '@intlify/vue-i18n/no-unused-keys': ['error', { extensions: ['.ts', '.vue'] }],
            'vue/block-order': ['error', { order: ['template', 'script', 'style'] }],
        },
    },
    prettier,
)
