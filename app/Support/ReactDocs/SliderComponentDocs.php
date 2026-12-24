<?php

namespace App\Support\ReactDocs;

final class SliderComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.slider.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Slider>',
            'installSlug' => 'slider',
            'heroPreview' => [
                'demo' => 'slider-overview',
                'code' => <<<'TSX'
import { Badge, Slider } from '@teknovate/vibeui';

export function SliderOverview() {
  return (
    <Slider cols={2} gap="md" variant="card" controls markers loop label="Featured releases carousel">
      {[1, 2, 3, 4].map((num) => (
        <div key={num} className="rounded-lg border border-border bg-card p-5 space-y-1.5">
          <Badge variant="outline" size="xs" className="font-mono">Slide 0{num}</Badge>
          <p className="font-semibold text-sm">Release Module #{num}</p>
          <p className="text-xs text-muted-foreground">Native CSS scroll-snap carousel with zero layout shift.</p>
        </div>
      ))}
    </Slider>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.slider.usage.desc',
                'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function Example() {
  return (
    <Slider cols={2} gap="md" label="Gallery">
      <SliderItem src="/images/slide-1.jpg" title="First Slide" aspectRatio="video" />
      <SliderItem src="/images/slide-2.jpg" title="Second Slide" aspectRatio="video" />
    </Slider>
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'basic-lightbox',
                    'titleKey' => 'components.slider.sections.basic_lightbox.title',
                    'descKey' => 'components.slider.sections.basic_lightbox.desc',
                    'demo' => 'slider-basic-lightbox',
                    'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function BasicMediaSlider() {
  return (
    <Slider fullscreen keyboard loop label="Featured media with fullscreen lightbox">
      <SliderItem
        src="/images/valley-900.jpg"
        previewSrc="/images/valley-1600.jpg"
        title="Yosemite Valley Reflection"
        badge="Featured"
        scrim
        priority
        aspectRatio="video"
      />
      <SliderItem src="/images/ridge.jpg" title="Fog Over Alpine Ridge" scrim aspectRatio="video" />
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'columns-peek',
                    'titleKey' => 'components.slider.sections.columns_peek.title',
                    'descKey' => 'components.slider.sections.columns_peek.desc',
                    'demo' => 'slider-columns-peek',
                    'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function MultiColumnPeekSlider({ cards }) {
  return (
    <Slider
      cols={{ base: 1, sm: 2, lg: 3 }}
      gap="md"
      peek="2.25rem"
      step="page"
      indicators="pills"
      label="Responsive multi-column showcase"
    >
      {cards.map((item) => (
        <SliderItem key={item.title} src={item.img} title={item.title} badge={item.tag} textPosition="card" aspectRatio="4/3" />
      ))}
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'text-overlays',
                    'titleKey' => 'components.slider.sections.text_overlays.title',
                    'descKey' => 'components.slider.sections.text_overlays.desc',
                    'previews' => [
                        [
                            'titleKey' => 'components.slider.sections.text_overlays.overlay_title',
                            'demo' => 'slider-overlays',
                            'code' => '<Slider><SliderItem src="/img.jpg" title="Bottom" textPosition="overlay-bottom" scrim /></Slider>',
                        ],
                        [
                            'titleKey' => 'components.slider.sections.text_overlays.caption_title',
                            'demo' => 'slider-captions',
                            'code' => '<Slider cols={2}><SliderItem>...<SliderCaption>Powered by &lt;SliderCaption&gt;</SliderCaption></SliderItem></Slider>',
                        ],
                    ],
                ],
                [
                    'id' => 'controls-indicators',
                    'titleKey' => 'components.slider.sections.controls_indicators.title',
                    'descKey' => 'components.slider.sections.controls_indicators.desc',
                    'demo' => 'slider-indicators',
                    'code' => <<<'TSX'
import { Slider, SliderFullscreen, SliderIndicators, SliderItem, SliderNext, SliderPrev } from '@teknovate/vibeui';

export function CustomControlsSlider({ slides }) {
  return (
    <Slider
      indicators="pills"
      indicatorsPosition="bottom"
      controlsPosition="sides"
      indicatorVariant="primary"
      thumbnails={slides}
      fullscreen
    >
      {slides.map((s) => (
        <SliderItem key={s.title} src={s.src} alt={s.alt} title={s.title} scrim aspectRatio="video" />
      ))}
      <SliderPrev />
      <SliderNext />
      <SliderIndicators />
      <SliderFullscreen />
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'effects',
                    'titleKey' => 'components.slider.sections.effects.title',
                    'descKey' => 'components.slider.sections.effects.desc',
                    'demo' => 'slider-effects',
                    'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function AnimatedEffectSlider() {
  return (
    <Slider effect="ken-burns" duration={500} controls="always" loop>
      <SliderItem src="/images/slide-1.jpg" title="Ken Burns Zoom Drift" scrim aspectRatio="video" />
      <SliderItem src="/images/slide-2.jpg" title="Crossfade Transition" scrim aspectRatio="video" />
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'video-media',
                    'titleKey' => 'components.slider.sections.video_media.title',
                    'descKey' => 'components.slider.sections.video_media.desc',
                    'demo' => 'slider-video',
                    'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function VideoCarousel() {
  return (
    <Slider fullscreen keyboard indicators="thumbnails" label="Video carousel">
      <SliderItem
        video="/videos/flower.mp4"
        poster="/images/flower-poster.jpg"
        muted
        loopVideo
        autoplayVideo
        playsinline
        title="Flower Timelapse (MP4)"
        scrim
        aspectRatio="video"
      />
      <SliderItem video="/videos/trailer.mp4" poster="/images/poster.jpg" muted videoControls autoplayVideo={false} playsinline aspectRatio="video" />
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'autoplay-loop',
                    'titleKey' => 'components.slider.sections.autoplay_loop.title',
                    'descKey' => 'components.slider.sections.autoplay_loop.desc',
                    'demo' => 'slider-autoplay',
                    'code' => <<<'TSX'
import { Slider, SliderItem } from '@teknovate/vibeui';

export function AutoplaySlider({ slides }) {
  return (
    <Slider autoplay={2800} duration={600} pauseOnHover pauseOnFocus playButton loop>
      {slides.map((s) => (
        <SliderItem key={s.title} src={s.src} title={s.title} scrim aspectRatio="video" />
      ))}
    </Slider>
  );
}
TSX,
                ],
                [
                    'id' => 'variants',
                    'titleKey' => 'components.slider.sections.variants.title',
                    'descKey' => 'components.slider.sections.variants.desc',
                    'previews' => [
                        ['title' => 'variant="default"', 'demo' => 'slider-variant-default', 'code' => '<Slider variant="default"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                        ['title' => 'variant="card"', 'demo' => 'slider-variant-card', 'code' => '<Slider variant="card"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                        ['title' => 'variant="flush"', 'demo' => 'slider-variant-flush', 'code' => '<Slider variant="flush"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                        ['title' => 'variant="elevated"', 'demo' => 'slider-variant-elevated', 'code' => '<Slider variant="elevated"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                        ['title' => 'variant="muted"', 'demo' => 'slider-variant-muted', 'code' => '<Slider variant="muted"><div className="p-6">Slide 1</div><div className="p-6">Slide 2</div></Slider>'],
                    ],
                ],
                [
                    'id' => 'items-shorthand',
                    'titleKey' => 'components.slider.sections.items_shorthand.title',
                    'descKey' => 'components.slider.sections.items_shorthand.desc',
                    'previews' => [
                        [
                            'titleKey' => 'components.slider.sections.items_shorthand.shorthand_title',
                            'demo' => 'slider-items-shorthand',
                            'code' => '<Slider counter defaultValue={1} fullscreen items={[{ id: "s1", src: "/img.jpg", title: "Linked", href: "#controls-indicators", scrim: true }]} />',
                        ],
                        [
                            'titleKey' => 'components.slider.sections.items_shorthand.options_title',
                            'demo' => 'slider-options',
                            'code' => '<Slider cols={2} gap="sm" variant="card" controls="hover" loop={false}>...</Slider>',
                        ],
                    ],
                ],
                [
                    'id' => 'keyboard-vertical',
                    'titleKey' => 'components.slider.sections.keyboard_vertical.title',
                    'descKey' => 'components.slider.sections.keyboard_vertical.desc',
                    'demo' => 'slider-keyboard-vertical',
                    'code' => <<<'TSX'
import { Button, ButtonGroup, Slider, SliderItem, useSlider } from '@teknovate/vibeui';

function ExternalHud() {
  const { activeIndex, totalSlides, prev, next } = useSlider();
  return (
    <ButtonGroup>
      <Button variant="secondary" onClick={prev}>Prev ({activeIndex + 1}/{totalSlides})</Button>
      <Button variant="secondary" onClick={next}>Next</Button>
    </ButtonGroup>
  );
}

export function VerticalKeyboardSlider({ slides }) {
  return (
    <Slider orientation="vertical" keyboard loop fullscreen onSlideChange={console.log}>
      <ExternalHud />
      {slides.map((s) => <SliderItem key={s.title} src={s.src} title={s.title} scrim className="h-56" />)}
    </Slider>
  );
}
TSX,
                    'tables' => [
                        [
                            'id' => 'slider-shortcuts-table',
                            'titleKey' => 'components.slider.sections.keyboard_vertical.shortcuts_title',
                            'headersKey' => 'components.slider.sections.keyboard_vertical.shortcuts_headers',
                            'items' => [
                                ['ArrowLeft / ArrowRight', 'components.slider.sections.keyboard_vertical.shortcuts.arrows_h'],
                                ['ArrowUp / ArrowDown', 'components.slider.sections.keyboard_vertical.shortcuts.arrows_v'],
                                ['Home / End', 'components.slider.sections.keyboard_vertical.shortcuts.home_end'],
                                ['Escape', 'components.slider.sections.keyboard_vertical.shortcuts.escape'],
                            ],
                        ],
                    ],
                ],
            ],
            'props' => [
                ['label', 'string', '—', 'components.slider.props.label'],
                ['items', 'SliderItemConfig[]', '—', 'components.slider.props.items'],
                ['cols', "number | 'auto' | SliderResponsiveCols", '1', 'components.slider.props.cols'],
                ['gap', "'none' | 'sm' | 'md' | 'lg'", "'md'", 'components.slider.props.gap'],
                ['variant', "'default' | 'card' | 'flush' | 'elevated' | 'muted'", "'default'", 'components.slider.props.variant'],
                ['effect', "'slide' | 'fade' | 'zoom-fade' | 'slide-up' | 'ken-burns' | 'scale' | 'coverflow' | 'lift'", "'slide'", 'components.slider.props.effect'],
                ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.slider.props.orientation'],
                ['align', "'start' | 'center' | 'end'", "'start'", 'components.slider.props.align'],
                ['snap', "'mandatory' | 'proximity' | 'none'", "'mandatory'", 'components.slider.props.snap'],
                ['peek', 'string', '—', 'components.slider.props.peek'],
                ['duration', 'number', '—', 'components.slider.props.duration'],
                ['step', "number | 'page'", '1', 'components.slider.props.step'],
                ['value', 'number', '—', 'components.slider.props.value'],
                ['defaultValue', 'number', '—', 'components.slider.props.defaultValue'],
                ['initial', 'number', '—', 'components.slider.props.initial'],
                ['loop', 'boolean', 'true', 'components.slider.props.loop'],
                ['autoplay', 'boolean | number', 'false', 'components.slider.props.autoplay'],
                ['pauseOnHover', 'boolean', 'true', 'components.slider.props.pauseOnHover'],
                ['pauseOnFocus', 'boolean', 'true', 'components.slider.props.pauseOnFocus'],
                ['playButton', "'auto' | boolean | ReactNode", "'auto'", 'components.slider.props.playButton'],
                ['controls', "boolean | 'hover' | 'always'", 'true', 'components.slider.props.controls'],
                ['controlsPosition', "'sides' | 'top-right' | 'bottom-right' | 'bottom-left' | 'bottom'", "'sides'", 'components.slider.props.controlsPosition'],
                ['indicators', "SliderIndicatorMode | boolean", '—', 'components.slider.props.indicators'],
                ['markers', 'boolean', 'true', 'components.slider.props.markers'],
                ['indicatorsPosition', "'bottom' | 'inside' | 'top'", "'bottom'", 'components.slider.props.indicatorsPosition'],
                ['indicatorVariant', "'default' | 'primary' | 'light' | 'dark'", "'default'", 'components.slider.props.indicatorVariant'],
                ['thumbnails', 'Array<string | SliderThumbnailItem>', '—', 'components.slider.props.thumbnails'],
                ['draggable', 'boolean', 'true', 'components.slider.props.draggable'],
                ['keyboard', 'boolean', 'false', 'components.slider.props.keyboard'],
                ['counter', 'boolean', 'false', 'components.slider.props.counter'],
                ['fullscreen', 'boolean', 'false', 'components.slider.props.fullscreen'],
                ['onSlideChange', '(index: number) => void', '—', 'components.slider.props.onSlideChange'],
                ['children', 'ReactNode', '—', 'components.slider.props.children'],
                ['className', 'string', '—', 'components.slider.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'slider-item-props',
                    'titleKey' => 'components.slider.propGroups.item.title',
                    'descKey' => 'components.slider.propGroups.item.desc',
                    'items' => [
                        ['src', 'string', '—', 'components.slider.propGroups.item.items.src'],
                        ['previewSrc', 'string', '—', 'components.slider.propGroups.item.items.previewSrc'],
                        ['alt', 'string', "''", 'components.slider.propGroups.item.items.alt'],
                        ['video', 'string', '—', 'components.slider.propGroups.item.items.video'],
                        ['poster', 'string', '—', 'components.slider.propGroups.item.items.poster'],
                        ['muted', 'boolean', 'true', 'components.slider.propGroups.item.items.muted'],
                        ['loopVideo', 'boolean', 'true', 'components.slider.propGroups.item.items.loopVideo'],
                        ['videoControls', 'boolean', 'false', 'components.slider.propGroups.item.items.videoControls'],
                        ['autoplayVideo', 'boolean', 'true', 'components.slider.propGroups.item.items.autoplayVideo'],
                        ['playsinline', 'boolean', 'true', 'components.slider.propGroups.item.items.playsinline'],
                        ['trackSrc', 'string', '—', 'components.slider.propGroups.item.items.trackSrc'],
                        ['title', 'ReactNode', '—', 'components.slider.propGroups.item.items.title'],
                        ['subtitle', 'ReactNode', '—', 'components.slider.propGroups.item.items.subtitle'],
                        ['description', 'ReactNode', '—', 'components.slider.propGroups.item.items.description'],
                        ['badge', 'ReactNode', '—', 'components.slider.propGroups.item.items.badge'],
                        ['badgeVariant', "'primary' | 'secondary' | 'success' | 'warning' | 'destructive'", "'primary'", 'components.slider.propGroups.item.items.badgeVariant'],
                        ['textPosition', "'overlay-bottom' | 'overlay-center' | 'overlay-top' | 'card' | 'none'", "'overlay-bottom'", 'components.slider.propGroups.item.items.textPosition'],
                        ['textAlign', "'left' | 'center' | 'right'", "'left'", 'components.slider.propGroups.item.items.textAlign'],
                        ['scrim', 'boolean', 'false', 'components.slider.propGroups.item.items.scrim'],
                        ['href', 'string', '—', 'components.slider.propGroups.item.items.href'],
                        ['aspectRatio', "'video' | 'square' | '4/3' | '16/9' | '3/2' | string", '—', 'components.slider.propGroups.item.items.aspectRatio'],
                        ['priority', 'boolean', 'false', 'components.slider.propGroups.item.items.priority'],
                    ],
                ],
                [
                    'id' => 'slider-subcomponents',
                    'titleKey' => 'components.slider.propGroups.subcomponents.title',
                    'descKey' => 'components.slider.propGroups.subcomponents.desc',
                    'headersKey' => 'components.slider.propGroups.subcomponents.headers',
                    'items' => [
                        ['SliderItem', 'src, video, title, caption, href, scrim...', 'components.slider.propGroups.subcomponents.items.SliderItem'],
                        ['SliderCaption', 'children, className', 'components.slider.propGroups.subcomponents.items.SliderCaption'],
                        ['SliderPrev', 'SliderNavButtonProps', 'components.slider.propGroups.subcomponents.items.SliderPrev'],
                        ['SliderNext', 'SliderNavButtonProps', 'components.slider.propGroups.subcomponents.items.SliderNext'],
                        ['SliderIndicators', 'HTMLAttributes<HTMLDivElement>', 'components.slider.propGroups.subcomponents.items.SliderIndicators'],
                        ['SliderFullscreen', 'SliderNavButtonProps', 'components.slider.propGroups.subcomponents.items.SliderFullscreen'],
                        ['useSlider', '() => SliderContextValue', 'components.slider.propGroups.subcomponents.items.useSlider'],
                    ],
                ],
            ],
        ];
    }
}
