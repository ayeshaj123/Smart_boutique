import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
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
                cor: ['Cormorant Garamond', 'serif'],
                kar: ['Karla', 'sans-serif'],
                heading: ['Cormorant Garamond', 'serif'], 
                body: ['Karla', 'sans-serif'],            
            },
            colors: {
                // --- DARK LUXURY: BLACK, MAROON & GOLD ---
                blush: '#0F0F0F',          // 1. Rich Black (Main Background)
                'blush-light': '#181818',  // 2. Darker Black (Dashboard Background)
                'lav-light': '#2D2424',    // 3. Dark Maroon-Gray (Borders / Cards)
                lav: '#4A3535',            // Medium Maroon-Gray (Hover / Accents)
                'lav-deep': '#800020',     // 4. Rich Maroon (Primary Buttons / Text)
                gold: '#D4AF37',           // 5. Premium Gold (Highlights / Stars)
                'gold-dk': '#AA8C2C',      // Darker Gold
                cream: '#FFFFFF',          // Pure White
                char: '#F5F5F5',           // Off-White (Main Text for dark bg)
                
                // --- Dashboard specific mapping ---
                'soft-pink': '#2D2424',      // Dashboard borders
                'royal-lavender': '#D4AF37', // Dashboard text/badges (Gold for contrast)
                'gold-light': '#E6C200',
            },
        },
    },

    plugins: [forms, typography],
};