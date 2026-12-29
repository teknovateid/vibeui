# Changelog

All notable changes to **Vibe UI** (`teknovate/vibeui`) will be documented in this file.

## [0.20.4] - 2026-12-29

### 🚀 Features
- feat: enhance Vibe editor and components with Alpine integration (6a0269c4)


## [0.20.3] - 2026-12-29

### 🚀 Features
- feat(sheet): implement sheet group component with close modes and stacking behavior (a35439d4)


## [0.20.2] - 2026-12-29

### 🧰 Maintenance & Documentation
- Refactor Vibe Sheet Component: Enhance Backdrop Handling and State Management (b4ec4f64)


## [0.20.1] - 2026-12-28

### 🚀 Features
- feat: enhance Popover component with new layout slots and accessibility features (99aa476c)
- feat(popover): introduce compound components and mega menu demo (64770ff5)
- feat: Improve modal and sheet animations; enhance motion handling and cleanup (2054c85b)
- feat: Enhance FilePond component and modal transitions (a3992009)

### 🧰 Maintenance & Documentation
- chore: update package name and version; add new peer dependencies with optional flags (bc6a9b71)


## [0.20.0] - 2026-12-25

### 🚀 Features
- feat: add List, Popover, and Tooltip components with TypeScript definitions (de0a9143)
- feat: add document editor component with rich text editing capabilities (0a0055b2)
- feat: add List component with variants, sizes, and markers (663e13ed)
- feat: add Tooltip component with attribute and rich modes (96cb6777)
- feat: enhance popover and select components with improved hiding logic and placement calculation (0da399fe)
- feat: add popover component documentation and implementation (e7308669)
- feat(stat): add sparkline chart support with area, line, and bar types (0627e9ab)
- feat: enhance checkbox component in bulk actions and improve data table rendering (3f1ad9c1)
- feat: enhance table animations and motion sequences (a282038a)
- feat: Enhance Topbar and Sidebar layouts with improved renderLink functionality (9982dd28)
- feat(datatable): enhance shift drag row selection functionality (3ff2f753)
- feat: enhance drag-and-drop functionality in data tables (0a0dbbf7)

### 🧰 Maintenance & Documentation
- chore: ignore frankenphp.backup (09751810)
- Add DocumentEditor tests and demo components (4a437a23)
- Enhance Document Editor: Add Page Setup, Image Upload, and Backend Integration Sections (8b52b844)


## [0.19.0] - 2026-12-24

### 🚀 Features
- feat: enhance vibe CLI to support non-Laravel Next.js App Router projects with proper scaffolding (432effd2)
- feat: enhance SPA navigation with conditional animations and improved page transition handling (5a4dc1db)
- feat: implement conditional animation triggering for SPA navigation events (8d0a75f7)
- feat: add sidebar context and sound engine functionality (6edb5eca)

### 🧰 Maintenance & Documentation
- Add pages documentation and routes for Blade and React (9479b065)


## [0.18.6] - 2026-12-23

### 🚀 Features
- feat: add DemoSourceExtractor for extracting TSX source from React demos (85100dfe)
- feat: enhance modal and sheet components with backdrop animations and improved transition effects (6f136c9c)
- feat: add new demos for Show formatting and Nav minified sheet; enhance modal and dropdown components (25293b82)


## [0.18.5] - 2026-12-23

### 🚀 Features
- feat: add BoundedArrayCache implementation for limited in-memory caching (472f1601)

### 🐛 Bug Fixes
- fix(auth): update icon SVG for passkey and demo button in confirmation page (27dc2ebc)


## [0.18.4] - 2026-12-23

### 🐛 Bug Fixes
- fix(octane): update configuration for vibeui-octane with correct paths and user (4f928551)


## [0.18.3] - 2026-12-23

### 🚀 Features
- feat: integrate Laravel Octane for improved performance and add configuration files (684f5c96)

### 🐛 Bug Fixes
- fix(octane): update PHP command and host configuration in vibeui-octane.conf (8980f071)


## [0.18.2] - 2026-12-23

### 🚀 Features
- feat(sheet): enhance sheet animations and reset behavior (e545fb29)
- feat(motion): add 'wobble' motion preset and corresponding API methods (32a5ee06)

### 🐛 Bug Fixes
- fix: update stepper tab role selector and enhance tests for motion settings (afe2314b)

### 🧰 Maintenance & Documentation
- Add comprehensive tests for documentation navigation and component organization (039ce8c1)


## [0.18.1] - 2026-12-22


## [0.18.0] - 2026-12-22

### 🐛 Bug Fixes
- fix(playground): correct button class bindings for HTML and JS tabs (9c64b8a5)

### 🧰 Maintenance & Documentation
- Add advanced motion patterns, API reference, and playground to documentation (02719551)
- Refactor empty state components to use a unified <vibe:empty> component (40b73f1a)


## [0.17.12] - 2026-12-22

### 🚀 Features
- feat(chat): implement smooth new-message entry animations with reduced-motion support (d5549fcd)


## [0.17.11] - 2026-12-22

### 🚀 Features
- feat(chat): implement dynamic width and margin handling for chat bubbles, removing maxWidth prop (5089693b)


## [0.17.10] - 2026-12-22

### 🚀 Features
- feat(chat): enhance chat bubble and typing components with customizable wrapper classes and improved styling (f6e9f564)

### 🐛 Bug Fixes
- fix(chat): update ChatContent padding to use className for consistent styling (dca5fc73)

### ⚡ Performance & Refactoring
- refactor(chat): remove padding prop and simplify padding logic in Chat components (38d67058)


## [0.17.9] - 2026-12-21

### 🚀 Features
- feat(qrcode): enhance QR code generation with improved UTF-8 encoding and version handling (c78bbad1)


## [0.17.8] - 2026-12-21

### 🚀 Features
- feat(datatable): add support for sticky headers, sticky footers, and pinned columns (e3dd5ec7)

### 🧰 Maintenance & Documentation
- Add tests for Table and DataTable component features including column resizing, row reordering, and density toggling (e6bc3052)


## [0.17.7] - 2026-12-21

### 🚀 Features
- feat(chat): update button styles for improved UI consistency across components (51899e63)
- feat(chat): enhance confirmation dialogs with detailed options and improved UI (2a9a6138)
- feat(chat): add chat confirmation component with multiple scenarios and accessibility features (8cbdef84)
- feat: add chat bubble icon and reply components (9f473444)

