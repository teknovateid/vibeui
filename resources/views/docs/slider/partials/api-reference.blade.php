<x-docs.ui.section
    id="referensi-api"
    :title="__('docs/slider.props.title')"
    :description="__('docs/slider.props.desc')"
    :divider="false"
>
    <div class="space-y-8">
        <div class="space-y-3">
            <h3 id="api-slider-core" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.slider_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['id', 'string | null', 'auto', __('docs/slider.props_items.id')],
                ['label', 'string | null', 'localized', __('docs/slider.props_items.label')],
                ['value', 'int | null', 'null', __('docs/slider.props_items.value')],
                ['default', 'int', '0', __('docs/slider.props_items.default')],
                ['cols', 'int | string | array', '1', __('docs/slider.props_items.cols')],
                ['gap', 'string', '\'md\'', __('docs/slider.props_items.gap')],
                ['step', 'int | string', '1', __('docs/slider.props_items.step')],
                ['orientation', '\'horizontal\' | \'vertical\'', '\'horizontal\'', __('docs/slider.props_items.orientation')],
                ['align', '\'start\' | \'center\' | \'end\'', '\'start\'', __('docs/slider.props_items.align')],
                ['snap', '\'mandatory\' | \'proximity\' | \'none\'', '\'mandatory\'', __('docs/slider.props_items.snap')],
                ['peek', 'bool | string', 'false', __('docs/slider.props_items.peek')],
                ['aspect', 'string | null', 'null', __('docs/slider.props_items.aspect')],
                ['variant', '\'default\' | \'card\' | \'elevated\' | \'muted\' | \'flush\'', '\'default\'', __('docs/slider.props_items.variant')],
                ['effect', '\'slide\' | \'fade\' | \'zoom-fade\' | \'slide-up\' | \'ken-burns\' | \'scale\' | \'coverflow\' | \'lift\'', '\'slide\'', __('docs/slider.props_items.effect')],
                ['duration', 'int | string | null', 'null', __('docs/slider.props_items.duration')],
                ['loop', 'bool', 'false', __('docs/slider.props_items.loop')],
                ['draggable', 'bool', 'true', __('docs/slider.props_items.draggable')],
                ['autoplay', 'bool | int', 'false', __('docs/slider.props_items.autoplay')],
                ['pauseOnHover', 'bool', 'true', __('docs/slider.props_items.pauseOnHover')],
                ['pauseOnFocus', 'bool', 'true', __('docs/slider.props_items.pauseOnFocus')],
                ['playButton', '\'auto\' | bool', '\'auto\'', __('docs/slider.props_items.playButton')],
                ['keyboard', 'bool', 'false', __('docs/slider.props_items.keyboard')],
                ['fullscreen', 'bool', 'false', __('docs/slider.props_items.fullscreen')],
                ['fullscreenPosition', '\'media\' | \'top-right\' | \'top-left\' | \'controls\' | \'custom\' | \'none\'', '\'media\'', __('docs/slider.props_items.fullscreenPosition')],
                ['fullscreenSync', 'bool', 'true', __('docs/slider.props_items.fullscreenSync')],
                ['group', 'string | null', 'slider id', __('docs/slider.props_items.group')],
                ['zoom', 'bool', 'false', __('docs/slider.props_items.zoom')],
                ['controls', '\'hover\' | bool', '\'hover\'', __('docs/slider.props_items.controls')],
                ['controlsPosition', '\'inside\' | \'outside\' | \'top-right\' | \'bottom-right\' | \'bottom-between\'', '\'inside\'', __('docs/slider.props_items.controlsPosition')],
                ['controlsVariant', 'string', '\'surface\'', __('docs/slider.props_items.controlsVariant')],
                ['controlsSize', 'string | null', 'null', __('docs/slider.props_items.controlsSize')],
                ['prevLabel', 'string | null', 'localized', __('docs/slider.props_items.prevLabel')],
                ['nextLabel', 'string | null', 'localized', __('docs/slider.props_items.nextLabel')],
                ['counter', 'bool', 'false', __('docs/slider.props_items.counter')],
                ['counterPosition', '\'auto\' | \'top-left\' | \'top-right\' | \'bottom-right\' | \'controls\'', '\'auto\'', __('docs/slider.props_items.counterPosition')],
                ['indicators', '\'dots\' | \'pills\' | \'bars\' | \'numbers\' | \'fraction\' | \'progress\' | \'thumbnails\' | \'none\' | bool', '\'dots\'', __('docs/slider.props_items.indicators')],
                ['indicatorsPosition', '\'bottom\' | \'bottom-inside\' | \'top\' | \'top-inside\' | \'left\' | \'left-inside\' | \'right\' | \'right-inside\'', '\'bottom\'', __('docs/slider.props_items.indicatorsPosition')],
                ['indicatorVariant', '\'primary\' | \'light\' | \'dark\' | \'muted\'', '\'primary\'', __('docs/slider.props_items.indicatorVariant')],
                ['items', 'array | null', 'null', __('docs/slider.props_items.items')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-classes" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.slider_classes_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['trackClass', 'string | null', 'null', __('docs/slider.props_items.trackClass')],
                ['viewportClass', 'string | null', 'null', __('docs/slider.props_items.viewportClass')],
                ['controlsClass', 'string | null', 'null', __('docs/slider.props_items.controlsClass')],
                ['prevClass', 'string | null', 'null', __('docs/slider.props_items.prevClass')],
                ['nextClass', 'string | null', 'null', __('docs/slider.props_items.nextClass')],
                ['indicatorsClass', 'string | null', 'null', __('docs/slider.props_items.indicatorsClass')],
                ['indicatorClass', 'string | null', 'null', __('docs/slider.props_items.indicatorClass')],
                ['activeIndicatorClass', 'string | null', 'null', __('docs/slider.props_items.activeIndicatorClass')],
                ['counterClass', 'string | null', 'null', __('docs/slider.props_items.counterClass')],
                ['fullscreenClass', 'string | null', 'null', __('docs/slider.props_items.fullscreenClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-item" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.item_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['src', 'string | null', 'null', __('docs/slider.props_items.item_src')],
                ['previewSrc', 'string | null', 'null', __('docs/slider.props_items.item_previewSrc')],
                ['video', 'string | null', 'null', __('docs/slider.props_items.item_video')],
                ['poster', 'string | null', 'null', __('docs/slider.props_items.item_poster')],
                ['videoType', 'string | null', 'inferred', __('docs/slider.props_items.item_videoType')],
                ['muted', 'bool', 'true', __('docs/slider.props_items.item_muted')],
                ['loopVideo', 'bool', 'true', __('docs/slider.props_items.item_loopVideo')],
                ['videoControls', 'bool', 'false', __('docs/slider.props_items.item_videoControls')],
                ['autoplayVideo', 'bool', 'true', __('docs/slider.props_items.item_autoplayVideo')],
                ['playsinline', 'bool', 'true', __('docs/slider.props_items.item_playsinline')],
                ['videoWidth', 'int', '1280', __('docs/slider.props_items.item_videoWidth')],
                ['videoHeight', 'int', '720', __('docs/slider.props_items.item_videoHeight')],
                ['trackSrc', 'string | null', 'null', __('docs/slider.props_items.item_trackSrc')],
                ['trackLabel', 'string', '\'Captions\'', __('docs/slider.props_items.item_trackLabel')],
                ['trackSrclang', 'string', '\'en\'', __('docs/slider.props_items.item_trackSrclang')],
                ['alt', 'string', '\'\'', __('docs/slider.props_items.item_alt')],
                ['fallback', 'string | null', 'null', __('docs/slider.props_items.item_fallback')],
                ['lazy', 'bool', 'true', __('docs/slider.props_items.item_lazy')],
                ['priority', 'bool', 'false', __('docs/slider.props_items.item_priority')],
                ['skeleton', 'bool', 'true', __('docs/slider.props_items.item_skeleton')],
                ['zoom', 'bool | null', 'null', __('docs/slider.props_items.item_zoom')],
                ['fullscreen', 'bool | null', 'null', __('docs/slider.props_items.item_fullscreen')],
                ['group', 'string | null', 'null', __('docs/slider.props_items.item_group')],
                ['title', 'string | null', 'null', __('docs/slider.props_items.item_title')],
                ['subtitle', 'string | null', 'null', __('docs/slider.props_items.item_subtitle')],
                ['description', 'string | null', 'null', __('docs/slider.props_items.item_description')],
                ['badge', 'string | null', 'null', __('docs/slider.props_items.item_badge')],
                ['badgeVariant', 'string', '\'primary\'', __('docs/slider.props_items.item_badgeVariant')],
                ['caption', 'string | null', 'null', __('docs/slider.props_items.item_caption')],
                ['textPosition', '\'overlay-bottom\' | \'overlay-center\' | \'overlay-top\' | \'card\' | \'none\'', '\'overlay-bottom\'', __('docs/slider.props_items.item_textPosition')],
                ['textAlign', '\'left\' | \'center\' | \'right\'', '\'left\'', __('docs/slider.props_items.item_textAlign')],
                ['scrim', 'bool', 'false', __('docs/slider.props_items.item_scrim')],
                ['href', 'string | null', 'null', __('docs/slider.props_items.item_href')],
                ['navigate', 'bool | null', 'null', __('docs/slider.props_items.item_navigate')],
                ['label', 'string | null', 'null', __('docs/slider.props_items.item_label')],
                ['thumb', 'string | null', 'null', __('docs/slider.props_items.item_thumb')],
                ['aspect', 'string | null', 'null', __('docs/slider.props_items.item_aspect')],
                ['imgClass', 'string', '\'w-full h-full object-cover\'', __('docs/slider.props_items.item_imgClass')],
                ['videoClass', 'string | null', 'null', __('docs/slider.props_items.item_videoClass')],
                ['mediaClass', 'string | null', 'null', __('docs/slider.props_items.item_mediaClass')],
                ['contentClass', 'string | null', 'null', __('docs/slider.props_items.item_contentClass')],
                ['overlayClass', 'string | null', 'null', __('docs/slider.props_items.item_overlayClass')],
                ['titleClass', 'string | null', 'null', __('docs/slider.props_items.item_titleClass')],
                ['descriptionClass', 'string | null', 'null', __('docs/slider.props_items.item_descriptionClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-subcomponents" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.sub_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :headers="[__('docs/common.table.prop'), __('docs/common.table.description')]" :items="[
                ['<' . 'vibe:slider.item>', __('docs/slider.subcomponents_items.item')],
                ['<' . 'vibe:slider.caption>', __('docs/slider.subcomponents_items.caption')],
                ['<' . 'vibe:slider.prev>', __('docs/slider.subcomponents_items.prev')],
                ['<' . 'vibe:slider.next>', __('docs/slider.subcomponents_items.next')],
                ['<' . 'vibe:slider.indicators>', __('docs/slider.subcomponents_items.indicators')],
                ['<' . 'vibe:slider.fullscreen>', __('docs/slider.subcomponents_items.fullscreen')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-caption" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.sub_caption_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['title', 'string | null', 'null', __('docs/slider.props_items.cap_title')],
                ['subtitle', 'string | null', 'null', __('docs/slider.props_items.cap_subtitle')],
                ['description', 'string | null', 'null', __('docs/slider.props_items.cap_description')],
                ['badge', 'string | null', 'null', __('docs/slider.props_items.cap_badge')],
                ['badgeVariant', 'string', '\'primary\'', __('docs/slider.props_items.cap_badgeVariant')],
                ['position', '\'card\' | \'overlay-bottom\' | \'overlay-center\' | \'overlay-top\' | \'none\'', '\'card\'', __('docs/slider.props_items.cap_position')],
                ['align', '\'left\' | \'center\' | \'right\'', '\'left\'', __('docs/slider.props_items.cap_align')],
                ['scrim', 'bool', 'false', __('docs/slider.props_items.cap_scrim')],
                ['badgeClass', 'string | null', 'null', __('docs/slider.props_items.cap_badgeClass')],
                ['titleClass', 'string | null', 'null', __('docs/slider.props_items.cap_titleClass')],
                ['descriptionClass', 'string | null', 'null', __('docs/slider.props_items.cap_descriptionClass')],
                ['actionsClass', 'string | null', 'null', __('docs/slider.props_items.cap_actionsClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-controls" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.sub_controls_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['variant', 'string', '\'surface\'', __('docs/slider.props_items.sub_btn_variant')],
                ['size', 'string | null', 'null', __('docs/slider.props_items.sub_btn_size')],
                ['label', 'string | null', 'localized', __('docs/slider.props_items.sub_btn_label')],
                ['index', 'int | null', 'null', __('docs/slider.props_items.sub_btn_index')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-indicators" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.sub_indicators_title') }}</h3>
            <x-docs.ui.props-table :items="[
                ['type', '\'dots\' | \'pills\' | \'bars\' | \'numbers\' | \'fraction\' | \'progress\' | \'thumbnails\'', '\'dots\'', __('docs/slider.props_items.sub_ind_type')],
                ['variant', '\'primary\' | \'light\' | \'dark\' | \'muted\'', '\'primary\'', __('docs/slider.props_items.sub_ind_variant')],
                ['orientation', '\'horizontal\' | \'vertical\'', '\'horizontal\'', __('docs/slider.props_items.sub_ind_orientation')],
                ['indicatorClass', 'string | null', 'null', __('docs/slider.props_items.sub_ind_indicatorClass')],
                ['activeClass', 'string | null', 'null', __('docs/slider.props_items.sub_ind_activeClass')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-slots" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="[
                ['default', __('docs/slider.slots_items.default')],
                ['header', __('docs/slider.slots_items.header')],
                ['prev', __('docs/slider.slots_items.prev')],
                ['next', __('docs/slider.slots_items.next')],
                ['controls', __('docs/slider.slots_items.controls')],
                ['indicators', __('docs/slider.slots_items.indicators')],
                ['playButton', __('docs/slider.slots_items.playButton')],
                ['fullscreenButton', __('docs/slider.slots_items.fullscreenButton')],
                ['footer', __('docs/slider.slots_items.footer')],
                ['media (item)', __('docs/slider.slots_items.item_media')],
                ['overlay (item)', __('docs/slider.slots_items.item_overlay')],
                ['badge (item / caption)', __('docs/slider.slots_items.item_badge')],
                ['title (item / caption)', __('docs/slider.slots_items.item_title')],
                ['description (item / caption)', __('docs/slider.slots_items.item_description')],
                ['actions (item / caption)', __('docs/slider.slots_items.item_actions')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-methods" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.methods_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="[__('docs/slider.props.headers.member'), __('docs/slider.props.headers.signature'), __('docs/common.table.description')]" :items="[
                ['prev()', '() => void', __('docs/slider.methods_items.prev')],
                ['next()', '() => void', __('docs/slider.methods_items.next')],
                ['prevPage()', '() => void', __('docs/slider.methods_items.prevPage')],
                ['nextPage()', '() => void', __('docs/slider.methods_items.nextPage')],
                ['goTo(index, options?)', '(int, { instant?, announce?, fromMarker? }) => void', __('docs/slider.methods_items.goTo')],
                ['setEffect(effect)', '(string) => void', __('docs/slider.methods_items.setEffect')],
                ['setDuration(value)', '(int | string | null) => void', __('docs/slider.methods_items.setDuration')],
                ['setAutoplay(ms)', '(int | bool) => void', __('docs/slider.methods_items.setAutoplay')],
                ['startAutoplay()', '() => void', __('docs/slider.methods_items.startAutoplay')],
                ['stopAutoplay()', '() => void', __('docs/slider.methods_items.stopAutoplay')],
                ['toggleAutoplay()', '() => void', __('docs/slider.methods_items.toggleAutoplay')],
                ['openFullscreen(index?, triggerEl?)', '(int | null, Element | null) => void', __('docs/slider.methods_items.openFullscreen')],
                ['activeIndex', 'int', __('docs/slider.methods_items.activeIndex')],
                ['settledIndex', 'int', __('docs/slider.methods_items.settledIndex')],
                ['totalSlides', 'int', __('docs/slider.methods_items.totalSlides')],
                ['canPrev', 'bool', __('docs/slider.methods_items.canPrev')],
                ['canNext', 'bool', __('docs/slider.methods_items.canNext')],
                ['isPlaying', 'bool', __('docs/slider.methods_items.isPlaying')],
                ['autoplayInterval', 'int', __('docs/slider.methods_items.autoplayInterval')],
                ['effect', 'string', __('docs/slider.methods_items.effect')],
                ['duration', 'int | string | null', __('docs/slider.methods_items.duration')],
                ['scrollProgress', 'float', __('docs/slider.methods_items.scrollProgress')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-events" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="[
                ['slider-change', '{ id, index, total }', __('docs/slider.events_items.slider_change')],
            ]" />
        </div>

        <div class="space-y-3">
            <h3 id="api-slider-css-vars" class="text-base font-semibold text-foreground">{{ __('docs/slider.props.css_vars_title') }}</h3>
            <x-docs.ui.props-table mode="events" :headers="[__('docs/slider.props.headers.var'), __('docs/slider.props.headers.scope'), __('docs/common.table.description')]" :items="[
                ['--vibe-slider-cols (-sm..-2xl)', '.vibe-slider-track / 1', __('docs/slider.css_vars_items.cols')],
                ['--vibe-slider-gap', '.vibe-slider-track / 1rem', __('docs/slider.css_vars_items.gap')],
                ['--vibe-slider-peek', '.vibe-slider-track / 0px', __('docs/slider.css_vars_items.peek')],
                ['--vibe-slider-align', '.vibe-slider-track / start', __('docs/slider.css_vars_items.align')],
                ['--vibe-slider-duration', '.vibe-slider-track / 350ms / 6.5s', __('docs/slider.css_vars_items.duration')],
                ['--vibe-slider-aspect', '.vibe-slider-media-aspect / null', __('docs/slider.css_vars_items.aspect')],
            ]" />
        </div>
    </div>
</x-docs.ui.section>
