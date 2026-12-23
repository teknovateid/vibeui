{{-- Minify Behavior --}}
<x-docs.ui.section
    id="behaviors"
    :title="__('docs/sheet.behaviors.title')"
    :description="__('docs/sheet.behaviors.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.behaviors.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-minify')">
    Open Minifiable Sidebar
</\vibe:button>

<\vibe:sheet
    id="demo-sheet-minify"
    position="left"
    variant="sidebar"
    behavior="minify"
    :defaultSize="240"
    :minifiedSize="68"
>
    <\vibe:sheet.header class="flex items-center justify-between gap-2">
        <span class="font-semibold text-sm truncate" x-show="state === 'expanded'">Workspace</span>
        <\vibe:badge variant="primary">UI</\vibe:badge>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-2">
        <div class="px-2.5 py-2 rounded-lg bg-muted/60 text-xs font-medium flex items-center gap-2.5">
            <span class="size-2 rounded-full bg-primary shrink-0"></span>
            <span x-show="state === 'expanded'">Dashboard</span>
        </div>
        <div class="px-2.5 py-2 rounded-lg hover:bg-muted/40 text-xs flex items-center gap-2.5">
            <span class="size-2 rounded-full bg-muted-foreground shrink-0"></span>
            <span x-show="state === 'expanded'">Users</span>
        </div>
        <div class="px-2.5 py-2 rounded-lg hover:bg-muted/40 text-xs flex items-center gap-2.5">
            <span class="size-2 rounded-full bg-muted-foreground shrink-0"></span>
            <span x-show="state === 'expanded'">Settings</span>
        </div>
    </\vibe:sheet.content>
    <\vibe:sheet.footer class="p-3 flex flex-col gap-2">
        <\vibe:button type="button" size="xs" variant="secondary" class="w-full" @click="toggle()">
            <span x-show="state !== 'minified'">Minify</span>
            <span x-show="state === 'minified'">Expand</span>
        </\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-minify-live')">
                {{ __('docs/sheet.behaviors.btn_open') }}
            </vibe:button>

            <vibe:sheet
                id="demo-sheet-minify-live"
                position="left"
                variant="sidebar"
                behavior="minify"
                :defaultSize="240"
                :minifiedSize="68"
            >
                <vibe:sheet.header class="flex items-center justify-between gap-2">
                    <span class="font-semibold text-sm truncate" x-show="state === 'expanded'">{{ __('docs/sheet.behaviors.sheet_title') }}</span>
                    <vibe:badge variant="primary">UI</vibe:badge>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-2">
                    <div class="px-2.5 py-2 rounded-lg bg-muted/60 text-xs font-medium flex items-center gap-2.5">
                        <span class="size-2 rounded-full bg-primary shrink-0"></span>
                        <span x-show="state === 'expanded'">{{ __('docs/sheet.behaviors.nav_dashboard') }}</span>
                    </div>
                    <div class="px-2.5 py-2 rounded-lg hover:bg-muted/40 text-xs flex items-center gap-2.5">
                        <span class="size-2 rounded-full bg-muted-foreground shrink-0"></span>
                        <span x-show="state === 'expanded'">{{ __('docs/sheet.behaviors.nav_users') }}</span>
                    </div>
                    <div class="px-2.5 py-2 rounded-lg hover:bg-muted/40 text-xs flex items-center gap-2.5">
                        <span class="size-2 rounded-full bg-muted-foreground shrink-0"></span>
                        <span x-show="state === 'expanded'">{{ __('docs/sheet.behaviors.nav_settings') }}</span>
                    </div>
                </vibe:sheet.content>
                <vibe:sheet.footer class="p-3 flex flex-col gap-2">
                    <vibe:button type="button" size="xs" variant="secondary" class="w-full" @click="toggle()">
                        <span x-show="state !== 'minified'">{{ __('docs/sheet.behaviors.btn_minify') }}</span>
                        <span x-show="state === 'minified'">{{ __('docs/sheet.behaviors.btn_expand') }}</span>
                    </vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Edge Toggle Button --}}
