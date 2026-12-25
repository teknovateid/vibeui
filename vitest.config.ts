import { defineConfig } from 'vitest/config';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [react()],
    test: {
        environment: 'jsdom',
        testTimeout: 15000,
        setupFiles: ['./resources/js/react-docs/__tests__/setup.ts'],
        include: [
            'resources/js/react-docs/**/*.test.{ts,tsx}',
            'resources/js/react/**/*.test.{ts,tsx}',
            'resources/js/vibe/**/*.test.{ts,tsx}',
        ],
    },
});
