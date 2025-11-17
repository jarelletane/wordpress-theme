# wordpress-theme Theme (Tailwind + Vite + Alpine)

Reusable agency theme with Vite + Tailwind v4 and ACF blocks. No SCSS — per-block CSS with Tailwind utilities.

## Dev
npm install
npm run dev   # HMR; theme auto-loads from http://localhost:5173

## Build
npm run build # emits /dist with manifest

## Notes
- Global tokens/components in src/tailwind.css (@theme + @layer components).
- Each block has index.css + index.js; JS imports CSS so Vite bundles it.
- Blocks enqueue their assets only when used (see inc/blocks.php).

- Edit tailwind.css for GLOBAL css
- Edit the individual block CSS + JS for each block