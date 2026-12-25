<?php

namespace App\Support;

class DocsCatalog
{
    /**
     * Ordered flat catalog of documentation pages for navigation parity and Prev/Next links.
     *
     * @return array<int, array{route: string, params?: array<string, mixed>, label_key: string, desc_key?: string, group: string, tag?: string}>
     */
    public static function all(): array
    {
        return self::blade();
    }

    /**
     * Ordered catalog for Laravel Blade documentation (/docs/blade/*).
     *
     * @return array<int, array{route: string, params?: array<string, mixed>, label_key: string, desc_key?: string, group: string, tag?: string}>
     */
    public static function blade(): array
    {
        return [
            // Get Started
            ['route' => 'docs.index', 'label_key' => 'docs/sidebar.nav.docs', 'desc_key' => 'docs/search.menu_items.docs.subtitle', 'group' => 'get_started', 'tag' => 'Overview'],
            ['route' => 'docs.instalation.index', 'label_key' => 'docs/sidebar.nav.instalation', 'desc_key' => 'docs/search.menu_items.instalation.subtitle', 'group' => 'get_started', 'tag' => 'Setup'],
            ['route' => 'docs.directories.index', 'label_key' => 'docs/sidebar.nav.directories', 'desc_key' => 'docs/search.menu_items.directories.subtitle', 'group' => 'get_started', 'tag' => 'Structure'],
            ['route' => 'docs.layouts.index', 'label_key' => 'docs/sidebar.nav.layouts', 'desc_key' => 'docs/search.menu_items.layouts.subtitle', 'group' => 'get_started', 'tag' => 'Shells'],
            ['route' => 'docs.pages.index', 'label_key' => 'docs/sidebar.nav.pages', 'desc_key' => 'docs/search.menu_items.pages.subtitle', 'group' => 'get_started', 'tag' => 'vibe:page'],
            ['route' => 'docs.design-system.index', 'label_key' => 'docs/sidebar.nav.design_system', 'desc_key' => 'docs/search.menu_items.design_system.subtitle', 'group' => 'get_started', 'tag' => 'Colors'],
            ['route' => 'docs.typography.index', 'label_key' => 'docs/sidebar.nav.typography', 'desc_key' => 'docs/search.menu_items.typography.subtitle', 'group' => 'get_started', 'tag' => 'Fonts & Prose'],
            ['route' => 'docs.appearance.index', 'label_key' => 'docs/sidebar.nav.appearance', 'desc_key' => 'docs/search.menu_items.appearance.subtitle', 'group' => 'get_started', 'tag' => 'Theming'],
            ['route' => 'docs.mcp.index', 'label_key' => 'docs/sidebar.nav.mcp', 'desc_key' => 'docs/search.menu_items.mcp.subtitle', 'group' => 'get_started', 'tag' => 'AI / MCP'],
            ['route' => 'docs.shortcut.index', 'label_key' => 'docs/sidebar.nav.shortcut', 'desc_key' => 'docs/search.menu_items.shortcut.subtitle', 'group' => 'get_started', 'tag' => 'shortcut.js'],
            ['route' => 'docs.sound.index', 'label_key' => 'docs/sidebar.nav.sound', 'desc_key' => 'docs/search.menu_items.sound.subtitle', 'group' => 'get_started', 'tag' => 'Web Audio + MP3'],
            ['route' => 'docs.motion.index', 'label_key' => 'docs/sidebar.nav.motion', 'desc_key' => 'docs/search.menu_items.motion.subtitle', 'group' => 'get_started', 'tag' => 'motion.js'],

            // Authentication
            ['route' => 'docs.auth.index', 'label_key' => 'docs/sidebar.nav.auth.overview', 'desc_key' => 'docs/search.menu_items.auth_overview.subtitle', 'group' => 'auth', 'tag' => 'Auth'],
            ['route' => 'docs.auth.installation', 'label_key' => 'docs/sidebar.nav.auth.installation', 'desc_key' => 'docs/search.menu_items.auth_installation.subtitle', 'group' => 'auth', 'tag' => 'CLI'],
            ['route' => 'docs.auth.confirm', 'label_key' => 'docs/sidebar.nav.auth.confirm', 'desc_key' => 'docs/search.menu_items.auth_confirm.subtitle', 'group' => 'auth', 'tag' => 'Sudo'],
            ['route' => 'docs.auth.idle', 'label_key' => 'docs/sidebar.nav.auth.idle', 'desc_key' => 'docs/search.menu_items.auth_idle.subtitle', 'group' => 'auth', 'tag' => 'Lockout'],
            ['route' => 'docs.auth.two-factor', 'label_key' => 'docs/sidebar.nav.auth.two_factor', 'desc_key' => 'docs/search.menu_items.auth_two_factor.subtitle', 'group' => 'auth', 'tag' => '2FA'],
            ['route' => 'docs.auth.passkey', 'label_key' => 'docs/sidebar.nav.auth.passkey', 'desc_key' => 'docs/search.menu_items.auth_passkey.subtitle', 'group' => 'auth', 'tag' => 'WebAuthn'],
            ['route' => 'docs.auth.qr-login', 'label_key' => 'docs/sidebar.nav.auth.qr_login', 'desc_key' => 'docs/search.menu_items.auth_qr_login.subtitle', 'group' => 'auth', 'tag' => 'QR Auth'],

            // Forms & Inputs
            ['route' => 'docs.form.index', 'label_key' => 'docs/sidebar.nav.form', 'desc_key' => 'docs/search.menu_items.form.subtitle', 'group' => 'forms', 'tag' => '<vibe:form>'],
            ['route' => 'docs.input.index', 'label_key' => 'docs/sidebar.nav.input_group.standard', 'desc_key' => 'docs/search.menu_items.input.subtitle', 'group' => 'forms', 'tag' => '<vibe:input>'],
            ['route' => 'docs.input.otp', 'label_key' => 'docs/sidebar.nav.input_group.otp', 'desc_key' => 'docs/search.menu_items.input_otp.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.otp>'],
            ['route' => 'docs.input.currency', 'label_key' => 'docs/sidebar.nav.input_group.currency', 'desc_key' => 'docs/search.menu_items.input_currency.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.currency>'],
            ['route' => 'docs.input.number', 'label_key' => 'docs/sidebar.nav.input_group.number', 'desc_key' => 'docs/search.menu_items.input_number.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.number>'],
            ['route' => 'docs.input.phone', 'label_key' => 'docs/sidebar.nav.input_group.phone', 'desc_key' => 'docs/search.menu_items.input_phone.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.phone>'],
            ['route' => 'docs.input.quantity', 'label_key' => 'docs/sidebar.nav.input_group.quantity', 'desc_key' => 'docs/search.menu_items.input_quantity.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.quantity>'],
            ['route' => 'docs.input.generate', 'label_key' => 'docs/sidebar.nav.input_group.generate', 'desc_key' => 'docs/search.menu_items.input_generate.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.generate>'],
            ['route' => 'docs.input.multiple', 'label_key' => 'docs/sidebar.nav.input_group.multiple', 'desc_key' => 'docs/search.menu_items.input_multiple.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.multiple>'],
            ['route' => 'docs.input.file', 'label_key' => 'docs/sidebar.nav.input_group.file', 'desc_key' => 'docs/search.menu_items.input_file.subtitle', 'group' => 'forms', 'tag' => '<vibe:input.file>'],
            ['route' => 'docs.textarea.index', 'label_key' => 'docs/sidebar.nav.textarea', 'desc_key' => 'docs/search.menu_items.textarea.subtitle', 'group' => 'forms', 'tag' => '<vibe:textarea>'],
            ['route' => 'docs.editor.index', 'label_key' => 'docs/sidebar.nav.editor', 'desc_key' => 'docs/search.menu_items.editor.subtitle', 'group' => 'forms', 'tag' => '<vibe:editor>'],
            ['route' => 'docs.document-editor.index', 'label_key' => 'docs/sidebar.nav.document-editor', 'desc_key' => 'docs/search.menu_items.document-editor.subtitle', 'group' => 'forms', 'tag' => '<vibe:document-editor>'],
            ['route' => 'docs.select.index', 'label_key' => 'docs/sidebar.nav.select', 'desc_key' => 'docs/search.menu_items.select.subtitle', 'group' => 'forms', 'tag' => '<vibe:select>'],
            ['route' => 'docs.checkbox.index', 'label_key' => 'docs/sidebar.nav.checkbox', 'desc_key' => 'docs/search.menu_items.checkbox.subtitle', 'group' => 'forms', 'tag' => '<vibe:checkbox>'],
            ['route' => 'docs.radio.index', 'label_key' => 'docs/sidebar.nav.radio', 'desc_key' => 'docs/search.menu_items.radio.subtitle', 'group' => 'forms', 'tag' => '<vibe:radio>'],
            ['route' => 'docs.switch.index', 'label_key' => 'docs/sidebar.nav.switch', 'desc_key' => 'docs/search.menu_items.switch.subtitle', 'group' => 'forms', 'tag' => '<vibe:switch>'],
            ['route' => 'docs.range.index', 'label_key' => 'docs/sidebar.nav.range', 'desc_key' => 'docs/search.menu_items.range.subtitle', 'group' => 'forms', 'tag' => '<vibe:range>'],
            ['route' => 'docs.date-time.index', 'label_key' => 'docs/sidebar.nav.date-time', 'desc_key' => 'docs/search.menu_items.date_time.subtitle', 'group' => 'forms', 'tag' => '<vibe:date-time>'],
            ['route' => 'docs.dynamic-form.index', 'label_key' => 'docs/sidebar.nav.dynamic-form', 'desc_key' => 'docs/search.menu_items.dynamic_form.subtitle', 'group' => 'forms', 'tag' => '<vibe:dynamic-form>'],
            ['route' => 'docs.filepond.index', 'label_key' => 'docs/sidebar.nav.filepond', 'desc_key' => 'docs/search.menu_items.filepond.subtitle', 'group' => 'forms', 'tag' => '<vibe:filepond>'],
            ['route' => 'docs.editable.index', 'label_key' => 'docs/sidebar.nav.editable', 'desc_key' => 'docs/search.menu_items.editable.subtitle', 'group' => 'forms', 'tag' => '<vibe:editable>'],

            // Actions & UI Primitives
            ['route' => 'docs.button.index', 'label_key' => 'docs/sidebar.nav.button', 'desc_key' => 'docs/search.menu_items.button.subtitle', 'group' => 'actions', 'tag' => '<vibe:button>'],
            ['route' => 'docs.swipe.index', 'label_key' => 'docs/sidebar.nav.swipe', 'desc_key' => 'docs/search.menu_items.swipe.subtitle', 'group' => 'actions', 'tag' => '<vibe:swipe>'],
            ['route' => 'docs.show.index', 'label_key' => 'docs/sidebar.nav.show', 'desc_key' => 'docs/search.menu_items.show.subtitle', 'group' => 'actions', 'tag' => '<vibe:show>'],
            ['route' => 'docs.dropdown.index', 'label_key' => 'docs/sidebar.nav.dropdown', 'desc_key' => 'docs/search.menu_items.dropdown.subtitle', 'group' => 'actions', 'tag' => '<vibe:dropdown>'],
            ['route' => 'docs.context.index', 'label_key' => 'docs/sidebar.nav.context', 'desc_key' => 'docs/search.menu_items.context.subtitle', 'group' => 'actions', 'tag' => '<vibe:context>'],
            ['route' => 'docs.clipboard.index', 'label_key' => 'docs/sidebar.nav.clipboard', 'desc_key' => 'docs/search.menu_items.clipboard.subtitle', 'group' => 'actions', 'tag' => '<vibe:clipboard>'],
            ['route' => 'docs.badge.index', 'label_key' => 'docs/sidebar.nav.badge', 'desc_key' => 'docs/search.menu_items.badge.subtitle', 'group' => 'actions', 'tag' => '<vibe:badge>'],
            ['route' => 'docs.avatar.index', 'label_key' => 'docs/sidebar.nav.avatar', 'desc_key' => 'docs/search.menu_items.avatar.subtitle', 'group' => 'actions', 'tag' => '<vibe:avatar>'],
            ['route' => 'docs.image.index', 'label_key' => 'docs/sidebar.nav.image', 'desc_key' => 'docs/search.menu_items.image.subtitle', 'group' => 'actions', 'tag' => '<vibe:image>'],
            ['route' => 'docs.slider.index', 'label_key' => 'docs/sidebar.nav.slider', 'desc_key' => 'docs/search.menu_items.slider.subtitle', 'group' => 'actions', 'tag' => '<vibe:slider>'],
            ['route' => 'docs.card.index', 'label_key' => 'docs/sidebar.nav.card', 'desc_key' => 'docs/search.menu_items.card.subtitle', 'group' => 'actions', 'tag' => '<vibe:card>'],
            ['route' => 'docs.separator.index', 'label_key' => 'docs/sidebar.nav.separator', 'desc_key' => 'docs/search.menu_items.separator.subtitle', 'group' => 'actions', 'tag' => '<vibe:separator>'],
            ['route' => 'docs.grid-list.index', 'label_key' => 'docs/sidebar.nav.grid-list', 'desc_key' => 'docs/search.menu_items.grid_list.subtitle', 'group' => 'actions', 'tag' => '<vibe:grid-list>'],
            ['route' => 'docs.skeleton.index', 'label_key' => 'docs/sidebar.nav.skeleton', 'desc_key' => 'docs/search.menu_items.skeleton.subtitle', 'group' => 'actions', 'tag' => '<vibe:skeleton>'],
            ['route' => 'docs.empty.index', 'label_key' => 'docs/sidebar.nav.empty', 'desc_key' => 'docs/search.menu_items.empty.subtitle', 'group' => 'actions', 'tag' => '<vibe:empty>'],
            ['route' => 'docs.list.index', 'label_key' => 'docs/sidebar.nav.list', 'desc_key' => 'docs/search.menu_items.list.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:list>'],

            // Navigation, Data & Overlays
            ['route' => 'docs.header.index', 'label_key' => 'docs/sidebar.nav.header', 'desc_key' => 'docs/search.menu_items.header.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:header>'],
            ['route' => 'docs.nav.index', 'label_key' => 'docs/sidebar.nav.nav', 'desc_key' => 'docs/search.menu_items.nav.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:nav>'],
            ['route' => 'docs.breadcrumb.index', 'label_key' => 'docs/sidebar.nav.breadcrumb', 'desc_key' => 'docs/search.menu_items.breadcrumb.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:breadcrumb>'],
            ['route' => 'docs.table.index', 'label_key' => 'docs/sidebar.nav.table', 'desc_key' => 'docs/search.menu_items.table.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:table>'],
            ['route' => 'docs.grid.index', 'label_key' => 'docs/sidebar.nav.grid', 'desc_key' => 'docs/search.menu_items.grid.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:grid>'],
            ['route' => 'docs.datatable.index', 'label_key' => 'docs/sidebar.nav.datatable', 'desc_key' => 'docs/search.menu_items.datatable.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:datatable>'],
            ['route' => 'docs.pagination.index', 'label_key' => 'docs/sidebar.nav.pagination', 'desc_key' => 'docs/search.menu_items.pagination.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:pagination>'],
            ['route' => 'docs.stat.index', 'label_key' => 'docs/sidebar.nav.stat', 'desc_key' => 'docs/search.menu_items.stat.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:stat>'],
            ['route' => 'docs.toc.index', 'label_key' => 'docs/sidebar.nav.toc', 'desc_key' => 'docs/search.menu_items.toc.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:toc>'],
            ['route' => 'docs.modal.index', 'label_key' => 'docs/sidebar.nav.modal', 'desc_key' => 'docs/search.menu_items.modal.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:modal>'],
            ['route' => 'docs.popover.index', 'label_key' => 'docs/sidebar.nav.popover', 'desc_key' => 'docs/search.menu_items.popover.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:popover>'],
            ['route' => 'docs.tooltip.index', 'label_key' => 'docs/sidebar.nav.tooltip', 'desc_key' => 'docs/search.menu_items.tooltip.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:tooltip>'],
            ['route' => 'docs.sheet.index', 'label_key' => 'docs/sidebar.nav.sheet', 'desc_key' => 'docs/search.menu_items.sheet.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:sheet>'],
            ['route' => 'docs.tabs.index', 'label_key' => 'docs/sidebar.nav.tabs', 'desc_key' => 'docs/search.menu_items.tabs.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:tabs>'],
            ['route' => 'docs.accordion.index', 'label_key' => 'docs/sidebar.nav.accordion', 'desc_key' => 'docs/search.menu_items.accordion.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:accordion>'],
            ['route' => 'docs.stepper.index', 'label_key' => 'docs/sidebar.nav.stepper', 'desc_key' => 'docs/search.menu_items.stepper.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:stepper>'],
            ['route' => 'docs.alert.index', 'label_key' => 'docs/sidebar.nav.alert', 'desc_key' => 'docs/search.menu_items.alert.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:alert>'],
            ['route' => 'docs.toast.index', 'label_key' => 'docs/sidebar.nav.toast', 'desc_key' => 'docs/search.menu_items.toast.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:toast>'],
            ['route' => 'docs.highlight.index', 'label_key' => 'docs/sidebar.nav.highlight', 'desc_key' => 'docs/search.menu_items.highlight.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:highlight>'],
            ['route' => 'docs.todo.index', 'label_key' => 'docs/sidebar.nav.todo', 'desc_key' => 'docs/search.menu_items.todo.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:todo>'],
            ['route' => 'docs.calendar.index', 'label_key' => 'docs/sidebar.nav.calendar', 'desc_key' => 'docs/search.menu_items.calendar.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:calendar>'],
            ['route' => 'docs.chat.index', 'label_key' => 'docs/sidebar.nav.chat', 'desc_key' => 'docs/search.menu_items.chat.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:chat>'],
            ['route' => 'docs.display.qrcode', 'label_key' => 'docs/sidebar.nav.display.qrcode', 'desc_key' => 'docs/search.menu_items.qrcode.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:display.qrcode>'],
            ['route' => 'docs.chart.index', 'label_key' => 'docs/sidebar.nav.chart', 'desc_key' => 'docs/search.menu_items.chart.subtitle', 'group' => 'data_nav', 'tag' => '<vibe:chart>'],
        ];
    }