<x-docs.ui.section
    id="show-toggle"
    :title="__('docs/sheet.toggle.title')"
    :description="__('docs/sheet.toggle.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.toggle.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-toggle')">
    Open Sheet with Edge Toggle
</\vibe:button>

<\vibe:sheet id="demo-sheet-toggle" position="left" variant="sidebar" :showToggle="true" :defaultSize="260">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Edge Toggle Drawer</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-2">
        <p class="text-xs text-muted-foreground">A floating toggle pill sits on the drawer edge for quick collapse.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button variant="secondary" @click="$dispatch('open-sheet', 'demo-sheet-toggle-live')">
                {{ __('docs/sheet.toggle.btn_open') }}
            </vibe:button>

            <vibe:sheet
                id="demo-sheet-toggle-live"
                position="left"
                variant="sidebar"
                :showToggle="true"
                :defaultSize="260"
            >
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.toggle.sheet_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-2">
                    <p class="text-xs text-muted-foreground">{{ __('docs/sheet.toggle.sheet_desc') }}</p>
                    <p class="text-xs text-muted-foreground/80">{{ __('docs/sheet.interactive.edge_button_hint') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Overlay Layout & Outside Click --}}
<x-docs.ui.section
    id="outside-click"
    :title="__('docs/sheet.outside_click.title')"
    :description="__('docs/sheet.outside_click.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.outside_click.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click.stop="$dispatch('open-sheet', 'sheet-outside-clean')">
    Open Without Backdrop
</\vibe:button>
<\vibe:button variant="primary" @click="$dispatch('open-sheet', 'sheet-outside-backdrop')">
    Open With Backdrop
</\vibe:button>

<\vibe:sheet
    id="sheet-outside-clean"
    position="right"
    layout="fixed"
    :defaultSize="300"
    :closeOnOutsideClick="true"
    :backdrop="false"
>
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Floating Inspector</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-2 text-xs text-muted-foreground">
        <p>Click outside anywhere to dismiss without dimming the canvas.</p>
    </\vibe:sheet.content>
</\vibe:sheet>

<\vibe:sheet
    id="sheet-outside-backdrop"
    position="right"
    layout="fixed"
    :closeOnOutsideClick="true"
    :backdrop="true"
    size="sm"
>
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Modal Drawer</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="text-sm text-muted-foreground space-y-2">
        <p>Click the blurred backdrop or press Escape to close.</p>
    </\vibe:sheet.content>
    <\vibe:sheet.footer>
        <\vibe:button variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button variant="secondary" @click.stop="$dispatch('open-sheet', 'sheet-outside-clean-live')">
                {{ __('docs/sheet.outside_click.btn_open_clean') }}
            </vibe:button>

            <vibe:button variant="primary" @click="$dispatch('open-sheet', 'sheet-outside-backdrop-live')">
                {{ __('docs/sheet.outside_click.btn_open_backdrop') }}
            </vibe:button>

            <vibe:sheet
                id="sheet-outside-clean-live"
                position="right"
                layout="fixed"
                :defaultSize="300"
                :closeOnOutsideClick="true"
                :backdrop="false"
            >
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.outside_click.panel_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-2 text-xs text-muted-foreground">
                    <p>{!! \App\Support\DocsText::inline(__('docs/sheet.outside_click.panel_desc')) !!}</p>
                    <p class="text-foreground">{{ __('docs/sheet.interactive.click_outside_fold') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>

            <vibe:sheet
                id="sheet-outside-backdrop-live"
                position="right"
                layout="fixed"
                :closeOnOutsideClick="true"
                :backdrop="true"
                size="sm"
            >
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.outside_click.drawer_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="text-sm text-muted-foreground space-y-2">
                    <p>{{ __('docs/sheet.outside_click.drawer_desc') }}</p>
                    <p class="text-foreground">{{ __('docs/sheet.interactive.click_backdrop_tip') }}</p>
                </vibe:sheet.content>
                <vibe:sheet.footer>
                    <vibe:button variant="secondary" @click="close">{{ __('docs/sheet.outside_click.btn_close') }}</vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- LocalStorage Persistence --}}
