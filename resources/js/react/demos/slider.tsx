import * as React from 'react';
import {
    Badge,
    Button,
    ButtonGroup,
    Slider,
    SliderCaption,
    SliderFullscreen,
    SliderIndicators,
    SliderItem,
    SliderNext,
    SliderPrev,
    useSlider,
    type SliderEffect,
    type SliderIndicatorMode,
    type SliderVariant,
} from '../index';

const MEDIA_SLIDES = [
    {
        src: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80',
        previewSrc: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1600&auto=format&fit=crop&q=85',
        alt: 'Alpine mountain valley reflection at dawn',
        title: 'Yosemite Valley Reflection',
        subtitle: 'Ultra-Crisp Landscape',
        badge: 'Featured',
        badgeVariant: 'primary' as const,
        description: 'Hardware-accelerated CSS scroll-snap carousel with Top-Layer lightbox zoom.',
    },
    {
        src: 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80',
        previewSrc: 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=1600&auto=format&fit=crop&q=85',
        alt: 'Misty mountain ridge at sunrise',
        title: 'Fog Over Alpine Ridge',
        subtitle: 'Zero-CLS Framing',
        badge: 'Series 02',
        badgeVariant: 'success' as const,
        description: 'Maintains rock-solid aspect ratio and automatic lazy offscreen decoding.',
    },
    {
        src: 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80',
        previewSrc: 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1600&auto=format&fit=crop&q=85',
        alt: 'Developer laptop workspace setup',
        title: 'Developer Workstation',
        subtitle: 'React 19 + TypeScript',
        badge: 'Engineering',
        badgeVariant: 'secondary' as const,
        description: 'Supports keyboard Arrow, Home/End navigation, drag pan, and fullscreen preview.',
    },
];

export function SliderOverviewDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider cols={2} gap="md" variant="card" controls markers loop label="Featured releases carousel">
                {[1, 2, 3, 4].map((num) => (
                    <div key={num} className="rounded-lg border border-border bg-card p-5 space-y-1.5">
                        <Badge variant="outline" size="xs" className="font-mono">Slide 0{num}</Badge>
                        <p className="font-semibold text-sm">Release Module #{num}</p>
                        <p className="text-xs text-muted-foreground">Native CSS scroll-snap carousel with zero layout shift.</p>
                    </div>
                ))}
            </Slider>
        </div>
    );
}

export function SliderBasicLightboxDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider fullscreen keyboard loop label="Featured media with fullscreen lightbox">
                {MEDIA_SLIDES.map((slide, idx) => (
                    <SliderItem
                        key={slide.title}
                        src={slide.src}
                        previewSrc={slide.previewSrc}
                        alt={slide.alt}
                        title={slide.title}
                        description={slide.description}
                        badge={slide.badge}
                        badgeVariant={slide.badgeVariant}
                        scrim
                        priority={idx === 0}
                        aspectRatio="video"
                    />
                ))}
            </Slider>
        </div>
    );
}

export function SliderColumnsPeekDemo() {
    const cards = [
        { img: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80', title: 'Architectural Villa', tag: 'Residential' },
        { img: 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80', title: 'Minimalist Living Room', tag: 'Interior' },
        { img: 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80', title: 'Warm Oak Kitchen', tag: 'Studio' },
        { img: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80', title: 'Natural Light Loft', tag: 'Workspace' },
    ];

    return (
        <div className="w-full max-w-2xl">
            <Slider
                cols={{ base: 1, sm: 2, lg: 3 }}
                gap="md"
                peek="2.25rem"
                step="page"
                indicators="pills"
                label="Multi-column property spaces with peek"
            >
                {cards.map((item) => (
                    <SliderItem
                        key={item.title}
                        src={item.img}
                        alt={item.title}
                        title={item.title}
                        badge={item.tag}
                        textPosition="card"
                        aspectRatio="4/3"
                    />
                ))}
            </Slider>
        </div>
    );
}

export function SliderOverlaysDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider controls="always" indicators="bars" label="Overlay caption positions and alignment">
                <SliderItem
                    src={MEDIA_SLIDES[0].src}
                    alt={MEDIA_SLIDES[0].alt}
                    title="Bottom Overlay + Scrim"
                    subtitle="textPosition='overlay-bottom'"
                    description="Readable dark gradient scrim placed only at the bottom edge."
                    badge="Bottom"
                    textPosition="overlay-bottom"
                    scrim
                    aspectRatio="video"
                />
                <SliderItem
                    src={MEDIA_SLIDES[1].src}
                    alt={MEDIA_SLIDES[1].alt}
                    title="Centered Hero Statement"
                    subtitle="textPosition='overlay-center'"
                    description="Centered alignment across the entire focal frame."
                    badge="Center"
                    textPosition="overlay-center"
                    textAlign="center"
                    scrim
                    aspectRatio="video"
                />
                <SliderItem
                    src={MEDIA_SLIDES[2].src}
                    alt={MEDIA_SLIDES[2].alt}
                    title="Top Right Corner Overlay"
                    subtitle="textPosition='overlay-top'"
                    description="Anchored cleanly to top right."
                    badge="Top"
                    textPosition="overlay-top"
                    textAlign="right"
                    scrim
                    aspectRatio="video"
                />
            </Slider>
        </div>
    );
}

export function SliderCaptionsDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider cols={2} gap="md" indicators="dots" label="Standalone card captions and SliderCaption">
                <SliderItem aspectRatio="4/3" className="rounded-xl overflow-hidden border border-border bg-card flex flex-col">
                    <div className="p-5 flex-1 flex flex-col justify-between gap-3">
                        <Badge variant="primary" size="xs">Composable</Badge>
                        <div>
                            <h4 className="font-semibold text-sm text-foreground">Zero-JS Scroll Snap Core</h4>
                            <p className="text-xs text-muted-foreground mt-1">Builds directly on browser scroll snapping with React state synchronization.</p>
                        </div>
                    </div>
                    <SliderCaption>Powered by &lt;SliderCaption&gt;</SliderCaption>
                </SliderItem>
                <SliderItem
                    src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80"
                    alt="Microchip circuit detail"
                    title="Hardware Accelerated"
                    subtitle="textPosition='card'"
                    description="Renders structured title and body copy neatly beneath media."
                    textPosition="card"
                    aspectRatio="4/3"
                />
            </Slider>
        </div>
    );
}

