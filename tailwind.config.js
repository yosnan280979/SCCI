// tailwind.config.js
module.exports = {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}"
  ],
  theme: {
    extend: {
      colors: {
        primary: "#D32F2F",   // rojo del logo
        secondary: "#1976D2", // azul flecha
        accent: "#6A1B9A",    // púrpura flecha
        neutral: "#f5f5f5"    // fondo claro
      }
    }
  },
  plugins: []
};
