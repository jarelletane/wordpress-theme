import legacy from '@vitejs/plugin-legacy'
import tailwind from '@tailwindcss/vite'
import { resolve } from 'path'
import { defineConfig } from 'vite';
import fg from 'fast-glob';

function makeInputs() {
  const base = resolve(__dirname, 'src');
  const entries = {
    tailwind: resolve(base, 'tailwind.css'),
    app: resolve(base, 'app.jsx'), // or app.js
  };

  const files = fg.sync('src/blocks/**/index.{js,ts,jsx,tsx}', { dot: false });
  for (const file of files) {
    const key = file
      .replace(/^src\//, '')          // remove src/
      .replace(/\.(jsx?|tsx?)$/, ''); // drop extension
    entries[key] = resolve(__dirname, file);
  }
  return entries;
}

export default defineConfig(({ command }) => ({
  base: command === 'build' ? '' : '/',
  css: { postcss: './postcss.config.js' },
  server: { strictPort: true, port: 5173, hmr: { host: 'localhost' } },
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    sourcemap: true,
    rollupOptions: { input: makeInputs() },
  },
  resolve: {
    alias: {
      '@': resolve(__dirname, 'src'),
      events: 'events', // <-- polyfill Node 'events'
    },
  },
  // If you don't need old browsers, REMOVE legacy() to avoid SystemJS errors.
  plugins: [tailwind(), legacy()],
}));