const INDICATOR_MODES: SliderIndicatorMode[] = ['dots', 'pills', 'bars', 'numbers', 'fraction', 'progress', 'thumbnails'];

export function SliderIndicatorsDemo() {
    const [indicatorMode, setIndicatorMode] = React.useState<SliderIndicatorMode>('pills');
    const [indPos, setIndPos] = React.useState<'bottom' | 'inside' | 'top'>('bottom');
    const [ctrlPos, setCtrlPos] = React.useState<'sides' | 'top-right' | 'bottom-right' | 'bottom'>('sides');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <div className="flex flex-wrap items-center gap-2">
                <ButtonGroup className="flex-wrap">
                    {INDICATOR_MODES.map((m) => (
                        <Button
                            key={m}
                            size="xs"
                            variant={indicatorMode === m ? 'primary' : 'secondary'}
                            onClick={() => setIndicatorMode(m)}
                        >
                            {m}
                        </Button>
                    ))}
                </ButtonGroup>
                <ButtonGroup>
                    {(['bottom', 'inside', 'top'] as const).map((pos) => (
                        <Button
                            key={pos}
                            size="xs"
                            variant={indPos === pos ? 'primary' : 'secondary'}
                            onClick={() => setIndPos(pos)}
                        >
                            {pos}
                        </Button>
                    ))}
                </ButtonGroup>
                <ButtonGroup>
                    {(['sides', 'top-right', 'bottom-right', 'bottom'] as const).map((pos) => (
                        <Button
                            key={pos}
                            size="xs"
                            variant={ctrlPos === pos ? 'primary' : 'secondary'}
                            onClick={() => setCtrlPos(pos)}
                        >
                            {pos}
                        </Button>
                    ))}
                </ButtonGroup>
            </div>

            <Slider
                indicators={indicatorMode}
                indicatorsPosition={indPos}
                controlsPosition={ctrlPos}
                indicatorVariant={indPos === 'inside' ? 'light' : 'primary'}
                thumbnails={MEDIA_SLIDES.map((s) => ({ src: s.src, alt: s.alt }))}
                fullscreen
                label="Customizable indicators and controls layout showcase"
            >
                {MEDIA_SLIDES.map((s) => (
                    <SliderItem key={s.title} src={s.src} alt={s.alt} title={s.title} scrim aspectRatio="video" />
                ))}
                <SliderPrev />
                <SliderNext />
                <SliderIndicators />
                <SliderFullscreen />
            </Slider>
        </div>
    );
}

const EFFECTS: SliderEffect[] = ['slide', 'fade', 'zoom-fade', 'slide-up', 'ken-burns', 'coverflow', 'scale', 'lift'];

export function SliderEffectsDemo() {
    const [effect, setEffect] = React.useState<SliderEffect>('fade');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <ButtonGroup className="flex-wrap">
                {EFFECTS.map((ef) => (
                    <Button key={ef} size="xs" variant={effect === ef ? 'primary' : 'secondary'} onClick={() => setEffect(ef)}>
                        {ef}
                    </Button>
                ))}
            </ButtonGroup>
            <Slider key={effect} effect={effect} duration={500} controls="always" loop label={`Carousel with ${effect} effect`}>
                {MEDIA_SLIDES.map((s) => (
                    <SliderItem
                        key={s.title}
                        src={s.src}
                        alt={s.alt}
                        title={`${s.title} · effect="${effect}"`}
                        scrim
                        aspectRatio="video"
                    />
                ))}
            </Slider>
        </div>
    );
}

