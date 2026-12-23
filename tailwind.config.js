const defaults = require("tailwindcss/defaultTheme");

module.exports = {
    content: require("fast-glob").sync(
        [
            "source/**/*.{blade.php,blade.md,md,html,vue}",
            "!source/**/_tmp/*", // exclude temporary files
        ],
        { dot: true }
    ),
    options: {
        safelist: [/language/, /hljs/, /mce/],
    },
    theme: {
        extend: {
            fontFamily: {
                sans: [
                    "Gilroy__subset",
                    "Gilroy",
                    "Nunito Sans",
                    ...defaults.fontFamily.sans,
                ],
                mono: ["monospace"],
            },
            lineHeight: {
                normal: "1.6",
                loose: "1.75",
            },
            maxWidth: {
                none: "none",
                "7xl": "80rem",
                "8xl": "88rem",
            },
            spacing: {
                "7": "1.75rem",
                "9": "2.25rem",
            },
            boxShadow: {
                lg:
                    "0 -1px 27px 0 rgba(0, 0, 0, 0.04), 0 4px 15px 0 rgba(0, 0, 0, 0.08)",
                search:
                    "0 -1px 27px 0 rgba(0, 0, 0, 0.04), 0 4px 15px 0 rgba(0, 0, 0, 0.08)",
            },
        },
        fontSize: {
            xs: ".8rem",
            sm: ".925rem",
            base: "1rem",
            lg: "1.125rem",
            xl: "1.25rem",
            "2xl": "1.5rem",
            "3xl": "1.75rem",
            "4xl": "2.125rem",
            "5xl": "2.625rem",
            "6xl": "10rem",
        },
        backgroundColor: (theme) => ({
            ...theme("colors"),
            blacked: "#14181d",
            darker: "#222831",
            "blue-mr": "#1c7ad8",
            pre: "#292D3E",
        }),
        textColor: (theme) => ({
            ...theme("colors"),
            "cream-darker": "#cccc",
            "cream-light": "#f6f6f6",
        }),
        gradientColorStops: (theme) => ({
            ...theme("colors"),
            darker: "#222831",
            blacked: "#14181d",
        }),
    },
    plugins: [
        function({ addUtilities }) {
            const newUtilities = {
                ".transition-fast": {
                    transition: "all .2s ease-out",
                },
                ".transition": {
                    transition: "all .5s ease-out",
                },
            };
            addUtilities(newUtilities);
        },
    ],
};
