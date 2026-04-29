export default {
    content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
    theme: {
        extend: {
            colors: {
                primary: "#3B1F0E",
                secondary: "#C2412D",
                accent: "#2F5D34",
                gold: "#E19A3E",
                light: "#F5F1E8",
            },

            animation: {
                fadeIn: "fadeIn 1.2s ease-out forwards",
            },

            keyframes: {
                fadeIn: {
                    "0%": { opacity: "0", transform: "translateY(80px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
            },
        },
    },
    plugins: [],
};