### 🐛 Bug Fixes
- fix(chat-bubble): update span width for chat reply styles (227b5099)


## [0.17.6] - 2026-12-18

### 🚀 Features
- feat: add zoom functionality to image lightbox and enhance media download handling (99313a1e)
- feat(slider): add support for custom rounded utility classes in viewport and track (6e425d7f)


## [0.17.5] - 2026-12-16

### 🚀 Features
- feat(sheet): add mobile bottom sheet demo and customizable resize handles (c426cef8)
- feat: Refactor topbar and sidebar components for improved layout and styling (4de6cb5a)


## [0.17.4] - 2026-12-15

### 🚀 Features
- feat: add new form demos and server payload handling in React and Blade documentation (61f6cacb)
- feat: add Vibe sound configuration and sound management system (7d960115)
- feat: implement synthesizer for audio feedback with customizable sound patches (d0a3cbf8)


## [0.17.3] - 2026-12-15

### 🚀 Features
- feat: enhance Skeleton component with loading wrappers and new demos (a8231b56)
- feat: enhance locale switching and internationalization support in React Docs (aa6c3955)


## [0.17.2] - 2026-12-15

### 🚀 Features
- feat: add GitHub Actions workflow for publishing React package to npm (71e95238)


## [0.17.1] - 2026-12-15

### 🚀 Features
- feat: enhance resizable sidebar functionality with snapping behavior (81934d23)
- feat: implement pointer drag-and-drop for DynamicForm rows with visual indicators (8d52c67c)
- feat(toast): add custom action buttons and improve toast functionality (094c605f)

### ⚡ Performance & Refactoring
- refactor(nav): enhance collapsible sections with inert state and smooth transitions (19972574)


## [0.17.0] - 2026-12-14

### 🚀 Features
- feat: update release command and tests for vibeui (76b06f9)
- feat: enhance styling and accessibility in search modal components (5f22dd2)
- feat: add Preview and Seo components with SEO optimizations and accessibility improvements (1b0e706)
- feat: Enhance accessibility and sorting features in tables and grids (5855426)
- feat: Enhance accessibility and functionality in Accordion, Tabs, and Stepper components (8663015)
- feat: enhance accessibility and functionality of alerts, toasts, and shortcuts (d8b124b)
- feat: Enhance accessibility and functionality of dropdowns, modals, and sheets (44868ca)
- feat: Enhance vibe components with improved accessibility and error handling (001077c)
- feat: Enhance Vibe Select and DateTime components with improved accessibility and functionality (3bc236d)
- feat: Enhance input components with improved accessibility, error handling, and animation support (5f959dd)
- feat: enhance textarea and input components with improved styling, accessibility, and functionality (12b69f5)
- feat: Enhance accessibility and functionality across components (d677b92)
- feat: Enhance components with accessibility improvements and new features (e19d474)
- feat: Enhance accessibility and semantics across components (7b6a172)
- feat: enhance SidebarLayout and TopbarLayout with new props and improved styling (6877f7f)
- feat: add floating popover positioning and reset functionality to enhance UI components (7241bad)
- feat(calendar): add context menu for event actions and enhance modal functionality (92f5fd1)
- feat(chat): add chat bubble, date, and typing components with localization support (d7ab815)
- feat: update non-image file tile design for improved layout and accessibility (4074c47)
- feat: enhance file drag-and-drop functionality in textarea component (58fb16a)
- feat(Nav): enhance NavItem component with improved pinning behavior and styling (20760a1)
- feat(alert): enhance confirm dialog with callback chaining and queue management (eaf58c0)
- feat: add new demos for Accordion, Image, Highlight, and Toast components; enhance existing demos for Grid, Dropdown, Pagination, and Textarea components (595c8b0)
- feat: add editable components demo with various use cases and examples (67523a5)
- feat: add Table of Contents component and related hooks for layout management (871e6fe)
- feat(docs): update design system tokens demo with additional tokens and improved layout (bff86e6)
- feat: enhance DocsToc and ReactDocsShell components with improved styling and functionality (a39abc0)
- feat: add new documentation pages for components, foundations, and layout demos (96f967e)
- feat: Enhance layout documentation with source code previews and improve layout demo functionality (9a6dd5b)
- feat: Implement dynamic layout discovery and update layout documentation (5e599ec)
- feat(docs): enhance layout documentation with comprehensive examples and previews (75889fd)
- feat: add choice group components with check-all functionality (715842c)
- feat(docs): introduce comprehensive documentation standard for Vibe UI components (f7f663c)
- feat(toast): add loading state support with progress tracking and update handling (c41d7f9)
- feat: add number formatting and QR code generation utilities (5b042a9)
- feat(docs): add React documentation pages and components (74119e5)
- feat: add Livewire demo sales chart component and related UI elements (221d8dc)

### ⚡ Performance & Refactoring
- refactor: improve layout and styling of quick start steps in documentation (1204182)
- refactor: update button documentation with standardized sections and improved layout (caf065b)

### 🧰 Maintenance & Documentation
- Enhance accessibility and improve component parity in Blade and React (73371a7)
- Enhance accessibility and error handling for choice controls (6e6d94f)
- Refactor Vibe Select and Editable Components (5d918f3)
- Refactor calendar context menu and modal components (2d57f2e)
- Refactor theme handling and initialization script (b8574fe)
- Add documentation for new components: pagination, separator, skeleton, stat, and toc (f0533f4)
- Add feature tests for React DataTable component (58f8fd3)
- Refactor documentation pages for React components (9baef6a)
- Add API reference documentation for Todo component properties (48d3caf)
- Refactor alert component to support ambient glow and bare colored icons; update button styles and improve copy functionality in highlight component; enhance documentation tests for inline prose and API tables. (280462d)
- Refactor Vibe Button Components for Improved Size Handling and Accessibility (3d393a9)
- Add button documentation sections for CRUD actions, groups, states, and links (d4733b5)
- Add Indonesian translations for React overlays documentation and create AI guidelines page (91c689f)
- Refactor React demos to use variant props for components (025a43f)
- Add Vibe UI Keyboard Shortcuts Documentation (a7e86ec)


## [0.16.6] - 2026-12-05

