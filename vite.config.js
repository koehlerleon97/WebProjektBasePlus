import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
    // --- CSS & SASS KONFIGURATION ---
    css: {
        preprocessorOptions: {
            scss: {
                // Das hier ist der Zaubertrick:
                // Es unterdrückt alle Deprecation-Warnungen aus
                // Dateien, die in node_modules liegen (wie Bootstrap).
                quietDeps: true,
                silenceDeprecations: ['color-functions', 'global-builtin'],
            },
        },
    },
    // Wir sagen Vite, dass es die Dateien in den dist-Ordner des Themes schieben soll
    build: {
        outDir: 'wp-content/themes/mein-projekt/dist',
        emptyOutDir: true, // Leert den dist-Ordner bei jedem Build
        rollupOptions: {
            // Hier definierst du deine "Einstiegspunkte" (Entry Points)
            input: {
                main: resolve(__dirname, 'src/js/main.js'),
                style: resolve(__dirname, 'src/scss/main.scss'),
            },
            output: {
                // Dies sorgt dafür, dass die Dateinamen sauber bleiben (z.B. main.css statt main-hash123.css)
                entryFileNames: `assets/[name].js`,
                chunkFileNames: `assets/[name].js`,
                assetFileNames: `assets/[name].[ext]`,
            },
        },
    },
    server: {
        // WICHTIG für das WordPress-Setup (HMR / Live Reload)
        cors: true,
        strictPort: true,
        port: 5173,
        hmr: {
            host: 'localhost',
        },
    },
});