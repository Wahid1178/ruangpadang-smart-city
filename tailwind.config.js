/** @type {import('tailwindcss').Config} */
// Tailwind v3. Kalau proyekmu pakai Tailwind v4, pindahkan token ini ke blok @theme di resources/css/app.css.
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Marawa palette (dari Stitch design system)
                primary: '#6B0212',
                'primary-container': '#8B1E26',
                'primary-fixed': '#FFDAD8',
                'on-primary': '#FFFFFF',

                secondary: '#795900',
                'secondary-container': '#FFC641',
                'secondary-fixed': '#FFDFA0',
                'on-secondary-container': '#715300',
                'on-secondary-fixed': '#261A00',

                surface: '#F9F9F6',
                'surface-container-lowest': '#FFFFFF',
                'surface-container-low': '#F4F4F1',
                'surface-container': '#EEEEEB',
                'surface-container-high': '#E8E8E5',
                'on-surface': '#1A1C1B',
                'on-surface-variant': '#574140',
                outline: '#8B7170',
                line: '#E2E8F0',

                error: '#BA1A1A',
                'on-error': '#FFFFFF',
                'error-container': '#FFDAD6',
                'on-error-container': '#93000A',

                // Status semantik (sebelumnya hardcode text-[#15803D] dst.)
                success: '#15803D',
                'success-container': '#F0FDF4',
                info: '#4338CA',
                'info-container': '#EEF2FF',
                warning: '#B45309',
                'warning-container': '#FEF9E7',

                sidebar: '#1E2124',
            },
            fontFamily: {
                inter: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                jakarta: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            fontSize: {
                'label-caps': ['11px', { lineHeight: '16px', fontWeight: '700' }],
                'label-md': ['12px', { lineHeight: '16px', fontWeight: '600' }],
                'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
                'body-sm': ['13px', { lineHeight: '20px', fontWeight: '400' }],
                'body-md': ['15px', { lineHeight: '24px', fontWeight: '400' }],
                'title-md': ['16px', { lineHeight: '24px', fontWeight: '600' }],
                'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                'headline-lg': ['32px', { lineHeight: '40px', fontWeight: '700' }],
            },
        },
    },
    plugins: [],
};
