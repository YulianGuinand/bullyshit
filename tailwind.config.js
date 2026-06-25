/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.php", "./templates/**/*.php", "./*.php"],
  theme: {
    extend: {
      colors: {
        // Couleurs de fond et surfaces
        surface: {
          DEFAULT: "#131313",
          dim: "#131313",
          bright: "#393939",
          container: {
            lowest: "#0e0e0e",
            low: "#1c1b1b",
            DEFAULT: "#201f1f",
            high: "#2a2a2a",
            highest: "#353534",
          },
        },
        // Les Accents (Haute vigilance)
        primary: {
          DEFAULT: "#ffb3b5", // Rose Neo-Brutaliste
          container: "#ff5167",
        },
        secondary: {
          DEFAULT: "#ffffff",
          container: "#c5f400", // Volt Yellow
        },
        tertiary: {
          DEFAULT: "#00daf8", // Electric Blue
        },
        error: "#ffb4ab",
      },
      fontFamily: {
        display: ['"Bricolage Grotesque"', "sans-serif"],
        body: ['"Hanken Grotesk"', "sans-serif"],
        mono: ['"JetBrains Mono"', "monospace"],
      },
      boxShadow: {
        // Les fameuses ombres dures à 100% d'opacité (0 blur)
        "brutal-sm": "4px 4px 0px 0px #c5f400", // Ombre jaune par défaut
        "brutal-pink": "4px 4px 0px 0px #ffb3b5",
        "brutal-hover": "8px 8px 0px 0px #c5f400",
      },
      borderWidth: {
        2: "2px",
      },
      spacing: {
        xs: "4px",
        base: "8px",
        sm: "12px",
        md: "24px",
        lg: "48px",
      },
    },
  },
  plugins: [],
};
