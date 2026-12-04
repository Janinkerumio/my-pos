import vue from 'eslint-plugin-vue';

export default [
    {
        ignores: ['vendor/**', 'node_modules/**', 'public/build/**', 'resources/js/actions/**', 'resources/js/routes/**', 'resources/js/wayfinder/**'],
    },
    ...vue.configs['flat/essential'],
    {
        files: ['resources/js/**/*.{js,vue}'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                document: 'readonly',
                window: 'readonly',
            },
        },
        rules: {
            'vue/multi-word-component-names': 'off',
            'vue/no-unused-vars': 'error',
        },
    },
];