### ⚡ Performance & Refactoring
- refactor: update sidebar component radius variable for improved flexibility (45e4ea1)


## [0.16.5] - 2026-12-04

### 🐛 Bug Fixes
- fix: Update search modal styles and improve accessibility features (3061c9b)

### ⚡ Performance & Refactoring
- refactor: update CSS classes to use vibe prefix for consistency and maintainability (01be4aa)

### 🧰 Maintenance & Documentation
- Refactor Vibe components to apply consistent styling and class names (80671eb)
- Refactor alert and toast session handling to use JSON encoding for flash messages; improve URL validation in auth routes; enhance theme service sanitization; update JavaScript for safe URL handling in select and show components. (7975acc)
- Refactor Vibe components to enhance styling and structure (8884c91)


## [0.16.4] - 2026-12-03

### 🚀 Features
- feat: Enhance auto-scrolling behavior for locked scroll elements in table selection (033152a)

### 🐛 Bug Fixes
- fix: Update class syntax for bulk actions toolbar to improve styling compatibility (9954fdb)
- fix: Correct error class bindings for name and email inputs in edit modal (e8649cd)


## [0.16.3] - 2026-12-03

### 🚀 Features
- feat: Improve checkbox selection handling in DataTable and enhance bulk action styles (ba70d9d)


## [0.16.2] - 2026-12-03

### 🚀 Features
- feat: Enhance sticky header behavior and styles for improved visual consistency (dde545b)
- feat: Add full specification and striped tables with editable columns (82af882)

### 🧰 Maintenance & Documentation
- Enhance table selection and button edit functionality (8d8a208)


## [0.16.1] - 2026-12-03

### 🚀 Features
- feat: Update toast component styles for improved responsiveness and accessibility (af10fc8)


## [0.16.0] - 2026-12-03

### 🚀 Features
- feat: Add audio preloading functionality for alerts and toasts (db1b3ad)
- feat: Enhance alert and datatable components with confirmation dialogs and selection handling (f0db7c9)
- feat: Enhance vibe select component with stub implementation and refactor option rendering (ab4444f)
- feat: Enhance security and validation for editable components (df90f3c)
- feat(slider): enhance slider component with new features and styles (df5595b)
- feat(slider): add new slider component with indicators, items, and navigation controls (9801f04)

### ⚡ Performance & Refactoring
- refactor(slider): update preview descriptions and improve CSS for center alignment (62da75d)
- refactor(slider): enhance hover controls, update indicator positions, and improve overlay behavior (fa0c10d)

### 🧰 Maintenance & Documentation
- Add feature tests for Vibe sound configuration and asset resolution (2ba246b)
- Enhance dropdown and table components with improved accessibility and functionality (598bd32)
- Refactor code structure for improved readability and maintainability (bb215b4)
- Refactor slider and lightbox components for improved styling and functionality (14032ff)


## [0.15.6] - 2026-12-02

### 🧰 Maintenance & Documentation
- chore: remove outdated CLI and theming reference documentation (46094f8)
- Refactor Vibe Grid and Layout Components (7d893e7)


## [0.15.5] - 2026-12-01

### 🚀 Features
- feat(lang): enhance lang file publishing to merge missing keys without overwriting existing translations (58224f8)
- feat(config): implement ConfigMerger to preserve user values while merging defaults (dba2376)

### 🧰 Maintenance & Documentation
- Add tests for Vibe prefixed classes and layout isolation (b236937)


## [0.15.4] - 2026-11-30

### 🚀 Features
- feat(animation, sheet): enhance animation durations and transitions for smoother effects (3f259d7)


## [0.15.3] - 2026-11-30

### 🚀 Features
- feat(sheet, modal): update default animations and enhance animation options (4f2dbd3)
- feat(sheet): add animation support and shake feedback for non-dismissible sheets (d75c5c4)


## [0.15.2] - 2026-11-30

### 🚀 Features
- feat(modal): enhance dialog behavior with improved state management and animation support (6d33b5d)


## [0.15.1] - 2026-11-30

### 🚀 Features
- feat(modal): add Vibe UI native <dialog> modal controller with enhanced interactions and animations (00b7c60)


## [0.15.0] - 2026-11-30

### 🚀 Features
- feat(mcp): introduce Vibe MCP server with JSON-RPC support and CLI integration (1756384)
- feat: enhance keyboard shortcuts and modal interactions (18a3276)
- feat: enhance layout components with bodyClass prop and improve customization (a010983)
- feat: Enhance Vibe components with custom API request attributes (c42ac4b)
- feat: add textarea prompt component with file attachment support and lightbox integration (7845fb1)
- feat: Enhance appearance settings and navigation components (420492c)
- feat: update sidebar header styling for improved visibility and consistency (fa3b747)
- feat: enhance sidebar layout with improved styling and structure, add dialog visibility control (2f38673)
- feat: update sidebar and notification sheet components for improved styling and structure (08fcdf6)

### 🐛 Bug Fixes
- fix: adjust sidebar CSS properties for improved layout consistency (a4d0a27)
- fix: update textarea prompt styles for improved visibility and focus behavior (35978fb)
- fix: add background class to main content in sidebar layout (3819d26)
- fix: correct z-index value for skip to content link in panel and docs layouts (3a10d61)

### 🧰 Maintenance & Documentation
- Add Indonesian typography documentation and UI components (f7e48ad)
- Refactor component tests to use updated attribute syntax (e3f3bac)


## [0.14.0] - 2026-11-28

### 🚀 Features
- feat: add new layout components and topbar menu for documentation (b967dab)
- feat: Add Vibe UI core utilities and components (200b060)
- feat: Update Vibe UI components documentation and guidelines (1196416)
- feat: add login history and security settings pages with corresponding routes and views (57e7f98)

### 🧰 Maintenance & Documentation
- Add Vibe UI skill documentation and CLI references (b8bc281)


## [0.13.1] - 2026-11-27

### 🚀 Features
- feat: enhance AuthCommand to support --skip-existing option and improve file publishing logic (6a347de)


## [0.13.0] - 2026-11-27

### 🚀 Features
- feat: enhance FilePond component with improved error handling and deterministic ID generation (29414ea)

### 🧰 Maintenance & Documentation
- Refactor authentication layouts to remove global theme toggle and language switcher (45d0c7c)
- Add QR Code Login feature with support for multiple drivers (8bed95d)
- Enhance appearance settings and improve theme persistence tests (a06860a)


