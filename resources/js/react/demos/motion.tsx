import * as React from 'react';
import {
    Badge,
    Button,
    ButtonGroup,
    Modal,
    ModalContent,
    ModalFooter,
    ModalHeader,
    ModalTitle,
    Select,
    Stat,
    VibeMotion,
    registerMotion,
    scrollMotion,
    sequenceMotion,
    staggerMotion,
    useOptionalVibeAlert,
    useOptionalVibeToast,
    useVibeMotion,
    type MotionEaseName,
    type MotionPresetName,
} from '..';

const ENTRANCE_PRESETS = [
    'fadeIn',
    'fadeUp',
    'fadeDown',
    'slideLeft',
    'slideRight',
    'zoomIn',
    'zoomOut',
    'blurIn',
    'flipUp',
    'popIn',
] as const;

const ATTENTION_PRESETS = ['bounce', 'pulse', 'shake', 'wiggle', 'float'] as const;

const PLAYGROUND_PRESETS = [
    ...ENTRANCE_PRESETS,
    ...ATTENTION_PRESETS,
    'count',
    'custom',
] as const;

type PlaygroundPreset = (typeof PLAYGROUND_PRESETS)[number];
type PlaygroundTrigger = 'load' | 'scroll' | 'hover' | 'click';
type PlaygroundRepeat = 'none' | '1' | '2' | 'infinite';

