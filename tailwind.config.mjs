export default {
    content: [
        "./**/*.php",
        "./src/**/*.{js,jsx,ts,tsx,vue,css}",
        "./resources/**/*.{js,jsx,ts,tsx,vue,css}"
    ],
    theme: {
        extend: {
            colors: {
                brand: "var(--color-brand)",
                accent: "var(--color-accent)",
                secondary: "var(--color-secondary)",
                third: "var(--color-third)",
                fourth: "var(--color-fourth)",
                fifth: "var(--color-fifth)",
                dark: "var(--color-dark)"
            }
        }
    },
    safelist: [
        'bg-brand',
        'bg-accent',
        'bg-secondary',
        'bg-third',
        'bg-fourth',
        'bg-fifth',
        'bg-dark',
        'text-brand',
        'text-accent',
        'text-secondary',
        'text-third',
        'text-fourth',
        'text-fifth',
        'text-dark',
    ],
    plugins: [
        require("@tailwindcss/forms"),
        require("@tailwindcss/typography"),
    ],
};