## [0.12.1] - 2026-11-25

### 🚀 Features
- feat: update vibe editor component to enhance toolbar behavior and lifecycle management (0654584)


## [0.12.0] - 2026-11-24

### 🚀 Features
- feat: enhance sheet component to support overflow behavior when expanded or minified (52aee52)
- feat: enhance toast component tests with additional listener checks and configurations (7ad8e04)
- feat: add vibe editor and highlight components with configuration options (01310c5)


## [0.11.9] - 2026-11-20

### 🚀 Features
- feat: Enhance font selection and loading in appearance settings (e06e2e6)


## [0.11.8] - 2026-11-19

### 🚀 Features
- feat: add vibeSelect and vibeRemoteSelect components for enhanced select functionality (9df858e)


## [0.11.7] - 2026-11-19

### 🚀 Features
- feat: Enhance theme management with dynamic storage modes and user profile updates (278a763)


## [0.11.6] - 2026-11-19


## [0.11.5] - 2026-11-18

### 🚀 Features
- feat: enhance currency input normalization and update documentation for vibe:show compatibility (e13736c)

### 🧰 Maintenance & Documentation
- Refactor Blade components to remove unnecessary @blaze(fold: true) directives and update translations for various UI elements in the Vibe package. Enhance localization support by resolving placeholders and ensuring consistency across language files. Update tests to verify translation keys and ensure synchronization between language files and component outputs. (9fe29fb)


## [0.11.4] - 2026-11-16

### 🧰 Maintenance & Documentation
- Refactor settings views to use uniform column widths and grid layout (f325865)


## [0.11.3] - 2026-11-15

### 🧰 Maintenance & Documentation
- Enhance Alpine.js integration in datatable component and update tests (63ba2cc)


## [0.11.2] - 2026-11-15

### 🧰 Maintenance & Documentation
- Refactor Vibe DataTable integration and improve Alpine.js handling (4abd585)


## [0.11.1] - 2026-11-15

### 🚀 Features
- feat: Enhance button component with vertical stacking, custom icon sizing, and new size options (ad13057)
- feat: Add canvas rendering and skeleton structure to chart component (27a2652)

### 🐛 Bug Fixes
- fix: Simplify data and options handling in chart configuration (4c14522)


## [0.11.0] - 2026-11-14

### 🧰 Maintenance & Documentation
- chore: Update dependencies in composer.lock to latest versions (7ae80f3)


## [0.10.3] - 2026-11-14


## [0.10.2] - 2026-11-14

### 🚀 Features
- feat: Enhance DataTable and DateTime components with Livewire integration (56009e2)

### 🧰 Maintenance & Documentation
- Implement code changes to enhance functionality and improve performance (3fc59ca)


## [0.10.1] - 2026-11-09

### 🚀 Features
- feat(theme): Enhance global theme management with improved storage handling and UI updates (e67dcdd)


## [0.10.0] - 2026-11-09

### 🚀 Features
- feat(theme): Implement dual storage for theme settings with global database and local storage support (566ec28)


## [0.9.4] - 2026-10-30

### ⚡ Performance & Refactoring
- refactor: improve sheet component overflow and transition animations (22621f3)


## [0.9.3] - 2026-10-30

### 🚀 Features
- feat: add form callback scope variables and documentation for \$el, \$vibe, data, and response (c45fa6e)


## [0.9.2] - 2026-10-29

### 🚀 Features
- feat: add task update support and lockable features to todo component (9ac7090)
- feat: add scrollable option to todo group component (d6382e1)

### 🐛 Bug Fixes
- fix: update kanban layout classes for improved height and alignment in todo views (3e4970b)


## [0.9.1] - 2026-10-28

### 🚀 Features
- feat(todo): add customizable item slots, title, and description subcomponents (477bf5e)


## [0.9.0] - 2026-10-28

### 🚀 Features
- feat: add subtasks and advanced features to todo component docs and views (87f34b1)
- feat: add drag handle support and documentation to todo component and tests (da9036a)
- feat: add mobile and touch drag-and-drop support for reordering items (cd395da)
- feat: add configurable drag handle visibility modes for components (3e8d476)
- feat: add todo component with drag-and-drop Kanban board and Livewire support (ef6fec5)


## [0.8.2] - 2026-10-26

### 🚀 Features
- feat: support avatar and icon attributes in remote select component (71c988f)


## [0.8.1] - 2026-10-26

### ⚡ Performance & Refactoring
- refactor: reorganize image components and lightbox assets into dedicated package directories (c56cb46)


## [0.8.0] - 2026-10-23

### 🚀 Features
- feat: add support for alert flash session messages and update documentation (414b5e4)


## [0.7.2] - 2026-10-23

### 🐛 Bug Fixes
- fix: update sheet component overflow states and sidebar z-index classes (556be57)


## [0.7.1] - 2026-10-23

### 🚀 Features
- feat: add stepper component with documentation, views, localization, and route (4db0851)

### ⚡ Performance & Refactoring
- refactor: update vertical stepper documentation preview to use multi-step form panels with localization (fb527d6)
- refactor: refactor stepper component to use centralized dynamic CSS class helper methods (84d691a)


## [0.7.0] - 2026-10-23

### 🚀 Features
- feat: improve tabs component styling, layout support, and attribute bindings (45272c9)

### 🐛 Bug Fixes
- fix: improve tab validation logic and update breadcrumb title bindings in templates (28c966f)

### ⚡ Performance & Refactoring
- refactor: internationalize appearance settings and navigation tab labels with localization support (65f90d6)


## [0.6.8] - 2026-10-23

### 🚀 Features
- feat: support dynamic icons and badges in mobile collapsible tab trigger (1764a37)
- feat: add mobile responsiveness and collapsible mode to tabs component (8f83019)


## [0.6.7] - 2026-10-22

### 🚀 Features
- feat: add controller request testing sections and modals to currency, otp, and phone input documentation (97570a6)
- feat(input): add file input component and documentation (20cea19)

### ⚡ Performance & Refactoring
- refactor: update copy button icons and improve styling in multiple input view (42171d3)


## [0.6.6] - 2026-10-22

### 🚀 Features
- feat: add configurable navigate option for wire:navigate support across components (cd37052)


