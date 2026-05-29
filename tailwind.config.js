/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.html",
    "./*.php"
  ],
  theme: {
    extend: {
      colors: {
        tertiary: "#202324",
        "on-surface-variant": "#444652",
        "on-tertiary-fixed-variant": "#454748",
        "on-error-container": "#93000a",
        "on-error": "#ffffff",
        "on-surface": "#181c20",
        outline: "#747683",
        primary: "#001d59", 
        secondary: "#006e28",
        "tertiary-container": "#353839",
        "on-tertiary-container": "#9fa1a2",
        "inverse-on-surface": "#eef1f6",
        "surface-container": "#ebeef3",
        "primary-container": "#003087",
        "surface": "#f7f9ff",
        secondary: "#006e28",
        "secondary-container": "#82fc90",
        background: "#f7f9ff"
      },

      borderRadius: {
        DEFAULT: "0.125rem",
        lg: "0.25rem",
        xl: "0.5rem",
        full: "0.75rem"
      },

      spacing: {
        "margin-page": "40px",
        "stack-xl": "64px",
        gutter: "24px",
        "container-max": "1280px",
        "stack-lg": "32px",
        "stack-md": "16px",
        "stack-sm": "8px"
      },

      fontFamily: {
        inter: ["Inter"],
        public: ["Public Sans"]
      },

      fontSize: {
        "headline-md": "24px",
        "headline-lg": "32px",
        "body-lg": "18px",
        "body-md": "16px",
        "display-lg": "48px"
      }
    }
  },

  plugins: []
}