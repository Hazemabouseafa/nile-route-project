import { defineConfig } from 'vite';
export default defineConfig({
  build: {
    lib: { entry: 'src/js/main.js', formats: ['iife'], name: 'NileRoute', fileName: () => 'app.js' },
    outDir: 'assets/build', emptyOutDir: true, minify: 'esbuild', sourcemap: false,
  },
});