## [0.6.5] - 2026-10-21

### ⚡ Performance & Refactoring
- refactor: internationalize settings strings and add idle middleware to login history route (4359e47)


## [0.6.4] - 2026-10-21

### 🚀 Features
- feat: enhance login history management with session termination and agent parsing (c8788b6)


## [0.6.3] - 2026-10-20

### 🚀 Features
- feat: add alpine x-model support and dynamic binding to currency and number inputs (ef272c5)

### 🐛 Bug Fixes
- fix: optimize initial value sanitization and handling in currency input component (091d90b)


## [0.6.2] - 2026-10-20

### 🚀 Features
- feat: enhance form local storage persistence for custom select and filepond components (5e7447e)

### 🐛 Bug Fixes
- fix: improve form state synchronization for checkboxes, switches, and radio groups (971d0d6)


## [0.6.1] - 2026-10-20

### 🚀 Features
- feat: add image lightbox component documentation and localization keys (5319322)


## [0.6.0] - 2026-10-19

### 🚀 Features
- feat: add image lightbox component and documentation with alpinejs store and views (332484c)

### ⚡ Performance & Refactoring
- refactor: replace Alpine.js image component logic with high-performance event delegation engine (eae9d44)


## [0.5.7] - 2026-10-19

### 🚀 Features
- feat: add dynamic script loading and Alpine.js re-initialization logic for datatables (521b7e6)
- feat: add input number documentation and search references (0a65ebd)
- feat: add input number component with thousand separator and documentation (da5d5ae)

### 🐛 Bug Fixes
- fix: decode HTML entities in select component labels on both backend and frontend (c52e4da)

### 🧰 Maintenance & Documentation
- test: add localization tests for number input stepper aria-labels and documentation routes (bc77272)


## [0.5.6] - 2026-10-19

### ⚡ Performance & Refactoring
- refactor: update CI workflow branches to development, remove Flux credentials, and disable Vite in test case (8235a09)
- refactor: update table components and tests to use dedicated table design tokens (62327b4)
- refactor: use dataset values and blade json directive in select option component for safe quote handling (2c2f94c)
- refactor: adjust select component sizing classes and add fallback placeholders for date-time component (993624d)


## [0.5.5] - 2026-10-15

### 🐛 Bug Fixes
- fix: update FilePond input naming to clean arrays and sync DOM order with Livewire state (135c285)


## [0.5.4] - 2026-10-15

### 🚀 Features
- feat: internationalize FilePond UI text and add robust error handling for component rendering (b4019d4)

### ⚡ Performance & Refactoring
- refactor: remove outdated comment from filepond add file handler (979e279)


## [0.5.3] - 2026-10-15

### 🐛 Bug Fixes
- fix: handle HTML error responses gracefully in FilePond upload error extraction (1e14594)


## [0.5.2] - 2026-10-15

### 🐛 Bug Fixes
- fix: ensure decorated output and standard OutputStyle for vibe commands when agent interceptors are active (5719bc7)


## [0.5.1] - 2026-10-15

### 🚀 Features
- feat: add comprehensive dashboard charts, widgets, and navigation data enhancements (a12538d)


## [0.5.0] - 2026-10-15

### 🚀 Features
- feat: add table customization options and styling settings for appearance (413cb5c)
- feat: add async loading state and labels to swipe component (15ce6c9)

### 🐛 Bug Fixes
- fix: update button row data attribute handling and JSON parsing in edit view and tests (19843d1)
- fix: configure tailwind-merge to use fallback cache store and add resilience test (064bd89)
- fix: handle empty thousand and decimal separators in currency input and add tests (511d469)

### ⚡ Performance & Refactoring
- refactor: replace addslashes placeholder with Blade @js directive in select and multiple input views (1e96851)
- refactor: update asset publishing logic in ComponentCommand and add feature tests (7ce91bb)
- refactor: improve swipe component value handling with Blade @js and add feature tests (1f862dc)
- refactor: remove size xl attribute from authentication views and stubs (e05c12b)

### 🧰 Maintenance & Documentation
- test: add APP_KEY environment variable to phpunit configuration (5d2a301)
- style: update medium size and padding classes for responsive UI components (20533f3)


## [0.4.2] - 2026-10-03

### 🚀 Features
- feat: add multiple input component with tag support and documentation (250ed86)
- feat: add integer and strip-decimals support with rounding options to currency input component (52264a2)


## [0.4.1] - 2026-10-03

### 🚀 Features
- feat: add code generator input component and documentation (9465fa0)


## [0.4.0] - 2026-10-02

### 🚀 Features
- feat: add internationalization support and language files for swipe component and documentation (737ab47)
- feat: add xs size support to UI components and introduce quantity and swipe components (6c5509b)

### ⚡ Performance & Refactoring
- refactor: update component sizes and styling across auth views and vibe components (4e0c552)


## [0.3.2] - 2026-10-01

### 🧰 Maintenance & Documentation
- style: update button and navigation item sizing classes (594224b)


## [0.3.1] - 2026-10-01

### 🧰 Maintenance & Documentation
- style: update component sizing and text classes for responsive layouts (53f8761)


## [0.3.0] - 2026-10-01

### ⚡ Performance & Refactoring
- refactor: update component hover and background states to use muted colors (3d8a538)


## [0.2.34] - 2026-10-01

### 🚀 Features
- feat: add mobileSize and dismissibleButton support to sheet component with responsive constraints (2b37a33)


## [0.2.33] - 2026-10-01

### 🐛 Bug Fixes
- fix: prevent duplicate parentheses in wire:click expressions for button edit component (d6b3a8b)


## [0.2.32] - 2026-10-01

### 🐛 Bug Fixes
- fix: clear single-page confirmation and route session keys in RequirePasswordConfirmation middleware (c053db9)


## [0.2.31] - 2026-10-01

### 🚀 Features
- feat: add vibe:button.edit component and corresponding documentation (3287889)


## [0.2.30] - 2026-10-01

### 🚀 Features
- feat: add edit button component with translations and feature tests (2770c76)


## [0.2.29] - 2026-10-01

### 🐛 Bug Fixes
- fix: enhance form submission handling and fix password confirmation route matching for parameterized paths (1dba0ea)


## [0.2.28] - 2026-10-01

### 🐛 Bug Fixes
- fix: safely handle null or undefined selectedItems in datatable components using optional chaining (9f7583b)

