import type { Config } from "tailwindcss";

const config: Config = {
  content: [
    "./src/app/**/*.{ts,tsx}",
    "./src/components/**/*.{ts,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        negro: "#060607",
        gris: "#202126",
        amarillo: "#ffda08",
        blanco: "#f9f9f9",
      },
    },
  },
  plugins: [],
};

export default config;
