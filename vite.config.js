import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
    // --- CSS & SASS KONFIGURATION ---
    css: {
        preprocessorOptions: {
            scss: {
                // Das hier ist der wichtigste Teil:
                // Es sagt Sass: "Ignoriere ALLE Warnungen, die aus node_modules kommen"
                // Das ist dein Hauptschutz gegen die Bootstrap-Warnungen!
                quietDeps: true,

                // Wir behalten nur die Warnungen bei, die wirklich existieren
                // und die wir gezielt unterdrücken wollen (falls quietDeps mal nicht reicht).
                // Wir entfernen 'global' und 'global-builtin', da diese die Fehler auslösen.
                silenceDeprecations: ['color-functions', 'import'],

                includePaths: ['src/scss'],
                loadPaths: ['src/scss']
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