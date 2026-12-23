<x-[path].layouts.[style]>
    <vibe:seo :title="__('vibe/settings.title')" :description="__('vibe/settings.subtitle')" :breadcrumbs="[
        ['name' => __('vibe/settings.breadcrumb.home'), 'url' => '/'],
        ['name' => __('vibe/settings.breadcrumb.pages'), 'url' => '#'],
        ['name' => __('vibe/settings.breadcrumb.settings'), 'url' => route('[path].settings.account')],
        ['name' => __('vibe/settings.tabs.appearance.label'), 'url' => route('[path].settings.appearance')],
    ]" />

    <div class="mx-auto w-full space-y-6">
        <vibe:breadcrumb :title="__('vibe/settings.title')">
            <vibe:breadcrumb.item href="{{ route('[path].index') }}">{{ __('vibe/settings.breadcrumb.home') }}</vibe:breadcrumb.item>
            <vibe:breadcrumb.item>{{ __('vibe/settings.breadcrumb.pages') }}</vibe:breadcrumb.item>
            <vibe:breadcrumb.item href="{{ route('[path].settings.account') }}">{{ __('vibe/settings.breadcrumb.settings') }}</vibe:breadcrumb.item>
            <vibe:breadcrumb.item active>{{ __('vibe/settings.tabs.appearance.label') }}</vibe:breadcrumb.item>
        </vibe:breadcrumb>

        <vibe:card class="p-0 overflow-clip">
            <vibe:tabs selected="appearance" variant="sidebar" class="md:min-h-155">
                @include('[path].settings.tabs', ['active' => 'appearance'])

                <div class="flex-1 min-w-0 p-4 sm:p-6 space-y-8"
                    x-data="Object.assign(appearanceController(), {
                        styleNames: @js(__('vibe/settings.appearance.style_names')),
                        radiiLabels: @js(__('vibe/settings.appearance.radii_labels')),
                        surfacePresetsI18n: @js(__('vibe/settings.appearance.surface_presets')),
                        semanticPresetsI18n: @js(__('vibe/settings.appearance.semantic_presets')),
                        chartPresetsI18n: @js(__('vibe/settings.appearance.chart_presets')),
                        fontsI18n: @js(__('vibe/settings.appearance.fonts_desc')),
                        motionPresetsI18n: @js(__('vibe/settings.appearance.motion_presets')),
                        themeAnimationsI18n: @js(__('vibe/settings.appearance.theme_animations')),
                        storageModesI18n: @js(__('vibe/settings.appearance.storage_modes')),
                        appearanceTabs: @js(__('vibe/settings.appearance.tabs')),
                        i18n: @js(__('vibe/settings.appearance.toasts')),
                        surfaceFieldDefs: [
                            { base: 'surfaceCustomBg', token: '--background', label: @js(__('vibe/settings.appearance.page_bg')) },
                            { base: 'surfaceCustomFg', token: '--foreground', label: @js(__('vibe/settings.appearance.page_fg')) },
                            { base: 'surfaceCustomCard', token: '--card', label: @js(__('vibe/settings.appearance.card_bg')) },
                            { base: 'surfaceCustomCardFg', token: '--card-foreground', label: @js(__('vibe/settings.appearance.card_fg')) },
                            { base: 'surfaceCustomSecondary', token: '--secondary', label: @js(__('vibe/settings.appearance.secondary_bg')) },
                            { base: 'surfaceCustomSecondaryFg', token: '--secondary-foreground', label: @js(__('vibe/settings.appearance.secondary_fg')) },
                            { base: 'surfaceCustomMuted', token: '--muted', label: @js(__('vibe/settings.appearance.muted_bg')) },
                            { base: 'surfaceCustomMutedFg', token: '--muted-foreground', label: @js(__('vibe/settings.appearance.muted_fg')) },
                        ],
                        surfaceOverlayFieldDefs: [
                            { base: 'surfaceCustomPopoverFg', token: '--popover-foreground', label: @js(__('vibe/settings.appearance.popover_fg')) },
                            { base: 'surfaceCustomContainerFg', token: '--container-foreground', label: @js(__('vibe/settings.appearance.container_fg')) },
                        ],
                        semanticFieldDefs: [
                            { prop: 'semanticCustomSuccess', token: '--success', label: @js(__('vibe/settings.appearance.status_success_bg')) },
                            { prop: 'semanticCustomSuccessFg', token: '--success-foreground', label: @js(__('vibe/settings.appearance.status_success_fg')) },
                            { prop: 'semanticCustomWarning', token: '--warning', label: @js(__('vibe/settings.appearance.status_warning_bg')) },
                            { prop: 'semanticCustomWarningFg', token: '--warning-foreground', label: @js(__('vibe/settings.appearance.status_warning_fg')) },
                            { prop: 'semanticCustomDestructive', token: '--destructive', label: @js(__('vibe/settings.appearance.status_destructive_bg')) },
                            { prop: 'semanticCustomDestructiveFg', token: '--destructive-foreground', label: @js(__('vibe/settings.appearance.status_destructive_fg')) },
                            { prop: 'semanticCustomInfo', token: '--info', label: @js(__('vibe/settings.appearance.status_info_bg')) },
                            { prop: 'semanticCustomInfoFg', token: '--info-foreground', label: @js(__('vibe/settings.appearance.status_info_fg')) },
                        ],
                    })"
                    x-init="init()"
                >
                    {{-- Header with Status --}}
                    <div class="pb-4 border-border/50 border-b space-y-4">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="font-bold text-foreground text-lg sm:text-xl">{{ __('vibe/settings.appearance.header_title') ?? 'Appearance & Theme Tokens' }}</h2>
                                <vibe:badge variant="success" class="rounded-full" dot dotPulse>
                                    {{ __('vibe/settings.appearance.live_engine') }}
                                </vibe:badge>
                                <template x-if="storageMode === 'global_only'">
                                    <vibe:badge variant="primary" class="rounded-full">
                                        {{ __('vibe/settings.appearance.global_db_badge') }}
                                    </vibe:badge>
                                </template>
                                <template x-if="storageMode === 'local_only'">
                                    <vibe:badge variant="secondary" class="rounded-full">
                                        {{ __('vibe/settings.appearance.local_only_badge') }}
                                    </vibe:badge>
                                </template>
                                <template x-if="isSavingGlobal">
                                    <vibe:badge variant="secondary" class="rounded-full">
                                        {{ __('vibe/settings.appearance.saving_badge') }}
                                    </vibe:badge>
                                </template>
                            </div>
                            <p class="mt-1 text-muted-foreground text-sm leading-relaxed">
                                {{ __('vibe/settings.appearance.header_desc') }}
                            </p>
                        </div>

                        {{-- Read-only Global Enforcement Notice --}}
                        <div x-show="isReadOnlyGlobal" x-cloak class="rounded-lg border border-warning/40 bg-warning/10 px-3.5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-0.5 text-sm">
                                <div class="font-semibold text-foreground">{{ __('vibe/settings.appearance.read_only_banner_title') }}</div>
                                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('vibe/settings.appearance.read_only_banner_desc') }}</p>
                            </div>
                            @if (Route::has('dev.login.demo'))
                                <form method="POST" action="{{ route('dev.login.demo') }}" class="shrink-0">
                                    @csrf
                                    <vibe:button type="submit" variant="secondary">
                                        {{ __('vibe/settings.appearance.read_only_sign_in_demo') }}
                                    </vibe:button>
                                </form>
                            @elseif (Route::has('login'))
                                <vibe:button :href="route('login')" variant="secondary" class="shrink-0">
                                    {{ __('vibe/settings.appearance.read_only_sign_in') }}
                                </vibe:button>
                            @endif
                        </div>

                        {{-- Global Lock & Updated At Banner --}}
                        <div x-show="storageMode !== 'local_only' && canManageGlobal" x-cloak class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2.5 border-t border-border/40 text-sm">
                            <vibe:checkbox
                                name="is_global_locked"
                                x-model="isGlobalLocked"
                                @change="saveGlobalSettings(true)"
                                :label="__('vibe/settings.appearance.lock_all_users')"
                            />
                            <div x-show="globalUpdatedAt" class="text-xs text-muted-foreground">
                                {{ __('vibe/settings.appearance.last_saved_prefix') }} <strong class="text-foreground" x-text="new Date(globalUpdatedAt).toLocaleString()"></strong> (<span x-text="globalUpdatedBy || @js(__('vibe/settings.appearance.admin_fallback'))"></span>)
                            </div>
                        </div>
                    </div>

                    {{-- Appearance Sub-Navigation Tabs --}}
                    <div class="sticky top-(--docs-subtabs-top,0px) z-20 bg-card border-b border-border/80 -mx-4 px-4 sm:-mx-6 sm:px-6 pt-1">
                        <div
                            role="tablist"
                            aria-label="{{ __('vibe/settings.appearance.section_tabs_label') }}"
                            class="flex items-center gap-1 overflow-x-auto scrollbar-none [&::-webkit-scrollbar]:hidden whitespace-nowrap -mb-px"
                        >
                            <template x-for="tabId in appearanceTabOrder" :key="tabId">
                                <button
                                    type="button"
                                    role="tab"
                                    :id="'appearance-tab-' + tabId"
                                    :aria-selected="(appearanceTab === tabId).toString()"
                                    :aria-controls="'appearance-panel-' + tabId"
                                    :tabindex="appearanceTab === tabId ? 0 : -1"
                                    @click="selectAppearanceTab(tabId)"
                                    @keydown="onAppearanceTabKeydown($event)"
                                    class="shrink-0 inline-flex items-center gap-2 px-4 py-3 text-sm border-b-2 rounded-t-lg transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :class="appearanceTab === tabId
                                        ? 'border-primary bg-muted/70 text-foreground font-semibold'
                                        : 'border-transparent text-muted-foreground font-medium hover:text-foreground hover:bg-muted/30'"
                                >
                                    <span x-text="appearanceTabs[tabId] || tabId"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="space-y-8" style="--settings-sticky-top: calc(var(--docs-subtabs-top, 0px) + 4.25rem);">
                    {{-- Tab 1: Colors & Surface --}}
                    <div
                        id="appearance-panel-theme"
                        role="tabpanel"
                        aria-labelledby="appearance-tab-theme"
                        x-show="appearanceTab === 'theme'"
                        class="space-y-8"
                    >
                    {{-- 0. Theme Storage Method Selector --}}
                    <div x-show="canManageGlobal" x-cloak class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.storage_mode_title') }}</h3>
                                <vibe:badge variant="primary" class="rounded-full font-medium" x-text="storageModeLabel()"></vibe:badge>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.storage_mode_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-3 w-full min-w-0">
                            <vibe:radio.group :label="__('vibe/settings.appearance.storage_mode_group_label')" orientation="grid" :columns="3">
                                <vibe:radio
                                    variant="card"
                                    color="secondary"
                                    wrapperClass="h-full"
                                    name="theme_storage_mode"
                                    value="hybrid"
                                    x-model="storageMode"
                                    @change="changeStorageMode('hybrid')"
                                    x-bind:disabled="isSavingStorageMode"
                                    :label="__('vibe/settings.appearance.storage_modes.hybrid.title')"
                                    :description="__('vibe/settings.appearance.storage_modes.hybrid.desc')"
                                />
                                <vibe:radio
                                    variant="card"
                                    color="secondary"
                                    wrapperClass="h-full"
                                    name="theme_storage_mode"
                                    value="local_only"
                                    x-model="storageMode"
                                    @change="changeStorageMode('local_only')"
                                    x-bind:disabled="isSavingStorageMode"
                                    :label="__('vibe/settings.appearance.storage_modes.local_only.title')"
                                    :description="__('vibe/settings.appearance.storage_modes.local_only.desc')"
                                />
                                <vibe:radio
                                    variant="card"
                                    color="secondary"
                                    wrapperClass="h-full"
                                    name="theme_storage_mode"
                                    value="global_only"
                                    x-model="storageMode"
                                    @change="changeStorageMode('global_only')"
                                    x-bind:disabled="isSavingStorageMode"
                                    :label="__('vibe/settings.appearance.storage_modes.global_only.title')"
                                    :description="__('vibe/settings.appearance.storage_modes.global_only.desc')"
                                />
                            </vibe:radio.group>
                        </div>
                    </div>

                    <vibe:separator x-show="canManageGlobal" />

                    {{-- 1. Custom Primary Color (--primary, --primary-foreground, --ring) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.primary_color_title') }}</h3>
                                <vibe:badge variant="outline" class="rounded-full text-muted-foreground">{{ __('vibe/settings.appearance.modes_badge') }}</vibe:badge>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.primary_color_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            {{-- Preset Swatches --}}
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <template x-for="color in primaryColors" :key="color.hex">
                                    <button
                                        type="button"
                                        @click="selectPrimaryColor(color.hex)"
                                        class="size-9 rounded-lg transition-all duration-150 cursor-pointer shrink-0 border border-border/40 shadow-2xs hover:scale-105 relative flex items-center justify-center"
                                        :style="{ backgroundColor: color.hex }"
                                        :class="customHex.toLowerCase() === color.hex.toLowerCase() ? 'ring-2 ring-offset-2 ring-offset-background ring-foreground/80 scale-105 shadow-md' : 'hover:opacity-90'"
                                        :title="color.name"
                                    >
                                        <svg x-show="customHex.toLowerCase() === color.hex.toLowerCase()" class="size-4.5 text-white drop-shadow-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </button>
                                </template>
                            </div>

                            {{-- Custom Color Input --}}
                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <span class="text-sm text-muted-foreground font-medium whitespace-nowrap shrink-0">{{ __('vibe/settings.appearance.custom_color_label') }}</span>
                                <div class="w-36 shrink-0">
                                    <vibe:input
                                        prefix="#"
                                        x-model="customHexInput"
                                        @input="onHexInput($event.target.value)"
                                        class="font-mono font-semibold uppercase"
                                        placeholder="18181B"
                                        maxlength="6"
                                    />
                                </div>
                                <label
                                    class="relative size-10 rounded-lg border border-border/60 ring-1 ring-border/40 cursor-pointer shadow-xs transition-transform hover:scale-105 shrink-0 flex items-center justify-center overflow-hidden"
                                    :style="{ backgroundColor: customHex, borderColor: customHex, '--tw-ring-color': customHex }"
                                    :title="@js(__('vibe/settings.appearance.color_picker_title'))"
                                >
                                    <input
                                        type="color"
                                        x-model="customHex"
                                        @input.debounce.50ms="onColorPickerChange($event.target.value)"
                                        class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                    />
                                </label>
                            </div>

                            {{-- Primary Foreground (--primary-foreground) Auto / Custom Studio --}}
                            <vibe:card class="p-4 border border-border/80 bg-card/70 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="space-y-1">
                                        <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.primary_fg_label') }}</label>
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="font-mono text-muted-foreground" x-text="formatContrast(currentPrimaryResolved.fg, currentPrimaryResolved.bg)"></span>
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                                                :class="isContrastAA(currentPrimaryResolved.fg, currentPrimaryResolved.bg) ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                            >
                                                <svg x-show="isContrastAA(currentPrimaryResolved.fg, currentPrimaryResolved.bg)" class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                                                <svg x-show="!isContrastAA(currentPrimaryResolved.fg, currentPrimaryResolved.bg)" class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" /></svg>
                                                <span x-text="isContrastAA(currentPrimaryResolved.fg, currentPrimaryResolved.bg) ? @js(__('vibe/settings.appearance.contrast_pass')) : @js(__('vibe/settings.appearance.contrast_low'))"></span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 h-9 px-3.5 rounded-lg text-sm font-semibold shadow-2xs border border-black/10"
                                            :style="{ backgroundColor: currentPrimaryResolved.bg, color: currentPrimaryResolved.fg }"
                                        >
                                            <span>{{ __('vibe/settings.appearance.preview_primary_btn') }}</span>
                                        </span>

                                        <vibe:button.group variant="surface"  aria-label="{{ __('vibe/settings.appearance.primary_fg_label') }}">
                                            <vibe:button
                                                type="button"
                                                variant="plain"

                                                @click="setPrimaryFgMode('auto')"
                                                x-bind:class="primaryFgMode === 'auto' ? 'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.fg_mode_auto') }}
                                            </vibe:button>
                                            <vibe:button
                                                type="button"
                                                variant="plain"

                                                @click="setPrimaryFgMode('custom')"
                                                x-bind:class="primaryFgMode === 'custom' ? 'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.fg_mode_custom') }}
                                            </vibe:button>
                                        </vibe:button.group>
                                    </div>
                                </div>

                                <div x-show="primaryFgMode === 'custom'" x-cloak class="flex flex-wrap items-center gap-3 pt-2 border-t border-border/50">
                                    <label
                                        class="relative size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                        :style="{ backgroundColor: primaryCustomFg }"
                                    >
                                        <input
                                            type="color"
                                            x-model="primaryCustomFg"
                                            @input.debounce.50ms="setModeColorValue('primaryCustomFg', $event.target.value, { primaryFgMode: 'custom' })"
                                            class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                        />
                                    </label>
                                    <div class="w-36 shrink-0">
                                        <vibe:input
                                            prefix="#"
                                            x-model="primaryCustomFgInput"
                                            @input="onModeColorInput('primaryCustomFg', $event.target.value, { primaryFgMode: 'custom' })"
                                            class="font-mono font-semibold uppercase"
                                            maxlength="6"
                                        />
                                    </div>
                                </div>
                            </vibe:card>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 2. Interface Theme Mode & High Contrast --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.theme_mode_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.theme_mode_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                                {{-- Card 1: System preference --}}
                                <button
                                    type="button"
                                    @click="setMode('system', $event)"
                                    class="group text-left cursor-pointer transition-all duration-200"
                                >
                                    <div
                                        class="relative w-full aspect-16/10 rounded-xl border p-1.5 transition-all overflow-hidden bg-card"
                                        :class="mode === 'system' ? 'border-border ring-2 ring-primary/40 shadow-md' : 'border-border/80 hover:border-border hover:bg-muted/30'"
                                    >
                                        {{-- Mini window illustration (Split light & dark) --}}
                                        <div class="size-full rounded-lg overflow-hidden border border-border/60 flex flex-col bg-background">
                                            <div class="h-3.5 border-b border-border/40 flex items-center justify-between px-1.5 shrink-0 bg-muted/40">
                                                <div class="flex items-center gap-1">
                                                    <span class="size-1.5 rounded-full bg-red-400"></span>
                                                    <span class="size-1.5 rounded-full bg-amber-400"></span>
                                                    <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex overflow-hidden">
                                                <div class="w-1/2 bg-white p-1.5 border-r border-zinc-200 flex gap-1.5">
                                                    <div class="w-1/4 h-full flex flex-col gap-1 py-0.5">
                                                        <div class="size-2 rounded-full bg-zinc-300"></div>
                                                        <div class="w-full h-1 bg-zinc-200 rounded-xs"></div>
                                                        <div class="w-3/4 h-1 bg-zinc-200 rounded-xs"></div>
                                                    </div>
                                                    <div class="flex-1 flex flex-col gap-1">
                                                        <span class="text-[6.5px] font-bold text-zinc-700 leading-none">Dashboard</span>
                                                        <div class="flex-1 rounded-sm bg-zinc-100 border border-zinc-200/80"></div>
                                                    </div>
                                                </div>
                                                <div class="w-1/2 bg-zinc-900 p-1.5 flex gap-1.5">
                                                    <div class="w-full flex flex-col gap-1">
                                                        <div class="h-2 w-12 bg-zinc-800 rounded-xs"></div>
                                                        <div class="flex-1 rounded-sm bg-zinc-800/90 border border-zinc-700/60"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="mode === 'system'" class="absolute bottom-2 left-2 size-4.5 rounded-full bg-primary text-primary-foreground flex items-center justify-center shadow-xs">
                                            <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-foreground block pt-2">{{ __('vibe/settings.appearance.modes.system') }}</span>
                                </button>

                                {{-- Card 2: Light --}}
                                <button
                                    type="button"
                                    @click="setMode('light', $event)"
                                    class="group text-left cursor-pointer transition-all duration-200"
                                >
                                    <div
                                        class="relative w-full aspect-16/10 rounded-xl border p-1.5 transition-all overflow-hidden bg-card"
                                        :class="mode === 'light' ? 'border-border ring-2 ring-primary/40 shadow-md' : 'border-border/80 hover:border-border hover:bg-muted/30'"
                                    >
                                        <div class="size-full rounded-lg overflow-hidden border border-zinc-200 flex flex-col bg-white">
                                            <div class="h-3.5 border-b border-zinc-200 flex items-center px-1.5 shrink-0 bg-zinc-50">
                                                <div class="flex items-center gap-1">
                                                    <span class="size-1.5 rounded-full bg-red-400"></span>
                                                    <span class="size-1.5 rounded-full bg-amber-400"></span>
                                                    <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex p-1.5 gap-2">
                                                <div class="w-1/4 h-full flex flex-col gap-1 py-0.5 border-r border-zinc-100 pr-1">
                                                    <div class="size-2 rounded-full bg-zinc-300"></div>
                                                    <div class="w-full h-1 bg-zinc-200 rounded-xs"></div>
                                                    <div class="w-3/4 h-1 bg-zinc-200 rounded-xs"></div>
                                                </div>
                                                <div class="flex-1 flex flex-col gap-1.5">
                                                    <span class="text-[6.5px] font-bold text-zinc-700 leading-none">Dashboard</span>
                                                    <div class="flex-1 rounded-sm bg-zinc-100/90 border border-zinc-200/80"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="mode === 'light'" class="absolute bottom-2 left-2 size-4.5 rounded-full bg-primary text-primary-foreground flex items-center justify-center shadow-xs">
                                            <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-foreground block pt-2">{{ __('vibe/settings.appearance.modes.light') }}</span>
                                </button>

                                {{-- Card 3: Dark --}}
                                <button
                                    type="button"
                                    @click="setMode('dark', $event)"
                                    class="group text-left cursor-pointer transition-all duration-200"
                                >
                                    <div
                                        class="relative w-full aspect-16/10 rounded-xl border p-1.5 transition-all overflow-hidden bg-card"
                                        :class="mode === 'dark' ? 'border-border ring-2 ring-primary/40 shadow-md' : 'border-border/80 hover:border-border hover:bg-muted/30'"
                                    >
                                        <div class="size-full rounded-lg overflow-hidden border border-zinc-800 flex flex-col bg-zinc-950">
                                            <div class="h-3.5 border-b border-zinc-800 flex items-center px-1.5 shrink-0 bg-zinc-900">
                                                <div class="flex items-center gap-1">
                                                    <span class="size-1.5 rounded-full bg-red-400"></span>
                                                    <span class="size-1.5 rounded-full bg-amber-400"></span>
                                                    <span class="size-1.5 rounded-full bg-emerald-400"></span>
                                                </div>
                                            </div>
                                            <div class="flex-1 flex p-1.5 gap-2">
                                                <div class="w-1/4 h-full flex flex-col gap-1 py-0.5 border-r border-zinc-800/80 pr-1">
                                                    <div class="size-2 rounded-full bg-zinc-700"></div>
                                                    <div class="w-full h-1 bg-zinc-800 rounded-xs"></div>
                                                    <div class="w-3/4 h-1 bg-zinc-800 rounded-xs"></div>
                                                </div>
                                                <div class="flex-1 flex flex-col gap-1.5">
                                                    <span class="text-[6.5px] font-bold text-zinc-300 leading-none">Dashboard</span>
                                                    <div class="flex-1 rounded-sm bg-zinc-900 border border-zinc-800"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="mode === 'dark'" class="absolute bottom-2 left-2 size-4.5 rounded-full bg-primary text-primary-foreground flex items-center justify-center shadow-xs">
                                            <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-foreground block pt-2">{{ __('vibe/settings.appearance.modes.dark') }}</span>
                                </button>
                            </div>

                            {{-- High Contrast Toggle --}}
                            <vibe:card class="w-full p-4 border border-border/80 bg-card hover:border-border transition-all shadow-2xs">
                                <div class="flex items-center gap-3.5">
                                    <div class="size-9 rounded-lg bg-muted text-foreground flex items-center justify-center shrink-0 ring-1 ring-border/80">
                                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 18a6 6 0 0 0 0-12v12z" fill="currentColor" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <vibe:switch
                                            :label="__('vibe/settings.appearance.high_contrast_label')"
                                            :description="__('vibe/settings.appearance.high_contrast_desc')"
                                            labelPlacement="justify"
                                            x-model="highContrast"
                                            @change="toggleHighContrast($el.checked)"
                                        />
                                    </div>
                                </div>
                            </vibe:card>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 3. Canvas & Surface Palette (--background, --card, --popover) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.canvas_title') }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border transition-colors" :class="isDarkNow ? 'bg-zinc-900 text-zinc-200 border-zinc-700' : 'bg-amber-100/70 text-amber-900 border-amber-300'" x-text="isDarkNow ? @js(__('vibe/settings.appearance.modes.dark')) : @js(__('vibe/settings.appearance.modes.light'))"></span>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.canvas_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <template x-for="surface in surfacePresets" :key="surface.id">
                                    <button
                                        type="button"
                                        @click="selectSurfacePreset(surface.id)"
                                        class="h-full p-3 rounded-xl border text-left flex items-start gap-3 transition-all cursor-pointer group"
                                        :class="selectedSurface === surface.id ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                    >
                                        {{-- Visual Surface Preview Dot --}}
                                        <div class="size-9 rounded-lg border border-border/80 p-1 flex items-center justify-center shrink-0 shadow-2xs" :style="{ backgroundColor: isDarkNow ? surface.dark.bg : surface.light.bg }">
                                            <div class="size-4 rounded-sm border border-border/60 shadow-2xs" :style="{ backgroundColor: isDarkNow ? surface.dark.card : surface.light.card }"></div>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-bold text-foreground" x-text="surfacePresetsI18n[surface.id]?.name || surface.name"></span>
                                                <span x-show="selectedSurface === surface.id" class="size-4.5 rounded-full bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0 shadow-2xs">
                                                    <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                                                </span>
                                            </div>
                                            <p class="text-xs text-muted-foreground mt-1 leading-relaxed" x-text="surfacePresetsI18n[surface.id]?.desc || surface.desc"></p>
                                        </div>
                                    </button>
                                </template>

                                {{-- 5th Card: Custom Canvas & Foreground Studio --}}
                                <button
                                    type="button"
                                    @click="selectSurfacePreset('custom')"
                                    class="h-full p-3.5 rounded-xl border text-left flex items-start gap-3 transition-all cursor-pointer group sm:col-span-2"
                                    :class="selectedSurface === 'custom' ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                >
                                    <div class="size-10 rounded-lg border border-border/80 p-1 flex items-center justify-center shrink-0 shadow-2xs" :style="{ backgroundColor: currentSurfaceResolved.bg, color: currentSurfaceResolved.fg }">
                                        <span class="text-xs font-bold leading-none">Aa</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-bold text-foreground">{{ __('vibe/settings.appearance.surface_custom_name') }}</span>
                                            <span x-show="selectedSurface === 'custom'" class="size-4.5 rounded-full bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0 shadow-2xs">
                                                <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                                            </span>
                                        </div>
                                        <p class="text-xs text-muted-foreground mt-1 leading-relaxed">{{ __('vibe/settings.appearance.surface_custom_desc') }}</p>
                                    </div>
                                </button>
                            </div>

                            {{-- Expandable Surface & Foreground Color Studio --}}
                            <vibe:card x-show="selectedSurface === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.surface_fg_title') }}</span>
                                    <vibe:button type="button" variant="secondary"  @click="autoAdjustSurfaceForegrounds()">
                                        {{ __('vibe/settings.appearance.auto_contrast_btn') }}
                                    </vibe:button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template x-for="f in surfaceFieldDefs" :key="f.base">
                                        <div class="space-y-1">
                                            <label class="text-xs text-muted-foreground font-medium block">
                                                <span x-text="f.label"></span> (<code class="text-xs font-mono" x-text="f.token"></code>)
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <label
                                                    class="relative size-10 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                    :style="{ backgroundColor: $data[f.base] }"
                                                >
                                                    <input
                                                        type="color"
                                                        :value="$data[f.base]"
                                                        @input.debounce.50ms="setModeColorValue(f.base, $event.target.value, { selectedSurface: 'custom' })"
                                                        class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                    />
                                                </label>
                                                <div class="w-full min-w-0">
                                                    <vibe:input
                                                        prefix="#"
                                                        x-bind:value="$data[f.base + 'Input']"
                                                        @input="onModeColorInput(f.base, $event.target.value, { selectedSurface: 'custom' })"
                                                        class="font-mono font-semibold uppercase"
                                                        maxlength="6"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                {{-- Link Popover & Container Foreground with Card Foreground --}}
                                <div class="pt-2 border-t border-border/50 space-y-3">
                                    <vibe:switch
                                        :label="__('vibe/settings.appearance.link_overlay_fg_label')"
                                        :description="__('vibe/settings.appearance.link_overlay_fg_desc')"
                                        labelPlacement="justify"
                                        x-model="surfaceLinkOverlayFg"
                                        @change="toggleSurfaceLinkOverlayFg($el.checked)"
                                    />

                                    <div x-show="!surfaceLinkOverlayFg" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <template x-for="f in surfaceOverlayFieldDefs" :key="f.base">
                                            <div class="space-y-1">
                                                <label class="text-xs text-muted-foreground font-medium block">
                                                    <span x-text="f.label"></span> (<code class="text-xs font-mono" x-text="f.token"></code>)
                                                </label>
                                                <div class="flex items-center gap-2">
                                                    <label
                                                        class="relative size-10 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                        :style="{ backgroundColor: $data[f.base] }"
                                                    >
                                                        <input
                                                            type="color"
                                                            :value="$data[f.base]"
                                                            @input.debounce.50ms="setModeColorValue(f.base, $event.target.value, { selectedSurface: 'custom' })"
                                                            class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                        />
                                                    </label>
                                                    <div class="w-full min-w-0">
                                                        <vibe:input
                                                            prefix="#"
                                                            x-bind:value="$data[f.base + 'Input']"
                                                            @input="onModeColorInput(f.base, $event.target.value, { selectedSurface: 'custom' })"
                                                            class="font-mono font-semibold uppercase"
                                                            maxlength="6"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Live Surface & Text Contrast Preview --}}
                            <div
                                class="rounded-xl border border-border/80 p-4 space-y-3 transition-colors"
                                :style="{ backgroundColor: currentSurfaceResolved.bg, color: currentSurfaceResolved.fg }"
                            >
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="text-sm font-semibold">{{ __('vibe/settings.appearance.preview_surface_title') }}</span>
                                    <div class="flex flex-wrap items-center gap-1.5 font-mono text-xs">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border"
                                            :class="isContrastAA(currentSurfaceResolved.fg, currentSurfaceResolved.bg) ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                        >
                                            <svg x-show="isContrastAA(currentSurfaceResolved.fg, currentSurfaceResolved.bg)" class="size-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                                            <svg x-show="!isContrastAA(currentSurfaceResolved.fg, currentSurfaceResolved.bg)" class="size-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" /></svg>
                                            <span x-text="'FG ' + formatContrast(currentSurfaceResolved.fg, currentSurfaceResolved.bg)"></span>
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full border"
                                            :class="isContrastAA(currentSurfaceResolved.cardFg, currentSurfaceResolved.card) ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                        >
                                            <svg x-show="isContrastAA(currentSurfaceResolved.cardFg, currentSurfaceResolved.card)" class="size-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                                            <svg x-show="!isContrastAA(currentSurfaceResolved.cardFg, currentSurfaceResolved.card)" class="size-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" /></svg>
                                            <span x-text="'Card ' + formatContrast(currentSurfaceResolved.cardFg, currentSurfaceResolved.card)"></span>
                                        </span>
                                    </div>
                                </div>

                                <div
                                    class="rounded-lg border border-border/70 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                    :style="{ backgroundColor: currentSurfaceResolved.card, color: currentSurfaceResolved.cardFg }"
                                >
                                    <div class="space-y-1 min-w-0">
                                        <div class="text-sm font-semibold truncate">{{ __('vibe/settings.appearance.preview_card_sample_title') }}</div>
                                        <p class="text-xs leading-relaxed" :style="{ color: currentSurfaceResolved.mutedFg }">{{ __('vibe/settings.appearance.preview_card_sample_body') }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span
                                            class="px-3 py-1.5 rounded-md text-xs font-medium border border-black/10"
                                            :style="{ backgroundColor: currentSurfaceResolved.secondary, color: currentSurfaceResolved.secondaryFg }"
                                        >
                                            {{ __('vibe/settings.appearance.preview_secondary_btn') }}
                                        </span>
                                        <span
                                            class="px-3 py-1.5 rounded-md text-xs font-semibold"
                                            :style="{ backgroundColor: currentPrimaryResolved.bg, color: currentPrimaryResolved.fg }"
                                        >
                                            {{ __('vibe/settings.appearance.preview_primary_btn') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 7. Semantic Status Colors (--success, --warning, --destructive, --info) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.semantic_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.semantic_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            {{-- Preset Status Themes --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                <template x-for="st in semanticPresets" :key="st.id">
                                    <button
                                        type="button"
                                        @click="selectSemanticPreset(st.id)"
                                        class="p-3.5 rounded-xl border text-left transition-all cursor-pointer group"
                                        :class="selectedSemantic === st.id ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                    >
                                        <div class="flex items-center justify-between gap-2 mb-2.5">
                                            <span class="text-sm font-semibold text-foreground" x-text="semanticPresetsI18n[st.id] || st.name"></span>
                                            <span x-show="selectedSemantic === st.id" class="size-4.5 rounded-full bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0 shadow-2xs">
                                                <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                                            </span>
                                        </div>
                                        {{-- 4 status dots --}}
                                        <div class="flex items-center gap-2">
                                            <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: st.colors.success }"></span>
                                            <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: st.colors.warning }"></span>
                                            <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: st.colors.destructive }"></span>
                                            <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: st.colors.info }"></span>
                                        </div>
                                    </button>
                                </template>

                                {{-- 4th Card: Custom Semantic Colors & Foregrounds --}}
                                <button
                                    type="button"
                                    @click="selectSemanticPreset('custom')"
                                    class="p-3.5 rounded-xl border text-left transition-all cursor-pointer group"
                                    :class="selectedSemantic === 'custom' ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                >
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="text-sm font-semibold text-foreground" x-text="styleNames['custom'] || 'Custom'"></span>
                                        <span x-show="selectedSemantic === 'custom'" class="size-4.5 rounded-full bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0 shadow-2xs">
                                            <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: semanticCustomSuccess }"></span>
                                        <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: semanticCustomWarning }"></span>
                                        <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: semanticCustomDestructive }"></span>
                                        <span class="size-4.5 rounded-full shadow-2xs" :style="{ backgroundColor: semanticCustomInfo }"></span>
                                    </div>
                                </button>
                            </div>

                            {{-- Custom Semantic Colors Studio --}}
                            <vibe:card x-show="selectedSemantic === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.semantic_custom_title') }}</span>
                                    <vibe:button type="button" variant="secondary"  @click="autoAdjustSemanticFg()">
                                        {{ __('vibe/settings.appearance.auto_contrast_btn') }}
                                    </vibe:button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <template x-for="f in semanticFieldDefs" :key="f.prop">
                                        <div class="space-y-1">
                                            <label class="text-xs text-muted-foreground font-medium block">
                                                <span x-text="f.label"></span> (<code class="text-xs font-mono" x-text="f.token"></code>)
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <label
                                                    class="relative size-10 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                    :style="{ backgroundColor: $data[f.prop] }"
                                                >
                                                    <input
                                                        type="color"
                                                        :value="$data[f.prop]"
                                                        @input.debounce.50ms="selectedSemantic = 'custom'; setGlobalColorValue(f.prop, $event.target.value)"
                                                        class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                    />
                                                </label>
                                                <div class="w-full min-w-0">
                                                    <vibe:input
                                                        prefix="#"
                                                        x-bind:value="$data[f.prop + 'Input']"
                                                        @input="selectedSemantic = 'custom'; onGlobalColorInput(f.prop, $event.target.value)"
                                                        class="font-mono font-semibold uppercase"
                                                        maxlength="6"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </vibe:card>

                            {{-- Live Badge Preview --}}
                            <vibe:card variant="muted" class="p-3 border border-border/60 flex flex-wrap items-center gap-2">
                                <vibe:badge variant="success" class="rounded-full shadow-2xs font-medium" x-bind:style="{ backgroundColor: currentSemanticColors.success, color: currentSemanticColors.successFg }">{{ __('vibe/settings.appearance.status_success') }}</vibe:badge>
                                <vibe:badge variant="warning" class="rounded-full shadow-2xs font-medium" x-bind:style="{ backgroundColor: currentSemanticColors.warning, color: currentSemanticColors.warningFg }">{{ __('vibe/settings.appearance.status_warning') }}</vibe:badge>
                                <vibe:badge variant="destructive" class="rounded-full shadow-2xs font-medium" x-bind:style="{ backgroundColor: currentSemanticColors.destructive, color: currentSemanticColors.destructiveFg }">{{ __('vibe/settings.appearance.status_destructive') }}</vibe:badge>
                                <vibe:badge variant="info" class="rounded-full shadow-2xs font-medium" x-bind:style="{ backgroundColor: currentSemanticColors.info, color: currentSemanticColors.infoFg }">{{ __('vibe/settings.appearance.status_info') }}</vibe:badge>
                            </vibe:card>
                        </div>
                    </div>

                    </div>

                    {{-- Tab 2: Navigation & Chrome --}}
                    <div
                        id="appearance-panel-chrome"
                        role="tabpanel"
                        aria-labelledby="appearance-tab-chrome"
                        x-show="appearanceTab === 'chrome'"
                        x-cloak
                        class="space-y-8"
                    >
                    {{-- 4. Desktop Sidebar (--sidebar, --sidebar-border, --sidebar-accent) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.desktop_sidebar_title') }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border transition-colors" :class="isDarkNow ? 'bg-zinc-900 text-zinc-200 border-zinc-700' : 'bg-amber-100/70 text-amber-900 border-amber-300'" x-text="isDarkNow ? @js(__('vibe/settings.appearance.modes.dark')) : @js(__('vibe/settings.appearance.modes.light'))"></span>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.sidebar_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">

                            {{-- Sidebar Style Cards --}}
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.sidebar_surface_style') }}</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    <template x-for="st in sidebarStyles" :key="st.id">
                                        <vibe:button
                                            type="button"
                                            variant="secondary"

                                            @click="selectSidebarStyle(st.id)"
                                            class="justify-center transition-all"
                                            x-bind:class="sidebarStyle === st.id ? 'border! border-border! bg-muted! text-foreground! font-semibold ring-1 ring-primary/40 shadow-2xs' : 'border! border-border/80! bg-card/50! text-muted-foreground! hover:text-foreground! hover:bg-muted/40!'"
                                            x-text="styleNames[st.id] || st.name"
                                        >
                                        </vibe:button>
                                    </template>
                                </div>
                            </div>

                            {{-- Custom Sidebar Color Picker (Shown when style is 'custom') --}}
                            <vibe:card x-show="sidebarStyle === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.sidebar_title') }}</span>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-mono border"
                                            :class="isContrastAA(currentSidebarResolved.fg, currentSidebarResolved.bg) ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                        >
                                            <span x-text="formatContrast(currentSidebarResolved.fg, currentSidebarResolved.bg)"></span>
                                        </span>
                                        <vibe:button type="button" variant="secondary"  @click="autoAdjustSidebarFg()">
                                            {{ __('vibe/settings.appearance.auto_contrast_btn') }}
                                        </vibe:button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    {{-- Sidebar Background --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.background_color') }} (<code class="text-xs font-mono">--sidebar</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: sidebarCustomBg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="sidebarCustomBg"
                                                    @input.debounce.50ms="onSidebarCustomBgChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="sidebarCustomBgInput"
                                                    @input="onSidebarCustomBgInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Sidebar Foreground --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.sidebar_fg') }} (<code class="text-xs font-mono">--sidebar-foreground</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: currentSidebarResolved.fg }"
                                            >
                                                <input
                                                    type="color"
                                                    :value="currentSidebarResolved.fg"
                                                    @input.debounce.50ms="setModeColorValue('sidebarCustomFg', $event.target.value, { sidebarFgMode: 'custom' })"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="sidebarCustomFgInput"
                                                    @input="onModeColorInput('sidebarCustomFg', $event.target.value, { sidebarFgMode: 'custom' })"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Sidebar Border --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.border_color') }} (<code class="text-xs font-mono">--sidebar-border</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: sidebarCustomBorder }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="sidebarCustomBorder"
                                                    @input.debounce.50ms="onSidebarCustomBorderChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="sidebarCustomBorderInput"
                                                    @input="onSidebarCustomBorderInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Sidebar Border Mode --}}
                            <div class="space-y-1.5">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.sidebar_border_mode_label') }}</label>
                                <vibe:button.group variant="surface"  class="flex sm:inline-flex w-full sm:w-auto flex-wrap sm:flex-nowrap" aria-label="{{ __('vibe/settings.appearance.sidebar_border_mode_label') }}">
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectSidebarBorderMode('default')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="sidebarBorderMode === 'default' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.default') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectSidebarBorderMode('none')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="sidebarBorderMode === 'none' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.none') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectSidebarBorderMode('high')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="sidebarBorderMode === 'high' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.high') }}
                                    </vibe:button>
                                </vibe:button.group>
                            </div>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 5. Navigation Items (--nav-active-bg, --nav-active-fg, --nav-indicator) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.nav_title') }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border transition-colors" :class="isDarkNow ? 'bg-zinc-900 text-zinc-200 border-zinc-700' : 'bg-amber-100/70 text-amber-900 border-amber-300'" x-text="isDarkNow ? @js(__('vibe/settings.appearance.modes.dark')) : @js(__('vibe/settings.appearance.modes.light'))"></span>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.nav_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            {{-- Nav Style Preset Cards --}}
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.nav_style_label') }}</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    <template x-for="st in navStyles" :key="st.id">
                                        <vibe:button
                                            type="button"
                                            variant="secondary"

                                            @click="selectNavStyle(st.id)"
                                            class="justify-center transition-all"
                                            x-bind:class="navStyle === st.id ? 'border! border-border! bg-muted! text-foreground! font-semibold ring-1 ring-primary/40 shadow-2xs' : 'border! border-border/80! bg-card/50! text-muted-foreground! hover:text-foreground! hover:bg-muted/40!'"
                                            x-text="styleNames[st.id] || st.name"
                                        >
                                        </vibe:button>
                                    </template>
                                </div>
                            </div>

                            {{-- Custom Nav Color Pickers (Shown when style is 'custom') --}}
                            <vibe:card x-show="navStyle === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-3">
                                <span class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.nav_custom_title') }}</span>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    {{-- Nav Active Bg --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.nav_active_bg') }} (<code class="text-xs font-mono">--nav-active-bg</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: navCustomActiveBg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="navCustomActiveBg"
                                                    @input.debounce.50ms="onNavCustomActiveBgChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="navCustomActiveBgInput"
                                                    @input="onNavCustomActiveBgInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Nav Active Fg --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.nav_active_fg') }} (<code class="text-xs font-mono">--nav-active-fg</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: navCustomActiveFg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="navCustomActiveFg"
                                                    @input.debounce.50ms="onNavCustomActiveFgChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="navCustomActiveFgInput"
                                                    @input="onNavCustomActiveFgInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Nav Indicator Color --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.nav_indicator') }} (<code class="text-xs font-mono">--nav-indicator</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: navCustomIndicator }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="navCustomIndicator"
                                                    @input.debounce.50ms="onNavCustomIndicatorChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="navCustomIndicatorInput"
                                                    @input="onNavCustomIndicatorInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Nav Hover Bg --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.nav_hover_bg') }} (<code class="text-xs font-mono">--nav-hover-bg</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: navCustomHoverBg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="navCustomHoverBg"
                                                    @input.debounce.50ms="setModeColorValue('navCustomHoverBg', $event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="navCustomHoverBgInput"
                                                    @input="onModeColorInput('navCustomHoverBg', $event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Nav Hover Fg --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.nav_hover_fg') }} (<code class="text-xs font-mono">--nav-hover-fg</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: navCustomHoverFg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="navCustomHoverFg"
                                                    @input.debounce.50ms="setModeColorValue('navCustomHoverFg', $event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="navCustomHoverFgInput"
                                                    @input="onModeColorInput('navCustomHoverFg', $event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Nav Density Options --}}
                            <div class="space-y-1.5">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.nav_density_label') }}</label>
                                <vibe:button.group variant="surface"  class="flex sm:inline-flex w-full sm:w-auto flex-wrap sm:flex-nowrap" aria-label="{{ __('vibe/settings.appearance.nav_density_label') }}">
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectNavDensity('compact')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="navDensity === 'compact' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.nav_density.compact') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectNavDensity('default')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="navDensity === 'default' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.nav_density.default') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectNavDensity('relaxed')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="navDensity === 'relaxed' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.nav_density.relaxed') }}
                                    </vibe:button>
                                </vibe:button.group>
                            </div>

                            {{-- Active Indicator Switch --}}
                            <vibe:card class="p-3.5 border border-border/80 bg-card">
                                <vibe:switch
                                    :label="__('vibe/settings.appearance.nav_indicator_label')"
                                    :description="__('vibe/settings.appearance.nav_indicator_desc')"
                                    labelPlacement="justify"
                                    x-model="navIndicator"
                                    @change="toggleNavIndicator($el.checked)"
                                />
                            </vibe:card>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 6. Application Header (--header, --header-border, --header-accent) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.desktop_header_title') }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border transition-colors" :class="isDarkNow ? 'bg-zinc-900 text-zinc-200 border-zinc-700' : 'bg-amber-100/70 text-amber-900 border-amber-300'" x-text="isDarkNow ? @js(__('vibe/settings.appearance.modes.dark')) : @js(__('vibe/settings.appearance.modes.light'))"></span>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.header_surface_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            {{-- Header Blur Glassmorphism Switch --}}
                            <vibe:card class="p-3.5 border border-border/80 bg-card">
                                <vibe:switch
                                    :label="__('vibe/settings.appearance.header_blur_label')"
                                    :description="__('vibe/settings.appearance.header_blur_desc')"
                                    labelPlacement="justify"
                                    x-model="headerGlassEffect"
                                    @change="toggleHeaderGlassEffect($el.checked)"
                                />
                            </vibe:card>

                            {{-- Header Style Cards --}}
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.header_surface_style') }}</label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    <template x-for="st in headerStyles" :key="st.id">
                                        <vibe:button
                                            type="button"
                                            variant="secondary"

                                            @click="selectHeaderStyle(st.id)"
                                            class="justify-center transition-all"
                                            x-bind:class="headerStyle === st.id ? 'border! border-border! bg-muted! text-foreground! font-semibold ring-1 ring-primary/40 shadow-2xs' : 'border! border-border/80! bg-card/50! text-muted-foreground! hover:text-foreground! hover:bg-muted/40!'"
                                            x-text="styleNames[st.id] || st.name"
                                        >
                                        </vibe:button>
                                    </template>
                                </div>
                            </div>

                            {{-- Custom Header Color Picker (Shown when style is 'custom') --}}
                            <vibe:card x-show="headerStyle === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.header_custom_title') }}</span>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-mono border"
                                            :class="isContrastAA(currentHeaderResolved.fg, currentHeaderResolved.bg) ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                        >
                                            <span x-text="formatContrast(currentHeaderResolved.fg, currentHeaderResolved.bg)"></span>
                                        </span>
                                        <vibe:button type="button" variant="secondary"  @click="autoAdjustHeaderFg()">
                                            {{ __('vibe/settings.appearance.auto_contrast_btn') }}
                                        </vibe:button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    {{-- Header Background --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.background_color') }} (<code class="text-xs font-mono">--header</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: headerCustomBg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="headerCustomBg"
                                                    @input.debounce.50ms="onHeaderCustomBgChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="headerCustomBgInput"
                                                    @input="onHeaderCustomBgInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Header Foreground --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.header_fg') }} (<code class="text-xs font-mono">--header-foreground</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: currentHeaderResolved.fg }"
                                            >
                                                <input
                                                    type="color"
                                                    :value="currentHeaderResolved.fg"
                                                    @input.debounce.50ms="setModeColorValue('headerCustomFg', $event.target.value, { headerFgMode: 'custom' })"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="headerCustomFgInput"
                                                    @input="onModeColorInput('headerCustomFg', $event.target.value, { headerFgMode: 'custom' })"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Header Border --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.border_color') }} (<code class="text-xs font-mono">--header-border</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: headerCustomBorder }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="headerCustomBorder"
                                                    @input.debounce.50ms="onHeaderCustomBorderChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="headerCustomBorderInput"
                                                    @input="onHeaderCustomBorderInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Header Border Mode --}}
                            <div class="space-y-1.5">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.header_border_mode_label') }}</label>
                                <vibe:button.group variant="surface"  class="flex sm:inline-flex w-full sm:w-auto flex-wrap sm:flex-nowrap" aria-label="{{ __('vibe/settings.appearance.header_border_mode_label') }}">
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectHeaderBorderMode('default')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="headerBorderMode === 'default' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.default') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectHeaderBorderMode('none')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="headerBorderMode === 'none' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.none') }}
                                    </vibe:button>
                                    <vibe:button
                                        type="button"
                                        variant="plain"

                                        @click="selectHeaderBorderMode('high')"
                                        class="flex-1 sm:flex-initial justify-center"
                                        x-bind:class="headerBorderMode === 'high' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                    >
                                        {{ __('vibe/settings.appearance.border_mode.high') }}
                                    </vibe:button>
                                </vibe:button.group>
                            </div>
                        </div>
                    </div>

                    </div>

                    {{-- Tab 3: Typography & Data --}}
                    <div
                        id="appearance-panel-components"
                        role="tabpanel"
                        aria-labelledby="appearance-tab-components"
                        x-show="appearanceTab === 'components'"
                        x-cloak
                        class="space-y-8"
                    >
                    {{-- 8. Data Charts Palette (--chart-1 s/d --chart-5) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.charts_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.charts_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-4 w-full min-w-0">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <template x-for="ch in chartPresets" :key="ch.id">
                                    <button
                                        type="button"
                                        @click="selectChartPreset(ch.id)"
                                        class="p-3.5 rounded-xl border text-left transition-all cursor-pointer group"
                                        :class="selectedChartPreset === ch.id ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                    >
                                        <div class="flex items-center justify-between gap-2 mb-2.5">
                                            <span class="text-sm font-semibold text-foreground" x-text="chartPresetsI18n[ch.id] || ch.name"></span>
                                            <span x-show="selectedChartPreset === ch.id" class="size-4.5 rounded-full bg-primary text-primary-foreground inline-flex items-center justify-center shrink-0 shadow-2xs">
                                                <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" aria-hidden="true"><polyline points="20 6 9 17 4 12" /></svg>
                                            </span>
                                        </div>
                                        {{-- 5-bar palette preview --}}
                                        <div class="h-4 w-full rounded-md flex overflow-hidden shadow-2xs">
                                            <div class="w-1/5 h-full" :style="{ backgroundColor: ch.colors[0] }"></div>
                                            <div class="w-1/5 h-full" :style="{ backgroundColor: ch.colors[1] }"></div>
                                            <div class="w-1/5 h-full" :style="{ backgroundColor: ch.colors[2] }"></div>
                                            <div class="w-1/5 h-full" :style="{ backgroundColor: ch.colors[3] }"></div>
                                            <div class="w-1/5 h-full" :style="{ backgroundColor: ch.colors[4] }"></div>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 9. Border Radius (--radius, --radius-xs s/d --radius-3xl) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.radius_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.radius_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-3 w-full min-w-0">
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                                <template x-for="r in radii" :key="r.value">
                                    <button
                                        type="button"
                                        @click="selectRadius(r.value)"
                                        class="p-3 rounded-xl border text-left flex flex-col items-center gap-2 transition-all cursor-pointer group"
                                        :class="selectedRadius === r.value ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                    >
                                        <div
                                            class="size-9 border-2 border-dashed transition-all"
                                            :class="selectedRadius === r.value ? 'border-primary bg-primary/15' : 'border-muted-foreground/40 bg-muted/40'"
                                            :style="{ borderRadius: r.value }"
                                        ></div>
                                        <div class="text-center">
                                            <span class="text-sm font-semibold text-foreground block" x-text="radiiLabels[r.value] || r.label"></span>
                                            <span class="text-xs text-muted-foreground font-mono" x-text="r.value"></span>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 10. Typography (--font-sans) --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.font_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.font_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-3 w-full min-w-0">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup">
                                <template x-for="f in fonts" :key="f.name">
                                    <button
                                        type="button"
                                        @click="selectFont(f.name, f.value)"
                                        role="radio"
                                        :aria-checked="(selectedFontName === f.name).toString()"
                                        class="h-full p-4 rounded-xl border text-left flex items-start justify-between gap-3 transition-all cursor-pointer group"
                                        :class="selectedFontName === f.name ? 'border-border bg-muted/60 ring-1 ring-primary/40 shadow-2xs' : 'border-border/80 bg-card hover:bg-muted/40'"
                                    >
                                        <div class="space-y-1 min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-bold text-foreground" :style="{ fontFamily: f.value }" x-text="f.name"></span>
                                                <vibe:badge variant="primary" class="rounded-full" x-show="f.name === 'Figtree'">{{ __('vibe/settings.appearance.default_badge') }}</vibe:badge>
                                            </div>
                                            <p class="text-xs text-muted-foreground leading-relaxed" x-text="fontsI18n[f.name] || f.desc"></p>
                                            <span class="text-sm text-foreground/80 block pt-1 tracking-tight" :style="{ fontFamily: f.value }">
                                                Aa Bb Gg 123
                                            </span>
                                        </div>

                                        <div
                                            class="size-4.5 rounded-full border flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                            :class="selectedFontName === f.name ? 'border-primary bg-primary text-primary-foreground' : 'border-border/80 bg-muted/40'"
                                        >
                                            <svg x-show="selectedFontName === f.name" class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <vibe:separator />

                    {{-- 11. Tables View & Custom Colors --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.table_title') }}</h3>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border transition-colors" :class="isDarkNow ? 'bg-zinc-900 text-zinc-200 border-zinc-700' : 'bg-amber-100/70 text-amber-900 border-amber-300'" x-text="isDarkNow ? @js(__('vibe/settings.appearance.modes.dark')) : @js(__('vibe/settings.appearance.modes.light'))"></span>
                            </div>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.table_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-5 w-full min-w-0">
                            {{-- Density Cards --}}
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.table_density_label') }}</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                                    {{-- Default Card --}}
                                    <button
                                        type="button"
                                        @click="setTablesView('default')"
                                        class="group text-left cursor-pointer transition-all duration-200"
                                    >
                                        <div
                                            class="relative w-full aspect-16/10 rounded-xl border p-2 transition-all overflow-hidden bg-card"
                                            :class="tablesView === 'default' ? 'border-border ring-2 ring-primary/40 shadow-md' : 'border-border/80 hover:border-border hover:bg-muted/30'"
                                        >
                                            <div class="size-full rounded-lg overflow-hidden border border-table-border flex flex-col bg-background p-2">
                                                <div class="flex items-center justify-between pb-1.5 border-b border-table-border shrink-0 bg-table-header px-1.5 -mx-2 -mt-2 pt-1.5 rounded-t-lg">
                                                    <span class="text-[7.5px] font-bold text-table-header-foreground uppercase tracking-wider">{{ __('vibe/settings.appearance.table_demo.customer') }}</span>
                                                    <span class="h-2 w-7 bg-muted rounded-full"></span>
                                                </div>
                                                <div class="flex-1 flex flex-col justify-around py-0.5 divide-y divide-table-border/60">
                                                    <div class="flex items-center gap-1.5 py-0.5">
                                                        <span class="size-1.5 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-1 w-10 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-1 w-14 bg-muted-foreground/20 rounded-xs"></span>
                                                        <span class="h-1 w-8 bg-muted-foreground/20 rounded-xs ml-auto"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 py-0.5">
                                                        <span class="size-1.5 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-1 w-12 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-1 w-10 bg-muted-foreground/20 rounded-xs"></span>
                                                        <span class="h-1 w-6 bg-muted-foreground/20 rounded-xs ml-auto"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 py-0.5">
                                                        <span class="size-1.5 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-1 w-9 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-1 w-12 bg-muted-foreground/20 rounded-xs"></span>
                                                        <span class="h-1 w-7 bg-muted-foreground/20 rounded-xs ml-auto"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div x-show="tablesView === 'default'" class="absolute bottom-2 left-2 size-4.5 rounded-full bg-primary text-primary-foreground flex items-center justify-center shadow-xs">
                                                <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="text-sm font-semibold text-foreground block pt-2">{{ __('vibe/settings.appearance.table_density.default') }}</span>
                                    </button>

                                    {{-- Compact Card --}}
                                    <button
                                        type="button"
                                        @click="setTablesView('compact')"
                                        class="group text-left cursor-pointer transition-all duration-200"
                                    >
                                        <div
                                            class="relative w-full aspect-16/10 rounded-xl border p-2 transition-all overflow-hidden bg-card"
                                            :class="tablesView === 'compact' ? 'border-border ring-2 ring-primary/40 shadow-md' : 'border-border/80 hover:border-border hover:bg-muted/30'"
                                        >
                                            <div class="size-full rounded-lg overflow-hidden border border-table-border flex flex-col bg-background p-2">
                                                <div class="flex items-center justify-between pb-1 border-b border-table-border shrink-0 bg-table-header px-1.5 -mx-2 -mt-2 pt-1.5 rounded-t-lg">
                                                    <span class="text-[7.5px] font-bold text-table-header-foreground uppercase tracking-wider">{{ __('vibe/settings.appearance.table_demo.customer') }}</span>
                                                    <span class="h-2 w-7 bg-muted rounded-full"></span>
                                                </div>
                                                <div class="flex-1 flex flex-col justify-around py-0 divide-y divide-table-border/40">
                                                    <div class="flex items-center gap-1.5 py-px">
                                                        <span class="size-1 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-0.75 w-10 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-0.75 w-14 bg-muted-foreground/20 rounded-xs"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 py-px">
                                                        <span class="size-1 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-0.75 w-12 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-0.75 w-10 bg-muted-foreground/20 rounded-xs"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 py-px">
                                                        <span class="size-1 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-0.75 w-9 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-0.75 w-12 bg-muted-foreground/20 rounded-xs"></span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 py-px">
                                                        <span class="size-1 rounded-full bg-primary/70 shrink-0"></span>
                                                        <span class="h-0.75 w-11 bg-muted-foreground/30 rounded-xs"></span>
                                                        <span class="h-0.75 w-8 bg-muted-foreground/20 rounded-xs"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div x-show="tablesView === 'compact'" class="absolute bottom-2 left-2 size-4.5 rounded-full bg-primary text-primary-foreground flex items-center justify-center shadow-xs">
                                                <svg class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="text-sm font-semibold text-foreground block pt-2">{{ __('vibe/settings.appearance.table_density.compact') }}</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Table Surface Style Presets --}}
                            <div class="space-y-2 pt-2">
                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.table_surface_style') }}</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    <template x-for="st in tableStyles" :key="st.id">
                                        <vibe:button
                                            type="button"
                                            variant="secondary"

                                            @click="selectTableStyle(st.id)"
                                            class="justify-center transition-all cursor-pointer"
                                            x-bind:class="tableStyle === st.id ? 'border! border-border! bg-muted! text-foreground! font-semibold ring-1 ring-primary/40 shadow-2xs' : 'border! border-border/80! bg-card/50! text-muted-foreground! hover:text-foreground! hover:bg-muted/40!'"
                                            x-text="styleNames[st.id] || st.name"
                                        >
                                        </vibe:button>
                                    </template>
                                </div>
                            </div>

                            {{-- Custom Table Color Picker (Shown when tableStyle === 'custom') --}}
                            <vibe:card x-show="tableStyle === 'custom'" x-cloak class="p-4 border border-border/80 bg-muted/30 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.table_title') }}</span>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-mono border"
                                            :class="isContrastAA(currentTableResolved.fg, currentTableResolved.headerBg) ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/30' : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/30'"
                                        >
                                            <span x-text="formatContrast(currentTableResolved.fg, currentTableResolved.headerBg)"></span>
                                        </span>
                                        <vibe:button type="button" variant="secondary"  @click="autoAdjustTableFg()">
                                            {{ __('vibe/settings.appearance.auto_contrast_btn') }}
                                        </vibe:button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    {{-- Table Header Background --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.table_header_bg') }} (<code class="text-xs font-mono">--table-header</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: tableCustomHeaderBg }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="tableCustomHeaderBg"
                                                    @input.debounce.50ms="onTableCustomHeaderBgChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="tableCustomHeaderBgInput"
                                                    @input="onTableCustomHeaderBgInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Table Header Foreground --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.table_header_fg') }} (<code class="text-xs font-mono">--table-header-foreground</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: currentTableResolved.fg }"
                                            >
                                                <input
                                                    type="color"
                                                    :value="currentTableResolved.fg"
                                                    @input.debounce.50ms="setModeColorValue('tableCustomHeaderFg', $event.target.value, { tableFgMode: 'custom' })"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="tableCustomHeaderFgInput"
                                                    @input="onModeColorInput('tableCustomHeaderFg', $event.target.value, { tableFgMode: 'custom' })"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Table Border --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.table_border') }} (<code class="text-xs font-mono">--table-border</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: tableCustomBorder }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="tableCustomBorder"
                                                    @input.debounce.50ms="onTableCustomBorderChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="tableCustomBorderInput"
                                                    @input="onTableCustomBorderInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Table Row Hover --}}
                                    <div class="space-y-1">
                                        <label class="text-xs text-muted-foreground font-medium block">{{ __('vibe/settings.appearance.table_row_hover') }} (<code class="text-xs font-mono">--table-row-hover</code>)</label>
                                        <div class="flex items-center gap-2">
                                            <label
                                                class="relative size-11 sm:size-9 rounded-lg ring-1 ring-border cursor-pointer shadow-2xs shrink-0 overflow-hidden"
                                                :style="{ backgroundColor: tableCustomRowHover }"
                                            >
                                                <input
                                                    type="color"
                                                    x-model="tableCustomRowHover"
                                                    @input.debounce.50ms="onTableCustomRowHoverChange($event.target.value)"
                                                    class="opacity-0 absolute inset-0 size-full cursor-pointer"
                                                />
                                            </label>
                                            <div class="w-full min-w-0">
                                                <vibe:input
                                                    prefix="#"
                                                    x-model="tableCustomRowHoverInput"
                                                    @input="onTableCustomRowHoverInput($event.target.value)"
                                                    class="font-mono font-semibold uppercase"
                                                    maxlength="6"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Live Table Mini Preview --}}
                            <div class="space-y-2 pt-1">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.table_preview_title') }}</label>
                                    <span class="text-xs text-muted-foreground">{{ __('vibe/settings.appearance.table_preview_desc') }}</span>
                                </div>
                                <div class="rounded-xl border border-table-border bg-card overflow-x-auto shadow-2xs">
                                    <table class="w-full min-w-85 text-sm text-left border-collapse">
                                        <thead class="bg-table-header text-table-header-foreground border-b border-table-border font-semibold uppercase tracking-wider text-xs">
                                            <tr>
                                                <th class="py-2.5 px-3 w-8 text-center">
                                                    <vibe:checkbox checked disabled class="pointer-events-none" />
                                                </th>
                                                <th class="py-2.5 px-3">{{ __('vibe/settings.appearance.table_demo.customer') }}</th>
                                                <th class="py-2.5 px-3">{{ __('vibe/settings.appearance.table_demo.status') }}</th>
                                                <th class="py-2.5 px-3 text-right">{{ __('vibe/settings.appearance.table_demo.amount') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-table-border text-foreground">
                                            <tr class="transition-colors hover:bg-table-row-hover">
                                                <td class="py-2.5 px-3 text-center">
                                                    <vibe:checkbox disabled class="pointer-events-none" />
                                                </td>
                                                <td class="py-2.5 px-3 font-medium">Acme Corporation</td>
                                                <td class="py-2.5 px-3"><vibe:badge variant="success" class="rounded-full">{{ __('vibe/settings.appearance.table_demo.completed') }}</vibe:badge></td>
                                                <td class="py-2.5 px-3 text-right font-mono">Rp 1.450.000</td>
                                            </tr>
                                            <tr class="transition-colors hover:bg-table-row-hover">
                                                <td class="py-2.5 px-3 text-center">
                                                    <vibe:checkbox disabled class="pointer-events-none" />
                                                </td>
                                                <td class="py-2.5 px-3 font-medium">Globex Industries</td>
                                                <td class="py-2.5 px-3"><vibe:badge variant="warning" class="rounded-full">{{ __('vibe/settings.appearance.table_demo.pending') }}</vibe:badge></td>
                                                <td class="py-2.5 px-3 text-right font-mono">Rp 820.000</td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="border-t border-table-border bg-table-footer text-table-header-foreground font-medium text-xs uppercase tracking-wider">
                                            <tr>
                                                <td colspan="3" class="py-2.5 px-3">{{ __('vibe/settings.appearance.table_demo.total_records', ['count' => 2]) }}</td>
                                                <td class="py-2.5 px-3 text-right font-mono font-bold text-foreground">Rp 2.270.000</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    </div>

                    {{-- Tab 4: Effects & Motion --}}
                    <div
                        id="appearance-panel-effects"
                        role="tabpanel"
                        aria-labelledby="appearance-tab-effects"
                        x-show="appearanceTab === 'effects'"
                        x-cloak
                        class="space-y-8"
                    >
                    {{-- 12. Motion & Visual Effects --}}
                    <div class="grid grid-cols-1 xl:grid-cols-12 items-start w-full gap-6 xl:gap-x-12">
                        <div class="xl:col-span-4 space-y-1.5 xl:sticky xl:top-(--settings-sticky-top,var(--docs-toc-top,5rem)) xl:self-start min-w-0">
                            <h3 class="font-semibold text-foreground text-base">{{ __('vibe/settings.appearance.motion_title') }}</h3>
                            <p class="text-muted-foreground text-sm leading-relaxed">{{ __('vibe/settings.appearance.motion_desc') }}</p>
                        </div>

                        <div class="xl:col-span-8 space-y-3 w-full min-w-0">
                            <vibe:card class="p-4 border border-border/80 bg-card space-y-4">
                                <vibe:switch
                                    :label="__('vibe/settings.appearance.motion_label')"
                                    :description="__('vibe/settings.appearance.motion_desc_detail')"
                                    labelPlacement="justify"
                                    x-model="motionActive"
                                    @change="toggleMotion($el.checked)"
                                />

                                <div x-show="motionActive" x-cloak class="pt-3.5 border-t border-border/60 space-y-4">
                                    {{-- Page & Entrance Animation Preset --}}
                                    <div class="space-y-2.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div>
                                                <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.motion_preset_label') }}</label>
                                                <p class="text-xs text-muted-foreground">{{ __('vibe/settings.appearance.motion_preset_desc') }}</p>
                                            </div>
                                            <vibe:button
                                                type="button"
                                                variant="secondary"
                                                class="cursor-pointer"
                                                @click="replayMotionPreview()"
                                            >
                                                <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polygon points="6 3 20 12 6 21 6 3" />
                                                </svg>
                                                <span>{{ __('vibe/settings.appearance.motion_preview_btn') }}</span>
                                            </vibe:button>
                                        </div>

                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" role="group" aria-label="{{ __('vibe/settings.appearance.motion_preset_label') }}">
                                            @foreach(['fadeUp', 'fadeIn', 'fadeDown', 'zoomIn', 'blurIn', 'flipUp', 'slideLeft', 'slideRight', 'popIn'] as $presetKey)
                                                <button
                                                    type="button"
                                                    @click="selectMotionPreset('{{ $presetKey }}')"
                                                    x-bind:aria-pressed="motionPreset === '{{ $presetKey }}'"
                                                    x-bind:class="motionPreset === '{{ $presetKey }}' ? 'border-primary bg-muted/60 text-foreground shadow-2xs ring-1 ring-primary/30' : 'border-border/70 bg-card text-muted-foreground hover:text-foreground hover:bg-muted/35'"
                                                    class="flex items-start justify-between gap-2 p-2.5 rounded-lg border text-left transition-colors cursor-pointer"
                                                >
                                                    <div class="min-w-0 space-y-0.5">
                                                        <span class="block text-xs font-semibold truncate text-foreground">
                                                            {{ __("vibe/settings.appearance.motion_presets.{$presetKey}.name") }}
                                                        </span>
                                                        <span class="block text-[11px] leading-snug text-muted-foreground line-clamp-1">
                                                            {{ __("vibe/settings.appearance.motion_presets.{$presetKey}.desc") }}
                                                        </span>
                                                    </div>
                                                    <span
                                                        class="size-4 rounded-full border flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                                        x-bind:class="motionPreset === '{{ $presetKey }}' ? 'border-primary bg-primary text-primary-foreground' : 'border-border/80 bg-muted/40'"
                                                    >
                                                        <svg x-show="motionPreset === '{{ $presetKey }}'" class="size-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                                            <polyline points="20 6 9 17 4 12" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            @endforeach
                                        </div>

                                        {{-- Live Entrance Preview Stage --}}
                                        <div class="rounded-lg border border-border/60 bg-muted/25 p-3 overflow-hidden">
                                            <div
                                                x-ref="motionPresetPreview"
                                                class="rounded-md border border-border/70 bg-card px-3.5 py-2.5 flex items-center justify-between gap-3 shadow-2xs"
                                            >
                                                <div class="min-w-0 space-y-0.5">
                                                    <div class="text-xs font-semibold text-foreground">
                                                        {{ __('vibe/settings.appearance.motion_preview_title') }}
                                                    </div>
                                                    <div class="text-[11px] text-muted-foreground truncate">
                                                        {{ __('vibe/settings.appearance.motion_preview_desc') }}
                                                    </div>
                                                </div>
                                                <vibe:badge variant="secondary" class="rounded-full shrink-0">
                                                    <span x-text="motionPresetName(motionPreset)">Fade Up</span>
                                                </vibe:badge>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Motion Feel & Spring --}}
                                    <div class="pt-3 border-t border-border/50 space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <label class="text-sm font-semibold text-foreground block">{{ __('vibe/settings.appearance.motion_feel_label') }}</label>
                                            <span
                                                x-ref="motionFeelPreview"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-muted text-foreground border border-border/60"
                                            >
                                                <span class="size-1.5 rounded-full bg-primary"></span>
                                                <span>{{ __('vibe/settings.appearance.motion_feel_preview') }}</span>
                                            </span>
                                        </div>

                                        <vibe:button.group variant="surface" class="flex sm:inline-flex w-full sm:w-auto flex-wrap sm:flex-nowrap" aria-label="{{ __('vibe/settings.appearance.motion_feel_label') }}">
                                            <vibe:button
                                                type="button"
                                                variant="plain"
                                                @click="selectMotionFeel('popover')"
                                                class="flex-1 sm:flex-initial justify-center"
                                                x-bind:class="motionFeel === 'popover' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.motion_feels.popover') }}
                                            </vibe:button>
                                            <vibe:button
                                                type="button"
                                                variant="plain"
                                                @click="selectMotionFeel('snappy')"
                                                class="flex-1 sm:flex-initial justify-center"
                                                x-bind:class="motionFeel === 'snappy' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.motion_feels.snappy') }}
                                            </vibe:button>
                                            <vibe:button
                                                type="button"
                                                variant="plain"
                                                @click="selectMotionFeel('soft')"
                                                class="flex-1 sm:flex-initial justify-center"
                                                x-bind:class="motionFeel === 'soft' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.motion_feels.soft') }}
                                            </vibe:button>
                                            <vibe:button
                                                type="button"
                                                variant="plain"
                                                @click="selectMotionFeel('outExpo')"
                                                class="flex-1 sm:flex-initial justify-center"
                                                x-bind:class="motionFeel === 'outExpo' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                            >
                                                {{ __('vibe/settings.appearance.motion_feels.outExpo') }}
                                            </vibe:button>
                                        </vibe:button.group>
                                    </div>

                                    {{-- Page & Scroll Motion Toggle --}}
                                    <div class="pt-3 border-t border-border/50">
                                        <vibe:switch
                                            :label="__('vibe/settings.appearance.motion_page_label')"
                                            :description="__('vibe/settings.appearance.motion_page_desc')"
                                            labelPlacement="justify"
                                            x-model="motionPage"
                                            @change="togglePageMotion($el.checked)"
                                        />
                                    </div>
                                </div>
                            </vibe:card>

                            {{-- Theme Switch Transition Card --}}
                            <vibe:card class="p-4 border border-border/80 bg-card space-y-3.5">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="space-y-0.5 min-w-0">
                                        <div class="text-sm font-semibold text-foreground">{{ __('vibe/settings.appearance.theme_anim_title') }}</div>
                                        <p class="text-xs text-muted-foreground leading-relaxed">{{ __('vibe/settings.appearance.theme_anim_desc') }}</p>
                                    </div>
                                    <vibe:button
                                        type="button"
                                        variant="secondary"
                                        class="cursor-pointer shrink-0"
                                        x-bind:disabled="!motionActive"
                                        @click="previewThemeAnimation()"
                                    >
                                        <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="6 3 20 12 6 21 6 3" />
                                        </svg>
                                        <span>{{ __('vibe/settings.appearance.theme_anim_preview_btn') }}</span>
                                    </vibe:button>
                                </div>

                                <div class="space-y-2.5" x-bind:class="!motionActive ? 'opacity-60' : ''">
                                    <vibe:button.group variant="surface" class="flex sm:inline-flex w-full sm:w-auto flex-wrap sm:flex-nowrap" aria-label="{{ __('vibe/settings.appearance.theme_anim_title') }}">
                                        @foreach(['curtain', 'shutter', 'diagonal', 'wipe'] as $animKey)
                                            <vibe:button
                                                type="button"
                                                variant="plain"
                                                @click="selectThemeAnimation('{{ $animKey }}')"
                                                x-bind:aria-pressed="themeAnimation === '{{ $animKey }}'"
                                                class="flex-1 sm:flex-initial justify-center"
                                                x-bind:class="themeAnimation === '{{ $animKey }}' ? 'bg-muted text-foreground shadow-2xs ring-1 ring-border/60 font-semibold' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50'"
                                            >
                                                {{ __("vibe/settings.appearance.theme_animations.{$animKey}.name") }}
                                            </vibe:button>
                                        @endforeach
                                    </vibe:button.group>

                                    <p
                                        class="text-xs text-muted-foreground"
                                        x-text="!motionActive ? @js(__('vibe/settings.appearance.theme_anim_reduced_note')) : (themeAnimationsI18n?.[themeAnimation]?.desc || '')"
                                    ></p>

                                    {{-- Compact Light/Dark Clip-Path Mini Stage --}}
                                    <div class="h-14 rounded-lg border border-border/70 relative overflow-hidden select-none">
                                        <div
                                            x-ref="themeAnimBase"
                                            class="absolute inset-0 px-3.5 flex items-center justify-between bg-white text-zinc-950"
                                        >
                                            <div class="flex items-center gap-2">
                                                <span class="size-2.5 rounded-full bg-amber-400"></span>
                                                <span class="h-2 w-20 rounded-full bg-current/20"></span>
                                                <span class="h-2 w-10 rounded-full bg-current/12 hidden sm:inline-block"></span>
                                            </div>
                                            <span class="text-[11px] font-medium opacity-70" x-text="(themeAnimationsI18n?.[themeAnimation]?.name || themeAnimation)">Curtain</span>
                                        </div>
                                        <div
                                            x-ref="themeAnimOverlay"
                                            class="absolute inset-0 px-3.5 flex items-center justify-between opacity-0 pointer-events-none"
                                            aria-hidden="true"
                                        >
                                            <div class="flex items-center gap-2">
                                                <span class="size-2.5 rounded-full bg-indigo-400"></span>
                                                <span class="h-2 w-20 rounded-full bg-current/20"></span>
                                                <span class="h-2 w-10 rounded-full bg-current/12 hidden sm:inline-block"></span>
                                            </div>
                                            <span class="text-[11px] font-medium opacity-75" x-text="(themeAnimationsI18n?.[themeAnimation]?.name || themeAnimation)">Curtain</span>
                                        </div>
                                    </div>
                                </div>
                            </vibe:card>

                            <vibe:card class="p-4 border border-border/80 bg-card">
                                <vibe:switch
                                    :label="__('vibe/settings.appearance.glass_label')"
                                    :description="__('vibe/settings.appearance.glass_desc')"
                                    labelPlacement="justify"
                                    x-model="glassEffect"
                                    @change="toggleGlassEffect($el.checked)"
                                />
                            </vibe:card>
                        </div>
                    </div>
                    </div>
                    </div>

                    {{-- Bottom Action Bar --}}
                    <div class="pt-4 border-t border-border/50 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-sm text-muted-foreground">
                            {{ __('vibe/settings.appearance.header_desc') }}
                        </span>
                        <div class="flex items-center gap-2 shrink-0 flex-wrap ml-auto">
                            <vibe:button
                                type="button"
                                variant="secondary"
                                class="cursor-pointer"
                                @click="resetToDefault()"
                                x-bind:disabled="isResettingGlobal"
                            >
                                <svg aria-hidden="true" class="size-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                    <path d="M3 3v5h5" />
                                </svg>
                                <span>{{ __('vibe/settings.appearance.reset_btn_short') ?? 'Reset' }}</span>
                            </vibe:button>

                            <vibe:button
                                type="button"
                                variant="secondary"
                                class="cursor-pointer"
                                @click="copyCssVariables()"
                            >
                                <svg x-show="!copied" aria-hidden="true" class="size-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                </svg>
                                <svg x-show="copied" x-cloak aria-hidden="true" class="size-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                <span x-text="copied ? @js(__('vibe/settings.appearance.copied')) : @js(__('vibe/settings.appearance.copy_css'))">{{ __('vibe/settings.appearance.copy_css') }}</span>
                            </vibe:button>
                            <span class="sr-only" role="status" x-text="copied ? @js(__('vibe/settings.appearance.copied')) : ''"></span>
                        </div>
                    </div>

                </div>
            </vibe:tabs>
        </vibe:card>
    </div>
</x-[path].layouts.[style]>