<x-docs.ui.section
    id="persistence"
    :title="__('docs/sheet.persist.title')"
    :description="__('docs/sheet.persist.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.persist.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'demo-sheet-persist')">
    Toggle Persistent Sheet
</\vibe:button>
<\vibe:button
    variant="secondary"
    @click="localStorage.removeItem('vibe_sheet_demo-sheet-persist'); $vibe.toast.info('Saved state cleared.')"
>
    Reset Saved State
</\vibe:button>

<\vibe:sheet id="demo-sheet-persist" position="right" layout="fixed" :persist="true" :resizable="true" size="sm">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Persistent Drawer</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Open/collapsed state and width persist in localStorage.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:button variant="secondary" @click="$dispatch('toggle-sheet', 'demo-sheet-persist-live')">
                {{ __('docs/sheet.persist.btn_toggle') }}
            </vibe:button>
            <vibe:button
                variant="secondary"
                @click="localStorage.removeItem('vibe_sheet_demo-sheet-persist-live'); $vibe.toast.info(@js(__('docs/sheet.persist.reset_toast')))"
            >
                {{ __('docs/sheet.persist.reset_btn') }}
            </vibe:button>

            <vibe:sheet id="demo-sheet-persist-live" position="right" layout="fixed" :persist="true" :resizable="true" size="sm">
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.persist.sheet_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content>
                    <p class="text-sm text-muted-foreground leading-relaxed">{{ __('docs/sheet.persist.sheet_desc') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Animations & Non-Dismissible --}}
<x-docs.ui.section
    id="animations"
    :title="__('docs/sheet.animations.title')"
    :description="__('docs/sheet.animations.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.animations.preview_title')">
        <vibe:preview.code>
<\vibe:button type="button" variant="secondary" class="font-mono text-xs" @click="$dispatch('open-sheet', 'demo-sheet-animation')">pop</\vibe:button>
<\vibe:button type="button" variant="destructive" @click="$dispatch('open-sheet', 'demo-sheet-locked')">Non-Dismissible</\vibe:button>

<\vibe:sheet id="demo-sheet-animation" position="right" animation="pop" :defaultSize="340">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-foreground">Animated Drawer</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-3">
        <p class="text-xs text-muted-foreground leading-relaxed">Supports slide, pop, bounce, pulse, wobble, and shake presets.</p>
        <div class="p-3 rounded-lg bg-muted/50 border border-border text-xs">
            <span class="text-muted-foreground">Active:</span>
            <\vibe:badge variant="secondary" class="ml-1 font-mono" x-text="normalizedAnimation || animation || 'default'" />
        </div>
    </\vibe:sheet.content>
    <\vibe:sheet.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>