### ⚡ Performance & Refactoring
- refactor: extract inline outside-click logic into a dedicated handleOutsideClick method (8433875)


## [0.2.27] - 2026-10-01

### 🐛 Bug Fixes
- fix: store URL path in session for password confirmation and prevent sheet closure on overlay clicks (25f245a)


## [0.2.26] - 2026-10-01

### 🚀 Features
- feat: add demo user auto-login middleware and enhance session expiration handling for form confirmations (15ecb1f)
- feat: add passkey verification support for password confirmation flow (ff0be6d)


## [0.2.25] - 2026-10-01

### ⚡ Performance & Refactoring
- refactor: replace inline locale checks with translation keys in filepond controller and search modal (3938ba3)
- refactor: iterate over supported locales array for language switchers (8fc9cdd)


## [0.2.24] - 2026-10-01

### 🚀 Features
- feat: add internationalization support for form error messages and password confirmation (5683c43)
- feat: implement password confirmation modal and HTTP 423 response handling for form component (b1523c8)
- feat: add form submission on enter key and refine validation error and toast handling (8e9ba03)
- feat: add dismissibleButton prop to sheet component and update close button attributes (943563a)
- feat: add dismissibleButton prop to automatically render close buttons in sheet components (aea1fa1)

### 🐛 Bug Fixes
- fix: allow cross-page navigation within password confirmation timeout window (2250ef7)

### ⚡ Performance & Refactoring
- refactor: streamline HTTP error parsing with dictionary lookup and dynamic locale resolution (db09f46)


## [0.2.23] - 2026-10-01

### 🚀 Features
- feat: add clean numeric value mode with hidden input support to phone component (38c737b)


## [0.2.22] - 2026-10-01

### 🐛 Bug Fixes
- fix: capture Alpine proxy in closure to preserve form context during submit callbacks (65e1e40)


## [0.2.21] - 2026-10-01

### 🚀 Features
- feat: add status notifications, error parsing, and post-submit actions to form component (9600a54)


## [0.2.20] - 2026-10-01

### 🐛 Bug Fixes
- fix: improve form handling with CSRF support, method spoofing, and sheet layout styling (6dc62df)


## [0.2.19] - 2026-09-30

### 🚀 Features
- feat: add DemoShowDispatch Livewire component and update sheet component persistence and login redirect (022a664)


## [0.2.18] - 2026-09-30

### 🚀 Features
- feat: add robust target element resolution with retry logic for delayed rendering (dde25fc)

### 🐛 Bug Fixes
- fix: update default post-login redirect path to root (e106ff3)


## [0.2.17] - 2026-09-30

### 🚀 Features
- feat: add teleport support to sheet component and update demo markup with sub-components (d97281e)
- feat: add vibe:show event handler to support Livewire and Alpine integration (e5269a0)


## [0.2.16] - 2026-09-30

### 🚀 Features
- feat: add mobile sidebar backdrop and datatable bulk actions customization support (2496d9d)


## [0.2.15] - 2026-09-30

### ⚡ Performance & Refactoring
- refactor: support flexible argument order in populate function and update blade directives (bdd2f0a)


## [0.2.14] - 2026-09-30

### 🚀 Features
- feat: enhance sheet component with smart overlay defaults and expand documentation for auth and UI features (6dad0cd)


## [0.2.13] - 2026-09-29

### 🚀 Features
- feat: add robust error handling to action callbacks and enhance avatar component with fallback and auto-coloring features (adc293a)


## [0.2.12] - 2026-09-29


## [0.2.11] - 2026-09-28

### ⚡ Performance & Refactoring
- refactor: migrate qrcode script to ES module and dispatch ready event for rendering (f6516ef)


## [0.2.10] - 2026-09-28

### 🚀 Features
- feat: add widescreen and ultrawide screen layout scaling support (dc85997)

### ⚡ Performance & Refactoring
- refactor: update UI layout structures and navigation icons across views and stubs (5285584)

### 🧰 Maintenance & Documentation
- style: remove max-w-7xl from settings container layouts (a528bd9)
- style: update SVG icon paths and stroke attributes across UI components (f1f8737)


## [0.2.9] - 2026-09-28

### 🚀 Features
- feat: add Vibe UI component definitions to VS Code HTML data and snippets (0ee04fd)
- feat: support wire:click without parentheses in delete components (6755cd3)
- feat: add global passkey toggle configuration and conditional UI rendering (f999497)

### 🐛 Bug Fixes
- fix: use substring instead of split for relative path extraction in vite config (95e345d)
- fix: check if prefixes is an array and conditionally log exceptions in debug mode (e222f24)
- fix: use right instead of left positioning for right-positioned sheet component (f66a1fd)

### ⚡ Performance & Refactoring
- refactor: update SVG icons across UI components (b13d689)
- refactor: pass element directly to vibeFetchAndShow to support special characters in button attributes (8a1fb6f)
- refactor: simplify passkeys config logic and format code spacing (4178ff1)
- refactor: remove accent variant from components and documentation (5fbe9a9)

### 🧰 Maintenance & Documentation
- chore: add package description and update livewire dependency constraints (f1ce084)


## [0.2.8] - 2026-09-22

### 🚀 Features
- feat: add show component and data binding engine with views, tests, and documentation (5e2ceff)


## [0.2.7] - 2026-09-21

### 🚀 Features
- feat: add datatable JS component bundle and simple pagination view (cf74af8)
- feat: add feature tests and custom styling support for breadcrumb component (f3a5e9b)


## [0.2.6] - 2026-09-19

### 🚀 Features
- feat: add loading states and text support to button component with tests and translations (3cd21e9)

### ⚡ Performance & Refactoring
- refactor: replace manual loading indicators with :loading attribute on button components in auth views (1783433)


## [0.2.5] - 2026-09-19

### ⚡ Performance & Refactoring
- refactor: dynamically publish stubs from directories in Auth and Layout commands (6ed7567)


## [0.2.4] - 2026-09-18

### 🐛 Bug Fixes
- fix: harden authentication security with 2FA session expiration, TOTP replay protection, and user enumeration prevention (39c6dc6)


## [0.2.3] - 2026-09-18

### 🚀 Features
- feat: add rate limiting and security enhancements to authentication workflows (47524a3)

