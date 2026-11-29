/**
 * Vibe UI - Classic Sidebar Layout Assets (sidebar-classic)
 * Handles structured classic sidebar state syncing & shortcut integration.
 */
import { registerLayoutHook, syncSidebarLayoutState } from './core';

registerLayoutHook('__vibeSidebarClassicHook', () => syncSidebarLayoutState('.layout-sidebar-classic'));
