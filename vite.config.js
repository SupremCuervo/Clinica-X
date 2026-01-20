import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
			input: [
				'resources/css/Access.css',
				'resources/css/Main.css',
				'resources/css/Main-User.css',
				'resources/css/Main-Admin.css',
				'resources/css/Main-Employee.css',
				'resources/css/Main-Act-User.css',
				'resources/css/chat.css',
				'resources/js/app.js',
				'resources/js/Main-User.js',
				'resources/js/Main-Admin.js',
				'resources/js/Main-Employee.js',
				'resources/js/chat.js',
			],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
