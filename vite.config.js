import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/js/app.js',

        // Cliente
        'resources/js/cliente/carrito.js',
        'resources/js/cliente/checkout.js',

        // Admin
   ,
        'resources/js/admin/admin.js',
      ],
      refresh: true,
    }),
  ],
});
