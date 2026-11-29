/**
 * Vibe UI - Auth Simple Layout Assets (auth-simple)
 */
import { registerLayoutHook } from './core';

function initAuthSimpleLayout() {
    const shell = document.querySelector('.layout-auth-simple');
    if (!shell) return;
    shell.classList.add('is-ready');
}

registerLayoutHook('__vibeAuthSimpleHook', initAuthSimpleLayout);
