# `@teknovate/vibeui`

React 19 + TypeScript + Tailwind CSS v4 component suite for **Vite, Next.js, Inertia, and standalone React** applications (zero PHP, Composer, or Livewire dependencies).

## Installation

```bash
npm install @teknovate/vibeui clsx tailwind-merge
npx vibe install
```

Open the interactive Vibe CLI menu (just like `php artisan vibe` in Blade):

```bash
npx vibe
```

## CLI Generators & Commands

```bash
# Auto-configure @teknovate/vibeui/styles.css & audio assets
npx vibe install

# Scaffold a layout wrapper + starter Index page
npx vibe layout admin --style=sidebar

# Scaffold a page inside an existing layout & register its nav item
npx vibe page admin invoices --type=list

# Copy editable Vibe UI TSX source files or stylesheets locally
npx vibe init
npx vibe add button input modal toast chart
npx vibe list
```
