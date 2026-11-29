/**
 * Vibe UI - Modern Sidebar Layout Assets (sidebar)
 * Handles sidebar shell root state syncing & shortcut integration.
 */
import { registerLayoutHook, syncSidebarLayoutState } from './core';

registerLayoutHook('__vibeSidebarModernHook', () => syncSidebarLayoutState('.layout-sidebar'));