### ⚡ Performance & Refactoring
- refactor: replace settings template stub with modular Livewire settings components (ea51fa2)
- refactor: improve switch component value handling and update appearance settings UI and theme logic (1dfda34)
- refactor: migrate settings module to Livewire components and add feature tests (38a9468)


## [0.2.2] - 2026-09-17

### 🧰 Maintenance & Documentation
- config: trust all proxies in application bootstrap (4f7737c)


## [0.2.1] - 2026-09-17


## [0.2.0] - 2026-09-16

### 🚀 Features
- feat: add autofill styling and enhance checkbox component state handling and icon transitions (8796072)
- feat: add animations to card alert components across auth views and stubs (49465a6)
- feat: add interactive animations to alert components with styling, tests, and documentation (adcc753)
- feat: add SSR support to tabs and relocate SetLocale middleware to vibe package (1662cfc)

### ⚡ Performance & Refactoring
- refactor: update auth layout views and stubs with seo stack and asset adjustments (3ad9a62)


## [0.1.22] - 2026-09-16

### 🚀 Features
- feat: add passkeys support to authentication scaffolding (a4e1f25)


## [0.1.21] - 2026-09-16

### 🚀 Features
- feat: add idle and qrcode JavaScript assets to installation command (1b840c7)


## [0.1.20] - 2026-09-16

### 🚀 Features
- feat: localize security settings stubs and add auth command tests (b20c6fb)


## [0.1.19] - 2026-09-16

### 🚀 Features
- feat: add settings page stubs, routes, and localized translation files (b235dac)
- feat: add modular authentication language files for English and Indonesian and update stub references (7b4566c)
- feat: require password confirmation for sensitive 2FA actions with configurable options (a2fba0f)
- feat: add two-factor authentication support for user settings, stubs, and localization (444f00d)
- feat: implement comprehensive multi-method two-factor authentication (2FA) support (dc5cd24)
- feat: add QR code display and input components for OTP, phone, and currency (e2b52dc)
- feat: add documentation pages, routes, and sidebar translations for authentication features (5556b42)

### ⚡ Performance & Refactoring
- refactor: migrate settings navigation to vibe components and enhance 2FA secret sanitization (4bf7115)


## [0.1.18] - 2026-09-15

### 🚀 Features
- feat: add English and Indonesian localization files and language switcher component to authentication layouts (0e02dd8)


## [0.1.17] - 2026-09-15

### 🚀 Features
- feat: require email verification for security settings and clean up User model attributes (dcf8c7c)
- feat: add alert card component with documentation and translations (69694cc)

### ⚡ Performance & Refactoring
- refactor: replace inline SVG logos with asset images and update passkey icon paths in auth layouts (cba0680)
- refactor: replace inline alerts with vibe:card.alert components across auth views and stubs (0adb033)


## [0.1.16] - 2026-09-15

### 🚀 Features
- feat: support dynamic URL resolution for idle timeouts and password confirmation redirection (a51af9f)
- feat: add security middleware and account settings views with idle timeout and password confirmation (ab3fa17)


## [0.1.15] - 2026-09-15

### 🚀 Features
- feat: add authentication scaffolding with Livewire and passkeys support (eb1d935)
- feat: add url parameter and dynamic form submission to delete button (6e46f4b)
- feat(filepond): make entire card draggable for reorder, not just grip icon (1e731d3)
- feat(filepond): add drag & drop reorder with FLIP animation, translucent clone, arrow controls, and input order sync (454edbe)
- feat: add remote select component with API integration, controller, routes, and documentation (3298d83)

### 🐛 Bug Fixes
- fix(filepond): fix drag reorder by using pointer events with capture:true + pointer-events:none trick (f89f098)
- fix(filepond): rewrite drag reorder using HTML5 drag API to match dynamic-form.js behavior (9a8b093)

### ⚡ Performance & Refactoring
- refactor: remove custom FilePond CSS styling and theme overrides (a3e1464)

### 🧰 Maintenance & Documentation
- docs: update component properties and documentation layout for form inputs (3b90ad1)


## [0.1.14] - 2026-09-11

### ⚡ Performance & Refactoring
- refactor: enhance FilePond UI with improved progress indicator positioning, status state styling, and robust avatar image preview handling. (ca582d9)


## [0.1.13] - 2026-09-11

### 🧰 Maintenance & Documentation
- chore: remove debug dump from FilepondController request test method (1cb8ea7)


## [0.1.12] - 2026-09-11

### 🚀 Features
- feat: add support for preloaded files and update Filepond backend validation with 50MB limit (48c7294)

### 🐛 Bug Fixes
- fix(filepond): prevent SVG files from freezing during client-side image processing (93d5ea8)


## [0.1.11] - 2026-09-11

### 🐛 Bug Fixes
- fix(ci): trigger GitHub release on production branch push and push tag first (a5bed0e)


## [0.1.10] - 2026-09-11

### 🚀 Features
- feat: add context menu and design system to global search modal with bilingual support (9f40824)


## [0.1.9] - 2026-09-11

### 🧰 Maintenance & Documentation
- ci: add automated GitHub Release workflow on tag push (0a690a3)


## [0.1.8] - 2026-09-11

### 🚀 Features
- feat: add brand logos and update documentation with project overview and feature highlights (ef22008)
- feat: implement context menu component with documentation and multi-language support (e49e92c)
- feat: implement $vibe magic manager for programmatic component control and add feature tests (26c7f63)
- feat: implement Accordion component with sub-components, documentation pages, and language support (97c16ac)

### ⚡ Performance & Refactoring
- refactor: overhaul context delete item component with localized strings, unified JS handlers, and improved variant support (6f938fe)


## [0.1.7] - 2026-09-11

### 🚀 Features
- feat: implement month-only mode and add support for date constraints including min/max range and disabled days of the week (67a18cb)

### ⚡ Performance & Refactoring
- refactor: scope drag handle visibility to group/header to hide drag icons by default (b0d85d3)
- refactor: enhance drag-and-drop interactions by delegating dragging to card headers and ensuring proper event propagation handling (62c9041)


## [0.1.6] - 2026-09-11

### 🚀 Features
- feat: add dynamic command availability check and installation status verification for Vibe CLI (9f14da2)

### ⚡ Performance & Refactoring
- refactor: reorder action options for better visibility in VibeCommand (e53a829)


