import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    // Keep the site light regardless of the device's color preference.
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'nrp-blue': '#0083b3',
                'nrp-green': '#91be4a',
            },
            // O caminho em pontos do lema: cada ciclo avança dois pontos
            // (o stroke-dasharray é de 12), por isso o recomeço não se vê.
            keyframes: {
                route: {
                    to: { strokeDashoffset: '-24' },
                },
                // A estrela de Natal do menu: cresce, acende e ganha um
                // halo dourado, depois recolhe. Nunca se apaga de todo —
                // o que pisca à volta dela são as faíscas.
                brilho: {
                    '0%, 100%': {
                        opacity: '.6',
                        transform: 'scale(.85)',
                        filter: 'drop-shadow(0 0 0 rgba(232,181,63,0))',
                    },
                    '50%': {
                        opacity: '1',
                        transform: 'scale(1.18)',
                        filter: 'drop-shadow(0 0 7px rgba(232,181,63,.9))',
                    },
                },
                // As faíscas aparecem e somem: um lampejo curto e um
                // descanso longo. Com atrasos diferentes, nunca piscam
                // ao mesmo tempo.
                faisca: {
                    '0%, 70%, 100%': { opacity: '0', transform: 'scale(.4)' },
                    '35%': { opacity: '1', transform: 'scale(1.1)' },
                },
            },
            animation: {
                route: 'route 2.4s linear infinite',
                brilho: 'brilho 1.9s ease-in-out infinite',
                faisca: 'faisca 2.3s ease-in-out infinite',
            },
        },
    },
    plugins: [forms, typography],
};
