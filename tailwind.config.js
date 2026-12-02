/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./views/**/*.php", "./public/**/*.php", "./public/js/**/*.js"],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', "-apple-system", "BlinkMacSystemFont", "sans-serif"],
        display: ['"Plus Jakarta Sans"', "-apple-system", "BlinkMacSystemFont", "sans-serif"]
      },
      colors: {
        brand: {
          50: "#FFF7ED",
          100: "#FFEDD5",
          200: "#FED7AA",
          300: "#FDBA74",
          400: "#FB923C",
          500: "#F97316",
          600: "#EA580C",
          primary: "#C2410C",
          dark: "#9A3412",
          roast: "#2D1A10",
          muted: "#6B5B51",
          canvas: "#FFF9F2",
          surface: "#FFF1EA"
        }
      },
      boxShadow: {
        "warm-sm": "0 4px 16px -2px rgba(194, 65, 12, 0.08), 0 2px 6px -1px rgba(45, 26, 16, 0.04)",
        "warm-md": "0 14px 32px -4px rgba(194, 65, 12, 0.14), 0 4px 12px -2px rgba(45, 26, 16, 0.05)",
        "warm-lg": "0 26px 46px -8px rgba(194, 65, 12, 0.20), 0 10px 18px -6px rgba(45, 26, 16, 0.07)"
      }
    }
  },
  plugins: [
    require("@tailwindcss/forms"),
    require("@tailwindcss/container-queries")
  ]
};