## [0.1.5] - 2026-09-10

### 🚀 Features
- feat: add skip-npm option to install command, enhance dependency management, and implement dynamic Vite asset registration with feature tests. (9d83fc0)


## [0.1.4] - 2026-09-10

### 🚀 Features
- feat: add Chart.js and FilePond dependencies and implement input validation and reserved path protection for LayoutCommand (f1a75cc)
- feat: add localization publishing and refine asset registration logic in InstallCommand (3b327cc)


## [0.1.3] - 2026-09-10

### 🚀 Features
- feat: improve version detection and automate production branch syncing during release (a844ab1)

### ⚡ Performance & Refactoring
- refactor: update stubs and generator commands to use layout-based wrappers with dynamic SEO and component slots (b1a0031)


## [0.1.2] - 2026-09-10

### 🐛 Bug Fixes
- fix(release): automate subtree split of packages/vibe on git tags for clean composer distribution (583bbc7)

### ⚡ Performance & Refactoring
- refactor: replace tailwind-merge-laravel with tailwind-merge-php and implement custom Blade integration and attribute bag macros (328df9e)

### 🧰 Maintenance & Documentation
- chore: update project configuration and upgrade dependencies to Laravel 13.x (4ec640b)
- chore(release): v0.1.1 (66b1585)


## [0.1.1] - 2026-09-10

### ⚡ Performance & Refactoring
- refactor: replace tailwind-merge-laravel with tailwind-merge-php and implement custom Blade integration and attribute bag macros (328df9e)


## [0.1.0] - 2026-09-10

### 🚀 Features
- feat(release): implement automated versioning, sync command, and subtree split workflow (492179c)
- feat: replace FilePond icons with custom crisp SVGs and enhance action button styling and positioning (fc4cbfb)
- feat: improve accessibility and form handling by adding dynamic aria attributes to range and switch components, abstracting hidden input logic for select, and escaping documentation HTML entities. (87df44b)
- feat: enhance dynamic-form with FilePond naming support, improved request formatting, and expanded UI localization. (de59778)
- feat: implement dynamic form repeater component and improve select component initialization logic (dde5c20)
- feat: increase file upload limit to 50MB and add localized validation error messages (043a3a7)
- feat: force HTTPS for application URLs and upgrade insecure FilePond presign requests (5bcde3c)
- feat: refactor FilePond avatar mode for improved layout, styling, and interactivity (b133a97)
- feat: enable native file input syncing and add multipart file handling to Filepond documentation examples (96a7c0c)
- feat: add FilePond test modal component to documentation for payload inspection (8b461fd)
- feat: add color design system documentation, update sidebar navigation, and adjust table header styles (567fd6d)
- feat: implement grid-list component architecture and refine preview UI styling (02ee0dd)
- feat: implement optional components system and add sidebar-classic stubs for LayoutCommand (fbcf4be)
- feat: implement global search modal with keyboard shortcuts and backend integration (631e317)
- feat: integrate FilePond for file uploads with custom Vibe UI styling, backend models, and validation middleware (6c4f7ce)
- feat: implement settings page with tabbed navigation and remove language switcher from sidebar (0de8687)
- feat: add route for settings documentation page (856ae1b)
- feat: implement responsive grid system with CSS variables and disable interactive features for tablet and mobile devices (fa47a15)
- feat: implement eCommerce dashboard module with dynamic page controller and routing (4c8b237)
- feat: implement Date & Time component and add form submission test sandbox (c004eed)
- feat: automate Vite entry point registration within InstallCommand (ca18f6a)
- feat: implement asynchronous form handling with native Alpine component and improve grid component initialization (9693d25)
- feat: implement custom SPA navigation loading bar and migrate form route to controller (c0b989a)
- feat: add sidebar variant to tabs component and update styling for pill variant (f0753d8)
- feat: add checkbox, radio, switch, range, and textarea components with corresponding documentation and localization. (9e0cc27)
- feat: add sticky scroll behavior to header and implement new classic sidebar layout (f652e6d)
- feat: implement tab component system and clean up state management configuration (0d020b6)
- feat: refactor modal state management to support full persistence and rename remember prop to persist (fbf2320)
- feat: add global view transitions, page entrance animations, and persistent Alpine-based form storage utility (25dfd71)
- feat: add configurable titleTag prop to Grid Card component (ed7e6ff)

### 🐛 Bug Fixes
- fix: improve datatable script loading and initialization for Livewire SPA navigation by moving assets to head and implementing dependency observation. (33d12b9)
- fix: improve Chart.js stability and theme switching with robust error handling and Livewire navigation cleanup (4526cea)
- fix: add defensive lifecycle patches and improved cleanup for Chart.js in SPA environments (6a5f453)

### ⚡ Performance & Refactoring
- refactor: internationalize documentation content and add design system language files (5bc2f09)
- refactor: implement dynamic runtime error handling and reactive state management for Filepond components (d52e675)
- refactor: improve FilePond instance stability with per-instance blob URL tracking, enhanced reactive state management, and robust cleanup during navigation (3aeb01a)
- refactor: improve FilePond integration with Zero FOUC, layout shift prevention, and expanded localization support (bdb7de2)
- refactor: standardize code indentation and formatting across all documentation component files (e922d09)
- refactor: standardize card layout styling and update documentation UI components (f258b57)
- refactor: update sidebar toggle icons and optimize header button visibility states (b116338)
- refactor: localize hardcoded strings and expand language support across UI components (23a6eb8)
- refactor: modularize sidebar components and move optional sheets to dedicated partials for improved layout maintainability. (fb705b4)
- refactor: extract notification sheet to a reusable component and update sidebar layouts (1594d9a)
- refactor: restructure modal, sheet, dropdown, and preview components into modular sub-components (109656e)
- refactor: update component variants to primary and standardize focus ring styling across input, select, and textarea components (ef6744a)
- refactor: migrate component scripts to head and improve Alpine initialization patterns (6fd51ba)
- refactor: remove redundant form banners and cleanup documentation component layouts (9be4d4a)
- refactor: replace raw HTML with Vibe components in datatable bulk actions and demo status labels (5f0244c)
- refactor: improve pagination accessibility and update documentation header hierarchy (bdebb8f)

### 🧰 Maintenance & Documentation
- docs: add section for custom tabs design patterns and examples (c33b76e)