    /**
     * Ordered catalog for React + TypeScript documentation (/docs/react/*) excluding Livewire-only features.
     *
     * @return array<int, array{route: string, params?: array<string, mixed>, label_key: string, desc_key?: string, group: string, tag?: string}>
     */
    public static function react(): array
    {
        return [
            // Get Started (React)
            ['route' => 'docs.react.index', 'label_key' => 'docs/react.nav.overview', 'desc_key' => 'docs/react.search.overview', 'group' => 'get_started', 'tag' => 'React 19'],
            ['route' => 'docs.react.installation', 'label_key' => 'docs/react.nav.installation', 'desc_key' => 'docs/react.search.installation', 'group' => 'get_started', 'tag' => 'npm / npx'],
            ['route' => 'docs.react.directories', 'label_key' => 'docs/react.nav.directories', 'desc_key' => 'docs/react.search.directories', 'group' => 'get_started', 'tag' => 'Structure'],
            ['route' => 'docs.react.layouts', 'label_key' => 'docs/react.nav.layouts', 'desc_key' => 'docs/react.search.layouts', 'group' => 'get_started', 'tag' => 'Sidebar / Topbar'],
            ['route' => 'docs.react.pages', 'label_key' => 'docs/react.nav.pages', 'desc_key' => 'docs/react.search.pages', 'group' => 'get_started', 'tag' => 'Pages & Routing'],
            ['route' => 'docs.react.design_system', 'label_key' => 'docs/react.nav.design_system', 'desc_key' => 'docs/react.search.design_system', 'group' => 'get_started', 'tag' => 'Colors'],
            ['route' => 'docs.react.typography', 'label_key' => 'docs/react.nav.typography', 'desc_key' => 'docs/react.search.typography', 'group' => 'get_started', 'tag' => '.vibe-prose'],
            ['route' => 'docs.react.theming', 'label_key' => 'docs/react.nav.theming', 'desc_key' => 'docs/react.search.theming', 'group' => 'get_started', 'tag' => 'useVibeTheme'],
            ['route' => 'docs.react.ai', 'label_key' => 'docs/react.nav.ai', 'desc_key' => 'docs/react.search.ai', 'group' => 'get_started', 'tag' => 'AI / Skills'],
            ['route' => 'docs.react.shortcut', 'label_key' => 'docs/react.nav.shortcut', 'desc_key' => 'docs/react.search.shortcut', 'group' => 'get_started', 'tag' => 'useVibeShortcut'],
            ['route' => 'docs.react.sound', 'label_key' => 'docs/react.nav.sound', 'desc_key' => 'docs/react.search.sound', 'group' => 'get_started', 'tag' => 'playAudioFeedback'],
            ['route' => 'docs.react.motion', 'label_key' => 'docs/react.nav.motion', 'desc_key' => 'docs/react.search.motion', 'group' => 'get_started', 'tag' => 'VibeMotion'],

            // Forms & Controls
            ['route' => 'docs.react.form', 'label_key' => 'docs/react.nav.form', 'desc_key' => 'docs/react.search.form', 'group' => 'forms', 'tag' => '<VibeForm>'],
            ['route' => 'docs.react.input.index', 'label_key' => 'docs/react.nav.input', 'desc_key' => 'docs/react.search.input', 'group' => 'forms', 'tag' => '<Input>'],
            ['route' => 'docs.react.input.otp', 'label_key' => 'docs/react.nav.input-otp', 'desc_key' => 'docs/react.search.input-otp', 'group' => 'forms', 'tag' => '<InputOtp>'],
            ['route' => 'docs.react.input.currency', 'label_key' => 'docs/react.nav.input-currency', 'desc_key' => 'docs/react.search.input-currency', 'group' => 'forms', 'tag' => '<InputCurrency>'],
            ['route' => 'docs.react.input.number', 'label_key' => 'docs/react.nav.input-number', 'desc_key' => 'docs/react.search.input-number', 'group' => 'forms', 'tag' => '<InputNumber>'],
            ['route' => 'docs.react.input.phone', 'label_key' => 'docs/react.nav.input-phone', 'desc_key' => 'docs/react.search.input-phone', 'group' => 'forms', 'tag' => '<InputPhone>'],
            ['route' => 'docs.react.input.quantity', 'label_key' => 'docs/react.nav.input-quantity', 'desc_key' => 'docs/react.search.input-quantity', 'group' => 'forms', 'tag' => '<InputQuantity>'],
            ['route' => 'docs.react.input.generate', 'label_key' => 'docs/react.nav.input-generate', 'desc_key' => 'docs/react.search.input-generate', 'group' => 'forms', 'tag' => '<InputGenerate>'],
            ['route' => 'docs.react.input.multiple', 'label_key' => 'docs/react.nav.input-multiple', 'desc_key' => 'docs/react.search.input-multiple', 'group' => 'forms', 'tag' => '<InputMultiple>'],
            ['route' => 'docs.react.input.file', 'label_key' => 'docs/react.nav.input-file', 'desc_key' => 'docs/react.search.input-file', 'group' => 'forms', 'tag' => '<InputFile>'],
            ['route' => 'docs.react.textarea.index', 'label_key' => 'docs/react.nav.textarea', 'desc_key' => 'docs/react.search.textarea', 'group' => 'forms', 'tag' => '<Textarea>'],
            ['route' => 'docs.react.select.index', 'label_key' => 'docs/react.nav.select', 'desc_key' => 'docs/react.search.select', 'group' => 'forms', 'tag' => '<Select>'],
            ['route' => 'docs.react.checkbox.index', 'label_key' => 'docs/react.nav.checkbox', 'desc_key' => 'docs/react.search.checkbox', 'group' => 'forms', 'tag' => '<Checkbox>'],
            ['route' => 'docs.react.radio.index', 'label_key' => 'docs/react.nav.radio', 'desc_key' => 'docs/react.search.radio', 'group' => 'forms', 'tag' => '<RadioGroup>'],
            ['route' => 'docs.react.switch.index', 'label_key' => 'docs/react.nav.switch', 'desc_key' => 'docs/react.search.switch', 'group' => 'forms', 'tag' => '<Switch>'],
            ['route' => 'docs.react.range.index', 'label_key' => 'docs/react.nav.range', 'desc_key' => 'docs/react.search.range', 'group' => 'forms', 'tag' => '<Range>'],
            ['route' => 'docs.react.date-time.index', 'label_key' => 'docs/react.nav.date-time', 'desc_key' => 'docs/react.search.date-time', 'group' => 'forms', 'tag' => '<DateTime>'],
            ['route' => 'docs.react.dynamic-form.index', 'label_key' => 'docs/react.nav.dynamic-form', 'desc_key' => 'docs/react.search.dynamic-form', 'group' => 'forms', 'tag' => '<DynamicForm>'],
            ['route' => 'docs.react.editable.index', 'label_key' => 'docs/react.nav.editable', 'desc_key' => 'docs/react.search.editable', 'group' => 'forms', 'tag' => '<Editable>'],

            // Components (matching ReactDocsPayload::navigation() exact sequence)
            ['route' => 'docs.react.button.index', 'label_key' => 'docs/react.nav.button', 'desc_key' => 'docs/react.search.button', 'group' => 'actions', 'tag' => '<Button>'],
            ['route' => 'docs.react.swipe.index', 'label_key' => 'docs/react.nav.swipe', 'desc_key' => 'docs/react.search.swipe', 'group' => 'actions', 'tag' => '<Swipe>'],
            ['route' => 'docs.react.show.index', 'label_key' => 'docs/react.nav.show', 'desc_key' => 'docs/react.search.show', 'group' => 'data_nav', 'tag' => '<ShowModal>'],
            ['route' => 'docs.react.dropdown.index', 'label_key' => 'docs/react.nav.dropdown', 'desc_key' => 'docs/react.search.dropdown', 'group' => 'data_nav', 'tag' => '<Dropdown>'],
            ['route' => 'docs.react.popover.index', 'label_key' => 'docs/react.nav.popover', 'desc_key' => 'docs/react.search.popover', 'group' => 'data_nav', 'tag' => '<Popover>'],
            ['route' => 'docs.react.tooltip.index', 'label_key' => 'docs/react.nav.tooltip', 'desc_key' => 'docs/react.search.tooltip', 'group' => 'data_nav', 'tag' => '<Tooltip>'],
            ['route' => 'docs.react.context.index', 'label_key' => 'docs/react.nav.context', 'desc_key' => 'docs/react.search.context', 'group' => 'data_nav', 'tag' => '<ContextMenu>'],
            ['route' => 'docs.react.badge.index', 'label_key' => 'docs/react.nav.badge', 'desc_key' => 'docs/react.search.badge', 'group' => 'actions', 'tag' => '<Badge>'],
            ['route' => 'docs.react.avatar.index', 'label_key' => 'docs/react.nav.avatar', 'desc_key' => 'docs/react.search.avatar', 'group' => 'actions', 'tag' => '<Avatar>'],
            ['route' => 'docs.react.image.index', 'label_key' => 'docs/react.nav.image', 'desc_key' => 'docs/react.search.image', 'group' => 'data_nav', 'tag' => '<VibeImage>'],
            ['route' => 'docs.react.slider.index', 'label_key' => 'docs/react.nav.slider', 'desc_key' => 'docs/react.search.slider', 'group' => 'data_nav', 'tag' => '<Slider>'],
            ['route' => 'docs.react.card.index', 'label_key' => 'docs/react.nav.card', 'desc_key' => 'docs/react.search.card', 'group' => 'actions', 'tag' => '<Card>'],
            ['route' => 'docs.react.separator.index', 'label_key' => 'docs/react.nav.separator', 'desc_key' => 'docs/react.search.separator', 'group' => 'actions', 'tag' => '<Separator>'],
            ['route' => 'docs.react.grid-list.index', 'label_key' => 'docs/react.nav.grid-list', 'desc_key' => 'docs/react.search.grid-list', 'group' => 'actions', 'tag' => '<GridList>'],
            ['route' => 'docs.react.skeleton.index', 'label_key' => 'docs/react.nav.skeleton', 'desc_key' => 'docs/react.search.skeleton', 'group' => 'actions', 'tag' => '<Skeleton>'],
            ['route' => 'docs.react.empty.index', 'label_key' => 'docs/react.nav.empty', 'desc_key' => 'docs/react.search.empty', 'group' => 'actions', 'tag' => '<Empty>'],
            ['route' => 'docs.react.list.index', 'label_key' => 'docs/react.nav.list', 'desc_key' => 'docs/react.search.list', 'group' => 'data_nav', 'tag' => '<List>'],
            ['route' => 'docs.react.header.index', 'label_key' => 'docs/react.nav.header', 'desc_key' => 'docs/react.search.header', 'group' => 'actions', 'tag' => '<Header>'],
            ['route' => 'docs.react.nav.index', 'label_key' => 'docs/react.nav.nav', 'desc_key' => 'docs/react.search.nav', 'group' => 'actions', 'tag' => '<Nav>'],
            ['route' => 'docs.react.breadcrumb.index', 'label_key' => 'docs/react.nav.breadcrumb', 'desc_key' => 'docs/react.search.breadcrumb', 'group' => 'actions', 'tag' => '<Breadcrumb>'],
            ['route' => 'docs.react.table.index', 'label_key' => 'docs/react.nav.table', 'desc_key' => 'docs/react.search.table', 'group' => 'data_nav', 'tag' => '<Table>'],
            ['route' => 'docs.react.datatable.index', 'label_key' => 'docs/react.nav.datatable', 'desc_key' => 'docs/react.search.datatable', 'group' => 'data_nav', 'tag' => '<DataTable>'],
            ['route' => 'docs.react.pagination.index', 'label_key' => 'docs/react.nav.pagination', 'desc_key' => 'docs/react.search.pagination', 'group' => 'data_nav', 'tag' => '<Pagination>'],
            ['route' => 'docs.react.stat.index', 'label_key' => 'docs/react.nav.stat', 'desc_key' => 'docs/react.search.stat', 'group' => 'data_nav', 'tag' => '<Stat>'],
            ['route' => 'docs.react.toc.index', 'label_key' => 'docs/react.nav.toc', 'desc_key' => 'docs/react.search.toc', 'group' => 'data_nav', 'tag' => '<Toc>'],
            ['route' => 'docs.react.grid.index', 'label_key' => 'docs/react.nav.grid', 'desc_key' => 'docs/react.search.grid', 'group' => 'actions', 'tag' => '<Grid>'],
            ['route' => 'docs.react.alert.index', 'label_key' => 'docs/react.nav.alert', 'desc_key' => 'docs/react.search.alert', 'group' => 'data_nav', 'tag' => '<AlertProvider>'],
            ['route' => 'docs.react.toast.index', 'label_key' => 'docs/react.nav.toast', 'desc_key' => 'docs/react.search.toast', 'group' => 'data_nav', 'tag' => '<ToastProvider>'],
            ['route' => 'docs.react.modal.index', 'label_key' => 'docs/react.nav.modal', 'desc_key' => 'docs/react.search.modal', 'group' => 'data_nav', 'tag' => '<Modal>'],
            ['route' => 'docs.react.sheet.index', 'label_key' => 'docs/react.nav.sheet', 'desc_key' => 'docs/react.search.sheet', 'group' => 'data_nav', 'tag' => '<Sheet>'],
            ['route' => 'docs.react.tabs.index', 'label_key' => 'docs/react.nav.tabs', 'desc_key' => 'docs/react.search.tabs', 'group' => 'data_nav', 'tag' => '<Tabs>'],
            ['route' => 'docs.react.accordion.index', 'label_key' => 'docs/react.nav.accordion', 'desc_key' => 'docs/react.search.accordion', 'group' => 'data_nav', 'tag' => '<Accordion>'],
            ['route' => 'docs.react.stepper.index', 'label_key' => 'docs/react.nav.stepper', 'desc_key' => 'docs/react.search.stepper', 'group' => 'data_nav', 'tag' => '<Stepper>'],
            ['route' => 'docs.react.todo.index', 'label_key' => 'docs/react.nav.todo', 'desc_key' => 'docs/react.search.todo', 'group' => 'data_nav', 'tag' => '<Todo>'],
            ['route' => 'docs.react.calendar.index', 'label_key' => 'docs/react.nav.calendar', 'desc_key' => 'docs/react.search.calendar', 'group' => 'data_nav', 'tag' => '<Calendar>'],
            ['route' => 'docs.react.chat.index', 'label_key' => 'docs/react.nav.chat', 'desc_key' => 'docs/react.search.chat', 'group' => 'data_nav', 'tag' => '<Chat>'],
            ['route' => 'docs.react.highlight.index', 'label_key' => 'docs/react.nav.highlight', 'desc_key' => 'docs/react.search.highlight', 'group' => 'data_nav', 'tag' => '<Highlight>'],
            ['route' => 'docs.react.clipboard.index', 'label_key' => 'docs/react.nav.clipboard', 'desc_key' => 'docs/react.search.clipboard', 'group' => 'actions', 'tag' => '<Clipboard>'],
            ['route' => 'docs.react.display.qrcode', 'label_key' => 'docs/react.nav.qrcode', 'desc_key' => 'docs/react.search.qrcode', 'group' => 'data_nav', 'tag' => '<QrCode>'],
            ['route' => 'docs.react.chart.index', 'label_key' => 'docs/react.nav.chart', 'desc_key' => 'docs/react.search.chart', 'group' => 'data_nav', 'tag' => '<VibeChart>'],
            ['route' => 'docs.react.document-editor.index', 'label_key' => 'docs/react.nav.document-editor', 'desc_key' => 'docs/react.search.document-editor', 'group' => 'data_nav', 'tag' => '<DocumentEditor>'],
        ];
    }

