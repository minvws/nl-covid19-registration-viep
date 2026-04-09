import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [laravel(["resources/scss/app.scss", "resources/js/app.js"])],
    resolve: {
        fallback: {
            crypto: false, // or, if the polyfill is needed, use require.resolve("crypto-browserify"),
            path: false, // or, if the polyfill is needed, require.resolve("path-browserify"),
        },
    },
});
