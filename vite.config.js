import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
	plugins: [
		laravel({
			input: [
				'resources/css/Access.css',
				'resources/css/Main.css',
				'resources/js/app.js',
				'resources/js/Main-User.js',
			],
			refresh: true,
		}),
		tailwindcss(),
	],
});