    /**
     * Backward-compatible alias for blade().
     *
     * @return array<int, array{route: string, params?: array<string, mixed>, label_key: string, desc_key?: string, group: string, tag?: string}>
     */
    public static function livewire(): array
    {
        return self::blade();
    }

    /**
     * Resolve catalog list for a given stack ('blade' or 'react').
     *
     * @return array<int, array{route: string, params?: array<string, mixed>, label_key: string, desc_key?: string, group: string, tag?: string}>
     */
    public static function forStack(string $stack = 'blade'): array
    {
        return $stack === 'react' ? self::react() : self::blade();
    }

    /**
     * Resolve previous and next documentation items relative to the current route name.
     *
     * @return array{prev: ?array<string, mixed>, next: ?array<string, mixed>}
     */
    public static function adjacent(?string $routeName = null): array
    {
        $resolvedRoute = $routeName ?: request()->route()?->getName();
        $items = str_starts_with((string) $resolvedRoute, 'docs.react.') ? self::react() : self::blade();

        $aliases = [
            'docs.highlightjs.index' => 'docs.highlight.index',
            'docs.display.index' => 'docs.display.qrcode',
        ];
        $resolvedRoute = $aliases[$resolvedRoute] ?? $resolvedRoute;

        $index = null;
        foreach ($items as $i => $item) {
            if ($item['route'] === $resolvedRoute) {
                $index = $i;
                break;
            }
        }

        if ($index === null) {
            return ['prev' => null, 'next' => null];
        }

        return [
            'prev' => $index > 0 ? $items[$index - 1] : null,
            'next' => $index < count($items) - 1 ? $items[$index + 1] : null,
        ];
    }

    /**
     * Group documentation pages by section category for landing & index catalogs.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function grouped(string $stack = 'blade'): array
    {
        $groups = [];
        foreach (self::forStack($stack) as $item) {
            $groups[$item['group']][] = $item;
        }

        return $groups;
    }
}