export function MotionPlaygroundDemo() {
    const [preset, setPreset] = React.useState<PlaygroundPreset>('fadeUp');
    const [trigger, setTrigger] = React.useState<PlaygroundTrigger>('load');
    const [ease, setEase] = React.useState<MotionEaseName>('popover');
    const [duration, setDuration] = React.useState(0.45);
    const [delay, setDelay] = React.useState(0);
    const [stagger, setStagger] = React.useState(0.08);
    const [repeat, setRepeat] = React.useState<PlaygroundRepeat>('none');
    const [staggerMode, setStaggerMode] = React.useState(false);
    const [codeTab, setCodeTab] = React.useState<'hook' | 'api'>('hook');
    const [copied, setCopied] = React.useState(false);
    const [runKey, setRunKey] = React.useState(0);

    const cardRef = React.useRef<HTMLDivElement | null>(null);
    const counterRef = React.useRef<HTMLDivElement | null>(null);
    const staggerStageRef = React.useRef<HTMLDivElement | null>(null);
    const scrollBoxRef = React.useRef<HTMLDivElement | null>(null);
    const activeCtrlRef = React.useRef<{ stop?: () => void } | null>(null);

    const resolvedRepeat = repeat === 'infinite' ? Infinity : repeat === 'none' ? undefined : Number(repeat);

    const playTarget = React.useCallback(() => {
        activeCtrlRef.current?.stop?.();

        if (preset === 'count') {
            if (counterRef.current) {
                activeCtrlRef.current = VibeMotion.countTo(counterRef.current, 0, '$24,890', {
                    duration,
                    delay,
                });
            }
            return;
        }

        if (staggerMode && staggerStageRef.current) {
            const items = Array.from(staggerStageRef.current.querySelectorAll('.vibe-stagger-item'));
            if (items.length === 0) return;
            if (preset === 'custom') {
                const controls = items.map((el, i) =>
                    VibeMotion.play(
                        el,
                        { opacity: [0.2, 1, 0.9, 1], scale: [0.85, 1.06, 0.98, 1], rotate: [-4, 2, -1, 0] },
                        { duration, delay: delay + i * stagger, ease, repeat: resolvedRepeat },
                    ),
                );
                activeCtrlRef.current = { stop: () => controls.forEach((c) => c?.stop?.()) };
            } else {
                activeCtrlRef.current = staggerMotion(items, preset as MotionPresetName, {
                    duration,
                    delay,
                    ease,
                    repeat: resolvedRepeat,
                    stagger,
                });
            }
            return;
        }

        if (!cardRef.current) return;
        if (preset === 'custom') {
            activeCtrlRef.current = VibeMotion.play(
                cardRef.current,
                { opacity: [0.2, 1, 0.9, 1], scale: [0.85, 1.06, 0.98, 1], rotate: [-4, 2, -1, 0] },
                { duration, delay, ease, repeat: resolvedRepeat },
            );
            return;
        }

        activeCtrlRef.current = VibeMotion.preset(preset as MotionPresetName, cardRef.current, {
            duration,
            delay,
            ease,
            repeat: resolvedRepeat,
        });
    }, [delay, duration, ease, preset, resolvedRepeat, stagger, staggerMode]);

    React.useEffect(() => {
        if (trigger === 'load') {
            playTarget();
        }
        return () => {
            activeCtrlRef.current?.stop?.();
        };
    }, [trigger, runKey, playTarget]);

    React.useEffect(() => {
        if (trigger !== 'scroll') return;
        if (scrollBoxRef.current) {
            scrollBoxRef.current.scrollTop = 0;
        }
        const target = staggerMode ? staggerStageRef.current : preset === 'count' ? counterRef.current : cardRef.current;
        if (!target) return;
        return VibeMotion.onReveal(target, () => playTarget(), { threshold: 0.2 });
    }, [trigger, staggerMode, preset, runKey, playTarget]);

    const hookSnippet = React.useMemo(() => {
        if (preset === 'count') {
            return [
                "import { useRef } from 'react';",
                "import { useVibeMotion } from 'vibeui';",
                '',
                'export function RevenueMetric() {',
                '  const numRef = useRef<HTMLDivElement>(null);',
                `  useVibeMotion(numRef, { preset: 'count', from: 0, to: '$24,890', duration: ${duration}${delay > 0 ? `, delay: ${delay}` : ''}${trigger !== 'load' ? `, trigger: '${trigger}'` : ''} });`,
                '  return <div ref={numRef}>$24,890</div>;',
                '}',
            ].join('\n');
        }
        if (staggerMode) {
            return [
                "import { useRef } from 'react';",
                "import { useVibeMotion } from 'vibeui';",
                '',
                'export function CardGrid() {',
                '  const gridRef = useRef<HTMLDivElement>(null);',
                `  useVibeMotion(gridRef, { preset: '${preset}', trigger: '${trigger}', ease: '${ease}', duration: ${duration}, stagger: ${stagger}${repeat !== 'none' ? `, repeat: ${repeat === 'infinite' ? 'Infinity' : repeat}` : ''} });`,
                '  return (',
                '    <div ref={gridRef} className="grid grid-cols-3 gap-3">',
                '      <div className="vibe-stagger-item">Card 1</div>',
                '      <div className="vibe-stagger-item">Card 2</div>',
                '      <div className="vibe-stagger-item">Card 3</div>',
                '    </div>',
                '  );',
                '}',
            ].join('\n');
        }
        const optLines = [
            preset === 'custom'
                ? 'keyframes: { opacity: [0.2, 1], scale: [0.85, 1.06, 1], rotate: [-4, 2, 0] }'
                : `preset: '${preset}'`,
            trigger !== 'load' ? `trigger: '${trigger}'` : null,
            `ease: '${ease}'`,
            `duration: ${duration}`,
            delay > 0 ? `delay: ${delay}` : null,
            repeat !== 'none' ? `repeat: ${repeat === 'infinite' ? 'Infinity' : repeat}` : null,
        ].filter(Boolean);
        return [
            "import { useRef } from 'react';",
            "import { useVibeMotion } from 'vibeui';",
            '',
            'export function AnimatedCard() {',
            '  const cardRef = useRef<HTMLDivElement>(null);',
            `  useVibeMotion(cardRef, { ${optLines.join(', ')} });`,
            '  return <div ref={cardRef}>Vibe UI Motion Card</div>;',
            '}',
        ].join('\n');
    }, [delay, duration, ease, preset, repeat, stagger, staggerMode, trigger]);

    const imperativeSnippet = React.useMemo(() => {
        if (preset === 'count') {
            return `VibeMotion.countTo('#revenue', 0, '$24,890', { duration: ${duration}${delay > 0 ? `, delay: ${delay}` : ''} });`;
        }
        if (staggerMode) {
            return `VibeMotion.stagger('.vibe-stagger-item', '${preset}', { ease: '${ease}', duration: ${duration}, stagger: ${stagger} });`;
        }
        if (preset === 'custom') {
            return `VibeMotion.play('#card', { opacity: [0.2, 1], scale: [0.85, 1.06, 1], rotate: [-4, 2, 0] }, { ease: '${ease}', duration: ${duration} });`;
        }
        return `VibeMotion.preset('${preset}', '#card', { ease: '${ease}', duration: ${duration}${delay > 0 ? `, delay: ${delay}` : ''}${repeat !== 'none' ? `, repeat: ${repeat === 'infinite' ? 'Infinity' : repeat}` : ''} });`;
    }, [delay, duration, ease, preset, repeat, stagger, staggerMode]);

    const handleReplay = () => {
        if (trigger === 'scroll' && scrollBoxRef.current) {
            scrollBoxRef.current.scrollTop = scrollBoxRef.current.scrollHeight;
        }
        if (trigger === 'hover' || trigger === 'click') {
            playTarget();
            return;
        }
        setRunKey((k) => k + 1);
    };

    const handleReset = () => {
        setPreset('fadeUp');
        setTrigger('load');
        setEase('popover');
        setDuration(0.45);
        setDelay(0);
        setStagger(0.08);
        setRepeat('none');
        setStaggerMode(false);
        setRunKey((k) => k + 1);
    };

    const handleCopy = async () => {
        const text = codeTab === 'hook' ? hookSnippet : imperativeSnippet;
        try {
            await navigator.clipboard.writeText(text);
            setCopied(true);
            window.setTimeout(() => setCopied(false), 1600);
        } catch {
            // Clipboard unavailable in test/restricted context
        }
    };

    return (
        <div className="w-full space-y-5">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div className="lg:col-span-5 rounded-xl border border-border bg-card p-4 space-y-4 shadow-2xs">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <Select
                            label="Preset"
                            value={preset}
                            onValueChange={(v) => setPreset(String(v) as PlaygroundPreset)}
                            options={PLAYGROUND_PRESETS.map((item) => ({ value: item, label: item }))}
                        />
                        <Select
                            label="Trigger"
                            value={trigger}
                            onValueChange={(v) => setTrigger(String(v) as PlaygroundTrigger)}
                            options={(['load', 'scroll', 'hover', 'click'] as const).map((item) => ({
                                value: item,
                                label: item,
                            }))}
                        />
                        <Select
                            label="Easing / Spring"
                            value={ease}
                            onValueChange={(v) => setEase(String(v) as MotionEaseName)}
                            options={(['snappy', 'popover', 'bouncy', 'soft', 'sheet', 'outExpo', 'outQuart', 'exit'] as const).map(
                                (item) => ({ value: item, label: item }),
                            )}
                        />
                        <Select
                            label="Repeat"
                            value={repeat}
                            onValueChange={(v) => setRepeat(String(v) as PlaygroundRepeat)}
                            options={(['none', '1', '2', 'infinite'] as const).map((item) => ({ value: item, label: item }))}
                        />
                    </div>

                    <div className="space-y-3 pt-1">
                        <label className="block space-y-1 text-xs">
                            <span className="flex items-center justify-between">
                                <span className="font-medium text-foreground">Duration (s)</span>
                                <span className="font-mono text-muted-foreground">{duration}s</span>
                            </span>
                            <input
                                type="range"
                                min={0.15}
                                max={1.4}
                                step={0.05}
                                value={duration}
                                onChange={(e) => setDuration(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        </label>

                        <label className="block space-y-1 text-xs">
                            <span className="flex items-center justify-between">
                                <span className="font-medium text-foreground">Delay (s)</span>
                                <span className="font-mono text-muted-foreground">{delay}s</span>
                            </span>
                            <input
                                type="range"
                                min={0}
                                max={0.6}
                                step={0.05}
                                value={delay}
                                onChange={(e) => setDelay(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        </label>

                        <div className="flex items-center justify-between gap-2 pt-1">
                            <label className="flex items-center gap-2 text-xs font-medium text-foreground cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    checked={staggerMode}
                                    disabled={preset === 'count'}
                                    onChange={(e) => setStaggerMode(e.currentTarget.checked)}
                                    className="rounded border-border text-primary focus:ring-ring"
                                />
                                <span>Multi-Item Stagger Stage</span>
                            </label>
                            {staggerMode ? <span className="font-mono text-xs text-muted-foreground">{stagger}s</span> : null}
                        </div>

                        {staggerMode && preset !== 'count' ? (
                            <input
                                type="range"
                                min={0.03}
                                max={0.25}
                                step={0.01}
                                value={stagger}
                                onChange={(e) => setStagger(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        ) : null}
                    </div>

                    <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        <Button variant="primary" onClick={handleReplay}>
                            Replay Animation
                        </Button>
                        <Button variant="secondary" onClick={handleReset}>
                            Reset Controls
                        </Button>
                    </div>
                </div>

                <div className="lg:col-span-7 space-y-4">
                    <div className="rounded-xl border border-border bg-muted/25 p-5 min-h-60 flex flex-col items-center justify-center relative overflow-hidden">
                        {trigger === 'hover' ? (
                            <p className="text-xs text-muted-foreground mb-3">Hover over the card to trigger motion.</p>
                        ) : null}
                        {trigger === 'click' ? (
                            <p className="text-xs text-muted-foreground mb-3">Click the card to trigger motion.</p>
                        ) : null}

                        <div
                            ref={scrollBoxRef}
                            className={
                                trigger === 'scroll'
                                    ? 'w-full max-h-52 overflow-y-auto rounded-lg border border-border/70 bg-background/70 p-4 space-y-6'
                                    : 'w-full flex items-center justify-center'
                            }
                        >
                            {trigger === 'scroll' ? (
                                <div className="text-center space-y-12 py-4">
                                    <p className="text-xs text-muted-foreground">Scroll inside this box to trigger onReveal.</p>
                                    <p className="text-xs text-muted-foreground/70">Keep scrolling down to enter the reveal threshold...</p>
                                </div>
                            ) : null}

                            {!staggerMode || preset === 'count' ? (
                                <div
                                    ref={cardRef}
                                    onMouseEnter={() => {
                                        if (trigger === 'hover') playTarget();
                                    }}
                                    onClick={() => {
                                        if (trigger === 'click') playTarget();
                                    }}
                                    className="w-full max-w-sm mx-auto rounded-xl border border-border bg-card p-5 shadow-sm space-y-3"
                                >
                                    <div className="flex items-center justify-between gap-2">
                                        <Badge variant="primary" className="rounded-full text-xs">
                                            Spring Active
                                        </Badge>
                                        <span className="font-mono text-xs text-muted-foreground">
                                            {preset} · {ease}
                                        </span>
                                    </div>
                                    {preset !== 'count' ? (
                                        <div className="space-y-1">
                                            <h4 className="text-base font-semibold text-foreground">Vibe UI Motion Card</h4>
                                            <p className="text-xs text-muted-foreground leading-relaxed">
                                                Hardware-accelerated transforms paired with useVibeMotion cleanup.
                                            </p>
                                        </div>
                                    ) : (
                                        <div className="space-y-1 py-1">
                                            <p className="text-xs text-muted-foreground font-medium">Revenue Count-Up</p>
                                            <div ref={counterRef} className="text-3xl font-bold tracking-tight text-foreground tabular-nums">
                                                $24,890
                                            </div>
                                        </div>
                                    )}
                                </div>
                            ) : (
                                <div
                                    ref={staggerStageRef}
                                    onMouseEnter={() => {
                                        if (trigger === 'hover') playTarget();
                                    }}
                                    onClick={() => {
                                        if (trigger === 'click') playTarget();
                                    }}
                                    className="w-full grid grid-cols-1 sm:grid-cols-3 gap-3"
                                >
                                    {[
                                        ['01', 'Spring Physics', 'Natural momentum'],
                                        ['02', 'Stagger Wave', `+${stagger}s offset`],
                                        ['03', 'Clean Settle', 'Zero inline lock'],
                                    ].map(([num, title, subtitle]) => (
                                        <div
                                            key={num}
                                            className="vibe-stagger-item rounded-xl border border-border bg-card p-4 shadow-2xs space-y-1"
                                        >
                                            <span className="text-xs font-mono text-primary">{num}</span>
                                            <p className="text-sm font-semibold text-foreground">{title}</p>
                                            <p className="text-xs text-muted-foreground">{subtitle}</p>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>

                    <div className="rounded-xl border border-border bg-card overflow-hidden">
                        <div className="flex flex-wrap items-center justify-between gap-2 px-3 py-2 border-b border-border bg-muted/40">
                            <ButtonGroup>
                                <Button
                                    size="sm"
                                    variant={codeTab === 'hook' ? 'primary' : 'secondary'}
                                    onClick={() => setCodeTab('hook')}
                                >
                                    useVibeMotion Hook
                                </Button>
                                <Button
                                    size="sm"
                                    variant={codeTab === 'api' ? 'primary' : 'secondary'}
                                    onClick={() => setCodeTab('api')}
                                >
                                    VibeMotion API
                                </Button>
                            </ButtonGroup>
                            <Button variant="secondary" onClick={handleCopy}>
                                {copied ? 'Copied' : 'Copy Snippet'}
                            </Button>
                        </div>
                        <div className="p-4 font-mono text-xs whitespace-pre overflow-x-auto text-foreground leading-relaxed">
                            {codeTab === 'hook' ? hookSnippet : imperativeSnippet}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export function MotionPresetsDemo() {
    const countRef = React.useRef<HTMLSpanElement | null>(null);

    return (
        <div className="w-full space-y-5">
            <div className="space-y-2">
                <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Entrance Presets</p>
                <div className="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                    {ENTRANCE_PRESETS.map((name) => (
                        <button
                            key={name}
                            type="button"
                            onClick={(e) => VibeMotion.preset(name, e.currentTarget)}
                            className="rounded-xl border border-border bg-card hover:border-primary/50 p-3 text-left transition-colors cursor-pointer space-y-1 focus:outline-none focus:ring-2 focus:ring-ring"
                        >
                            <span className="block text-sm font-semibold text-foreground">{name}</span>
                            <span className="block text-[11px] text-muted-foreground">Click to replay</span>
                        </button>
                    ))}
                </div>
            </div>

            <div className="space-y-2">
                <p className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Attention & Loops</p>
                <div className="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                    {ATTENTION_PRESETS.map((name) => (
                        <button
                            key={name}
                            type="button"
                            onClick={(e) => VibeMotion.preset(name, e.currentTarget)}
                            className="rounded-xl border border-border bg-card hover:border-primary/50 p-3 text-left transition-colors cursor-pointer space-y-1 focus:outline-none focus:ring-2 focus:ring-ring"
                        >
                            <span className="block text-sm font-semibold text-foreground">{name}</span>
                            <span className="block text-[11px] text-muted-foreground">Click to replay</span>
                        </button>
                    ))}
                </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button
                    type="button"
                    onClick={() => countRef.current && VibeMotion.countTo(countRef.current, 0, '$18,920')}
                    className="rounded-xl border border-border bg-card hover:border-primary/50 p-3.5 text-left transition-colors cursor-pointer flex items-center justify-between"
                >
                    <div>
                        <span className="block text-xs text-muted-foreground">Revenue Count-Up</span>
                        <span ref={countRef} className="text-xl font-bold text-foreground tabular-nums">
                            $18,920
                        </span>
                    </div>
                    <span className="text-xs font-mono text-primary">countTo</span>
                </button>

                <button
                    type="button"
                    onClick={(e) =>
                        VibeMotion.play(
                            e.currentTarget,
                            { opacity: [0.2, 1], scale: [0.85, 1.08, 0.96, 1], rotate: [-6, 4, -2, 0] },
                            { duration: 0.55, ease: 'outExpo' },
                        )
                    }
                    className="rounded-xl border border-border bg-card hover:border-primary/50 p-3.5 text-left transition-colors cursor-pointer flex items-center justify-between"
                >
                    <div>
                        <span className="block text-xs text-muted-foreground">Custom 3-Step Keyframes</span>
                        <span className="text-sm font-semibold text-foreground">scale + rotate keyframes</span>
                    </div>
                    <span className="text-xs font-mono text-primary">custom</span>
                </button>
            </div>
        </div>
    );
}

const SEQUENCE_PRESETS = [
    'sequence',
    'fadeUp',
    'fadeIn',
    'fadeDown',
    'slideLeft',
    'slideRight',
    'zoomIn',
    'popIn',
    'blurIn',
    'flipUp',
] as const;

type SequencePreset = (typeof SEQUENCE_PRESETS)[number];
type SequenceOrder = 'forward' | 'reverse' | 'center';

export function MotionSequenceDemo() {
    const [preset, setPreset] = React.useState<SequencePreset>('sequence');
    const [order, setOrder] = React.useState<SequenceOrder>('forward');
    const [ease, setEase] = React.useState<MotionEaseName>('popover');
    const [repeat, setRepeat] = React.useState<PlaygroundRepeat>('none');
    const [duration, setDuration] = React.useState(0.3);
    const [offset, setOffset] = React.useState(-0.08);
    const [delay, setDelay] = React.useState(0);
    const [copied, setCopied] = React.useState(false);

    const step1Ref = React.useRef<HTMLDivElement | null>(null);
    const step2Ref = React.useRef<HTMLDivElement | null>(null);
    const step3Ref = React.useRef<HTMLDivElement | null>(null);
    const step4Ref = React.useRef<HTMLDivElement | null>(null);
    const regRef = React.useRef<HTMLDivElement | null>(null);
    const hookCardRef = React.useRef<HTMLDivElement | null>(null);
    const activeSeqRef = React.useRef<{ stop: () => void } | null>(null);

    useVibeMotion(hookCardRef, { preset: 'fadeUp', trigger: 'hover', ease: 'bouncy' });

    const formatAt = (val: number) => `${val >= 0 ? '+' : ''}${Number(val.toFixed(2))}`;

    const getStepOffsetLabel = (index: number) => {
        const orderIdx = order === 'reverse' ? 3 - index : order === 'center' ? [2, 0, 1, 3][index] : index;
        if (orderIdx === 0) return `at: ${delay}s`;
        return `at: ${formatAt(offset)}s`;
    };

    const playSequence = React.useCallback(() => {
        const all = [step1Ref.current, step2Ref.current, step3Ref.current, step4Ref.current];
        const ordered =
            order === 'reverse'
                ? [all[3], all[2], all[1], all[0]]
                : order === 'center'
                  ? [all[1], all[2], all[0], all[3]]
                  : all;
        const targets = ordered.filter((el): el is HTMLDivElement => Boolean(el));
        if (targets.length === 0) return;

        activeSeqRef.current?.stop();
        const resolvedRepeat = repeat === 'infinite' ? Infinity : repeat === 'none' ? undefined : Number(repeat);
        const baseOpts = { duration, ease, ...(resolvedRepeat !== undefined ? { repeat: resolvedRepeat } : {}) };
        const choreo = [
            { opacity: [0.001, 1], y: [10, 0] },
            { opacity: [0.001, 1], y: [12, 0] },
            { opacity: [0.001, 1], scale: [0.95, 1] },
            { opacity: [0.001, 1], y: [8, 0] },
        ];
        activeSeqRef.current = sequenceMotion(
            targets.map((el, i) => {
                const stepOpts =
                    i === 0 ? { ...baseOpts, ...(delay > 0 ? { delay } : {}) } : { ...baseOpts, at: formatAt(offset) };
                return preset === 'sequence' ? [el, choreo[i % choreo.length], stepOpts] : [el, preset, stepOpts];
            }),
        );
    }, [delay, duration, ease, offset, order, preset, repeat]);

    const didMountRef = React.useRef(false);
    React.useEffect(() => {
        if (!didMountRef.current) {
            didMountRef.current = true;
            return;
        }
        playSequence();
        return () => {
            activeSeqRef.current?.stop();
        };
    }, [playSequence]);

    const handleReset = () => {
        setPreset('sequence');
        setOrder('forward');
        setEase('popover');
        setRepeat('none');
        setDuration(0.3);
        setOffset(-0.08);
        setDelay(0);
    };

    const generatedJs = React.useMemo(() => {
        const selectors =
            order === 'reverse'
                ? ['#step-4', '#step-3', '#step-2', '#step-1']
                : order === 'center'
                  ? ['#step-2', '#step-3', '#step-1', '#step-4']
                  : ['#step-1', '#step-2', '#step-3', '#step-4'];
        const choreo = [
            '{ opacity: [0.001, 1], y: [10, 0] }',
            '{ opacity: [0.001, 1], y: [12, 0] }',
            '{ opacity: [0.001, 1], scale: [0.95, 1] }',
            '{ opacity: [0.001, 1], y: [8, 0] }',
        ];
        const repPart =
            repeat === 'infinite' ? ', repeat: Infinity' : repeat !== 'none' ? `, repeat: ${Number(repeat)}` : '';
        const lines = selectors.map((sel, i) => {
            const target = preset === 'sequence' ? choreo[i] : JSON.stringify(preset);
            const opts =
                i === 0
                    ? `duration: ${duration}, ease: ${JSON.stringify(ease)}${delay > 0 ? `, delay: ${delay}` : ''}${repPart}`
                    : `at: ${JSON.stringify(formatAt(offset))}, duration: ${duration}, ease: ${JSON.stringify(ease)}${repPart}`;
            return `    [${JSON.stringify(sel)}, ${target}, { ${opts} }],`;
        });
        return `await VibeMotion.sequence([\n${lines.join('\n')}\n]).finished;`;
    }, [delay, duration, ease, offset, order, preset, repeat]);

    const handleCopy = async () => {
        try {
            await navigator.clipboard.writeText(generatedJs);
            setCopied(true);
            window.setTimeout(() => setCopied(false), 1600);
        } catch {
            // Clipboard unavailable in test/restricted context
        }
    };

    const playCustomRegistry = () => {
        registerMotion(
            'hero-drop',
            { opacity: [0.001, 1], y: [-22, 0], scale: [0.92, 1], rotate: [-3, 0] },
            { ...VibeMotion.SPRING.bouncy },
        );
        if (regRef.current) {
            VibeMotion.preset('hero-drop', regRef.current);
        }
    };

    return (
        <div className="w-full space-y-5">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div className="lg:col-span-5 rounded-xl border border-border bg-card p-4 space-y-4 shadow-2xs">
                    <div>
                        <h4 className="text-sm font-semibold text-foreground">Motion Controls</h4>
                        <p className="text-xs text-muted-foreground mt-0.5">
                            Adjust sequence timing, easing, order, and overlap offsets live.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <Select
                            label="Preset"
                            value={preset}
                            onValueChange={(v) => setPreset(String(v) as SequencePreset)}
                            options={SEQUENCE_PRESETS.map((item) => ({
                                value: item,
                                label: item === 'sequence' ? 'choreographed' : item,
                            }))}
                        />
                        <Select
                            label="Order"
                            value={order}
                            onValueChange={(v) => setOrder(String(v) as SequenceOrder)}
                            options={(['forward', 'reverse', 'center'] as const).map((item) => ({
                                value: item,
                                label: item,
                            }))}
                        />
                        <Select
                            label="Easing / Spring"
                            value={ease}
                            onValueChange={(v) => setEase(String(v) as MotionEaseName)}
                            options={(['popover', 'snappy', 'bouncy', 'soft', 'sheet', 'outExpo', 'outQuart', 'exit'] as const).map(
                                (item) => ({ value: item, label: item }),
                            )}
                        />
                        <Select
                            label="Repeat"
                            value={repeat}
                            onValueChange={(v) => setRepeat(String(v) as PlaygroundRepeat)}
                            options={(['none', '1', '2', 'infinite'] as const).map((item) => ({
                                value: item,
                                label: item,
                            }))}
                        />
                    </div>

                    <div className="space-y-3 pt-1">
                        <label className="block space-y-1 text-xs">
                            <span className="flex items-center justify-between">
                                <span className="font-medium text-foreground">Duration (s)</span>
                                <span className="font-mono text-muted-foreground">{duration}s</span>
                            </span>
                            <input
                                type="range"
                                min={0.15}
                                max={1.2}
                                step={0.05}
                                value={duration}
                                onChange={(e) => setDuration(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        </label>

                        <label className="block space-y-1 text-xs">
                            <span className="flex items-center justify-between">
                                <span className="font-medium text-foreground">Offset at (s)</span>
                                <span className="font-mono text-muted-foreground">{formatAt(offset)}s</span>
                            </span>
                            <input
                                type="range"
                                min={-0.25}
                                max={0.25}
                                step={0.01}
                                value={offset}
                                onChange={(e) => setOffset(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        </label>

                        <label className="block space-y-1 text-xs">
                            <span className="flex items-center justify-between">
                                <span className="font-medium text-foreground">Delay (s)</span>
                                <span className="font-mono text-muted-foreground">{delay}s</span>
                            </span>
                            <input
                                type="range"
                                min={0}
                                max={0.6}
                                step={0.05}
                                value={delay}
                                onChange={(e) => setDelay(Number(e.currentTarget.value))}
                                className="w-full accent-primary cursor-pointer"
                            />
                        </label>
                    </div>

                    <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        <Button variant="primary" onClick={playSequence}>
                            Play Sequence
                        </Button>
                        <Button variant="secondary" onClick={handleReset}>
                            Reset Controls
                        </Button>
                    </div>
                </div>

                <div className="lg:col-span-7 space-y-4">
                    <div className="rounded-xl border border-border bg-muted/25 p-5 min-h-56 flex items-center">
                        <div className="w-full grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div ref={step1Ref} className="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p className="text-xs font-medium text-foreground">1. Header Badge</p>
                                <span className="block font-mono text-[11px] text-muted-foreground">{getStepOffsetLabel(0)}</span>
                            </div>
                            <div ref={step2Ref} className="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p className="text-xs font-medium text-foreground">2. Title Block</p>
                                <span className="block font-mono text-[11px] text-muted-foreground">{getStepOffsetLabel(1)}</span>
                            </div>
                            <div ref={step3Ref} className="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p className="text-xs font-medium text-foreground">3. Metric Cards</p>
                                <span className="block font-mono text-[11px] text-muted-foreground">{getStepOffsetLabel(2)}</span>
                            </div>
                            <div ref={step4Ref} className="rounded-lg border border-border bg-card p-3.5 shadow-2xs space-y-1">
                                <p className="text-xs font-medium text-foreground">4. Primary Action</p>
                                <span className="block font-mono text-[11px] text-muted-foreground">{getStepOffsetLabel(3)}</span>
                            </div>
                        </div>
                    </div>

                    <div className="rounded-xl border border-border bg-card overflow-hidden">
                        <div className="flex items-center justify-between gap-2 px-3 py-2 border-b border-border bg-muted/40">
                            <span className="text-xs font-mono text-muted-foreground">VibeMotion.sequence()</span>
                            <Button variant="secondary" size="sm" onClick={handleCopy}>
                                {copied ? 'Copied' : 'Copy Snippet'}
                            </Button>
                        </div>
                        <div className="p-4 font-mono text-xs whitespace-pre overflow-x-auto text-foreground leading-relaxed">
                            {generatedJs}
                        </div>
                    </div>
                </div>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="rounded-xl border border-border bg-card p-4 flex items-center justify-between gap-3">
                    <div ref={regRef} className="space-y-0.5">
                        <p className="text-sm font-semibold text-foreground">Custom Preset: hero-drop</p>
                        <p className="text-xs text-muted-foreground">Registered once with registerMotion()</p>
                    </div>
                    <Button variant="secondary" onClick={playCustomRegistry}>
                        Play
                    </Button>
                </div>

                <div ref={hookCardRef} className="rounded-xl border border-border bg-card p-4 space-y-0.5 cursor-pointer">
                    <p className="text-sm font-semibold text-foreground">useVibeMotion Hover Card</p>
                    <p className="text-xs text-muted-foreground">Hover here — bound with bouncy spring</p>
                </div>
            </div>
        </div>
    );
}

export function MotionScrollDemo() {
    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const barRef = React.useRef<HTMLDivElement | null>(null);
    const cardRef = React.useRef<HTMLDivElement | null>(null);

    React.useEffect(() => {
        if (!containerRef.current) return;
        const cleanups: Array<() => void> = [];
        if (barRef.current) {
            cleanups.push(scrollMotion(barRef.current, { scaleX: [0, 1] }, { container: containerRef.current }));
        }
        if (cardRef.current) {
            cleanups.push(scrollMotion(cardRef.current, { y: [24, -24] }, { container: containerRef.current }));
        }
        return () => {
            cleanups.forEach((fn) => fn());
        };
    }, []);

    return (
        <div className="w-full rounded-xl border border-border bg-card overflow-hidden">
            <div className="px-4 py-2.5 border-b border-border flex items-center justify-between gap-3 bg-muted/40">
                <span className="text-xs font-semibold text-foreground">Scroll Inside This Container</span>
                <span className="text-[11px] font-mono text-muted-foreground">scrollMotion()</span>
            </div>
            <div className="h-1.5 w-full bg-muted overflow-hidden">
                <div ref={barRef} className="h-full bg-primary origin-left" style={{ transform: 'scaleX(0)' }} />
            </div>
            <div ref={containerRef} className="h-56 overflow-y-auto p-6 space-y-24 bg-muted/15">
                <p className="text-xs text-muted-foreground text-center">Start of scroll range (0%)</p>
                <div ref={cardRef} className="max-w-sm mx-auto rounded-xl border border-border bg-card p-4 shadow-sm space-y-1">
                    <h4 className="text-sm font-semibold text-foreground">Parallax Floating Card</h4>
                    <p className="text-xs text-muted-foreground">
                        Linked to container scroll progress via scrollMotion(card, &#123; y: [24, -24] &#125;).
                    </p>
                </div>
                <p className="text-xs text-muted-foreground text-center pb-4">End of scroll range (100%)</p>
            </div>
        </div>
    );
}

export function MotionComponentDefaultsDemo() {
    const alertCtx = useOptionalVibeAlert();
    const toastCtx = useOptionalVibeToast();
    const [modalOpen, setModalOpen] = React.useState(false);

    return (
        <div className="w-full space-y-5">
            <div className="flex flex-wrap items-center gap-2.5">
                <Button
                    variant="primary"
                    onClick={() =>
                        void alertCtx?.alert({
                            type: 'success',
                            title: 'Spring Entrance',
                            message: 'Modal & Alert dialogs animate automatically with VibeMotion.SPRING.popover.',
                        })
                    }
                >
                    Trigger Spring Alert
                </Button>
                <Button
                    variant="secondary"
                    onClick={() =>
                        void alertCtx?.alert({
                            type: 'error',
                            title: 'Error Feedback',
                            message: 'Error & confirm alerts add a subtle horizontal shake.',
                        })
                    }
                >
                    Trigger Shake Alert
                </Button>
                <Button
                    variant="secondary"
                    onClick={() =>
                        toastCtx?.toast({
                            type: 'info',
                            title: 'Stack Spring',
                            message: 'Toasts slide directionally and preserve stacked offsets.',
                        })
                    }
                >
                    Trigger Stack Toast
                </Button>
                <Button variant="secondary" onClick={() => setModalOpen(true)}>
                    Open Spring Modal
                </Button>
            </div>

            <div className="max-w-xs">
                <Stat label="Active Subscriptions" value="4,820" change="+18.4%" trend="up" description="counts up when revealed" />
            </div>

            <Modal open={modalOpen} onOpenChange={setModalOpen} size="sm">
                <ModalHeader>
                    <ModalTitle>Spring Modal Demo</ModalTitle>
                </ModalHeader>
                <ModalContent>
                    <p className="text-sm text-muted-foreground">
                        Opened with SPRING.popover (scale: 0.95 → 1) and exits cleanly in 0.14s.
                    </p>
                </ModalContent>
                <ModalFooter>
                    <Button variant="primary" onClick={() => setModalOpen(false)}>
                        Done
                    </Button>
                </ModalFooter>
            </Modal>
        </div>
    );
}