export function SliderVideoDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider fullscreen keyboard indicators="thumbnails" label="HTML5 video and mixed photo slides">
                <SliderItem
                    video="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                    poster={MEDIA_SLIDES[0].src}
                    muted
                    loopVideo
                    autoplayVideo
                    playsinline
                    title="Flower Timelapse (MP4)"
                    description="Muted inline video playback with poster frame and fullscreen lightbox."
                    scrim
                    aspectRatio="video"
                />
                <SliderItem
                    video="https://media.w3.org/2010/05/bunny/trailer.mp4"
                    poster={MEDIA_SLIDES[1].src}
                    muted
                    loopVideo
                    videoControls
                    autoplayVideo={false}
                    playsinline
                    title="Video With Native Controls"
                    description="Pass videoControls to reveal standard browser player controls."
                    scrim
                    aspectRatio="video"
                />
                <SliderItem
                    src={MEDIA_SLIDES[2].src}
                    alt={MEDIA_SLIDES[2].alt}
                    title="Still Photo Mixed In Same Track"
                    scrim
                    aspectRatio="video"
                />
            </Slider>
        </div>
    );
}

export function SliderAutoplayDemo() {
    const [loop, setLoop] = React.useState(true);

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex items-center justify-between">
                <span className="text-xs text-muted-foreground">Auto-advances every 2800ms with 600ms transition duration</span>
                <Button size="xs" variant="secondary" onClick={() => setLoop((v) => !v)}>
                    Loop: {loop ? 'On' : 'Off'}
                </Button>
            </div>
            <Slider autoplay={2800} duration={600} pauseOnHover pauseOnFocus playButton loop={loop} label="Autoplay slider demonstration">
                {MEDIA_SLIDES.map((s) => (
                    <SliderItem key={s.title} src={s.src} alt={s.alt} title={s.title} badge="Autoplay" scrim aspectRatio="video" />
                ))}
            </Slider>
        </div>
    );
}

export function SliderVariantDemo({ variant }: { variant: SliderVariant }) {
    return (
        <div className="w-full max-w-xl">
            <Slider variant={variant} cols={1} markers>
                <div className="p-5 text-xs font-mono">variant=&quot;{variant}&quot; · Slide 1</div>
                <div className="p-5 text-xs font-mono">variant=&quot;{variant}&quot; · Slide 2</div>
            </Slider>
        </div>
    );
}

export function SliderItemsShorthandDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Slider
                variant="elevated"
                counter
                defaultValue={1}
                fullscreen
                label="Declarative items shorthand carousel"
                items={[
                    {
                        id: 's1',
                        src: MEDIA_SLIDES[0].src,
                        alt: MEDIA_SLIDES[0].alt,
                        title: 'Linked Guide Slide (href)',
                        badge: 'External Link',
                        href: '#controls-indicators',
                        scrim: true,
                        aspectRatio: 'video',
                    },
                    {
                        id: 's2',
                        src: MEDIA_SLIDES[1].src,
                        alt: MEDIA_SLIDES[1].alt,
                        title: 'Initial Active Slide (defaultValue={1})',
                        badge: 'Starts Here',
                        scrim: true,
                        aspectRatio: 'video',
                    },
                    {
                        id: 's3',
                        src: MEDIA_SLIDES[2].src,
                        alt: MEDIA_SLIDES[2].alt,
                        title: 'Third Shorthand Slide',
                        scrim: true,
                        aspectRatio: 'video',
                    },
                ]}
            />
        </div>
    );
}

export function SliderOptionsDemo() {
    return (
        <Slider cols={2} gap="sm" variant="card" controls="hover" loop={false} label="Hover-only controls multi-column track">
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 1 · Edge Caching</div>
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 2 · Instant Purge</div>
            <div className="rounded-lg bg-muted/40 p-6 text-center text-sm font-medium">Slide 3 · Rust Workers</div>
        </Slider>
    );
}

function SliderHookToolbar() {
    const { activeIndex, totalSlides, prev, next, goTo } = useSlider();

    return (
        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-border bg-muted/40 px-3 py-2 text-xs">
            <span className="font-mono text-foreground">
                Active slide: {activeIndex + 1} / {totalSlides}
            </span>
            <ButtonGroup>
                <Button size="xs" variant="secondary" onClick={prev}>Prev</Button>
                <Button size="xs" variant="secondary" onClick={() => goTo(0)}>First</Button>
                <Button size="xs" variant="secondary" onClick={() => goTo(totalSlides - 1)}>Last</Button>
                <Button size="xs" variant="secondary" onClick={next}>Next</Button>
            </ButtonGroup>
        </div>
    );
}

export function SliderKeyboardVerticalDemo() {
    const [lastEvent, setLastEvent] = React.useState('Press ArrowUp / ArrowDown / Home / End');

    return (
        <div className="w-full max-w-2xl space-y-3">
            <Slider
                orientation="vertical"
                keyboard
                loop
                fullscreen
                onSlideChange={(index) => setLastEvent(`onSlideChange(${index})`)}
                label="Vertical keyboard-accessible showcase"
                className="max-h-80"
            >
                <SliderHookToolbar />
                {MEDIA_SLIDES.map((s) => (
                    <SliderItem key={s.title} src={s.src} alt={s.alt} title={s.title} scrim className="h-56" />
                ))}
            </Slider>
            <p className="text-xs font-mono text-muted-foreground">Event: {lastEvent}</p>
        </div>
    );
}