<\vibe:sheet id="demo-sheet-locked" position="right" animation="slide" :dismissible="false" :dismissibleButton="false" :defaultSize="340">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-destructive">Non-Dismissible</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content>
        <p class="text-xs text-muted-foreground leading-relaxed">Use the explicit Close button below to exit.</p>
    </\vibe:sheet.content>
    <\vibe:sheet.footer>
        <\vibe:button type="button" variant="destructive" @click="close">Close</\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div
            class="flex flex-wrap items-center justify-center gap-2.5"
            x-data="{
                selectedAnim: 'slide',
                openPreset(anim) {
                    this.selectedAnim = anim;
                    const sheetEl = document.getElementById('demo-sheet-animation-live');
                    const data = sheetEl && window.Alpine ? window.Alpine.$data(sheetEl) : null;
                    if (data) {
                        data.animation = anim;
                        if (data.state !== 'collapsed') {
                            data.state = 'collapsed';
                            this.$nextTick(() => {
                                data.lastTriggerTime = Date.now();
                                data.state = 'expanded';
                            });
                            return;
                        }
                    }
                    this.$dispatch('open-sheet', 'demo-sheet-animation-live');
                }
            }"
        >
            @foreach (['slide', 'pop', 'bounce', 'pulse', 'wobble', 'shake'] as $preset)
                <vibe:button type="button" variant="secondary" class="font-mono text-xs" @click="openPreset('{{ $preset }}')">
                    {{ $preset }}
                </vibe:button>
            @endforeach

            <vibe:button type="button" variant="destructive" @click="$dispatch('open-sheet', 'demo-sheet-locked-live')">
                {{ __('docs/sheet.animations.locked_btn') }}
            </vibe:button>

            <vibe:sheet id="demo-sheet-animation-live" position="right" animation="slide" :defaultSize="340">
                <vibe:sheet.header>
                    <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.animations.panel_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-3">
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/sheet.animations.panel_desc') }}</p>
                    <div class="p-3 rounded-lg bg-muted/50 border border-border text-xs">
                        <span class="text-muted-foreground">{{ __('docs/sheet.animations.active_label') }}:</span>
                        <vibe:badge variant="secondary" class="ml-1 font-mono" x-text="normalizedAnimation || animation || 'default'" />
                    </div>
                </vibe:sheet.content>
                <vibe:sheet.footer>
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/sheet.animations.btn_close') }}</vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>

            <vibe:sheet id="demo-sheet-locked-live" position="right" animation="slide" :dismissible="false" :dismissibleButton="false" :defaultSize="340">
                <vibe:sheet.header>
                    <p class="font-semibold text-sm text-destructive">{{ __('docs/sheet.animations.locked_btn') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/sheet.animations.locked_hint') }}</p>
                </vibe:sheet.content>
                <vibe:sheet.footer>
                    <vibe:button type="button" variant="destructive" @click="close">{{ __('docs/sheet.animations.btn_close') }}</vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Programmatic Control --}}
<x-docs.ui.section
    id="programmatic-control"
    :title="__('docs/sheet.programmatic.title')"
    :description="__('docs/sheet.programmatic.desc')"
    divider
>
    <vibe:preview :title="__('docs/sheet.programmatic.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.sheet('demo-sheet-remote').toggle()">Toggle</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.sheet('demo-sheet-remote').show()">Show</\vibe:button>
<\vibe:button variant="secondary" @click="$vibe.sheets.close()">Close All</\vibe:button>

<\vibe:sheet id="demo-sheet-remote" position="right" size="sm">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm">Remote-Controlled Sheet</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="text-sm text-muted-foreground space-y-2">
        <p>Controlled via the <code>$vibe.sheet(id)</code> imperative API.</p>
    </\vibe:sheet.content>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="w-full flex flex-wrap items-center justify-center gap-2.5">
            <vibe:button variant="primary" @click="$vibe.sheet('demo-sheet-remote-live').toggle()">
                {{ __('docs/sheet.programmatic.toggle_btn') }}
            </vibe:button>
            <vibe:button variant="secondary" @click="$vibe.sheet('demo-sheet-remote-live').show()">
                {{ __('docs/sheet.programmatic.show_btn') }}
            </vibe:button>
            <vibe:button variant="secondary" @click="$vibe.sheets.close()">
                {{ __('docs/sheet.programmatic.close_all_btn') }}
            </vibe:button>

            <vibe:sheet id="demo-sheet-remote-live" position="right" size="sm">
                <vibe:sheet.header>
                    <p class="font-semibold text-sm">{{ __('docs/sheet.programmatic.panel_title') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="text-sm text-muted-foreground space-y-2">
                    <p>{!! \App\Support\DocsText::inline(__('docs/sheet.programmatic.panel_desc')) !!}</p>
                    <p>{{ __('docs/sheet.programmatic.hint') }}</p>
                </vibe:sheet.content>
            </vibe:sheet>
        </div>
    </vibe:preview>
</x-docs.ui.section>
