/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./**/*.html",
    "!./node_modules/**",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"IBM Plex Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['"Libre Baskerville"', 'ui-serif', 'Georgia', 'serif'],
      },
     colors: {
        background: "#0f0e14",
        foreground: "#f4f1ea",
        primary:    "#b9a3d6",
        "muted-foreground": "#a19a8a",
        card:       "#1a1720",
        border:     "#2a2630",
    },
    },
  },
  plugins: [],
};