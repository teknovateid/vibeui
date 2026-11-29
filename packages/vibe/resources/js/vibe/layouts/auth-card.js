/**
 * Vibe UI - Auth Card Layout Assets (auth-card)
 */
import { registerLayoutHook } from './core';

function initAuthCardLayout() {
    const shell = document.querySelector('.layout-auth-card');
    if (!shell) return;
    shell.classList.add('is-ready');
}

registerLayoutHook('__vibeAuthCardHook', initAuthCardLayout);
