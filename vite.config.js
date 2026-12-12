import { defineConfig } from "vite";
import preact from "@preact/preset-vite";
import path from "path";

// https://vite.dev/config/
export default defineConfig({
  root: "web",

  build: {
    outDir: "../public/dist",
    emptyOutDir: true
  },

  base: "/",
  plugins: [preact()],
  resolve: {
    alias: {
      "@": path.resolve(import.meta.dirname, "./web/src"),
    },
  },
  assetsInclude: ["**/*.ttf"],
  preview: {
    port: 3000,
    strictPort: true,
  },
});
