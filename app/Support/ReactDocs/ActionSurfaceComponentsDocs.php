<?php

namespace App\Support\ReactDocs;

class ActionSurfaceComponentsDocs
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'button' => [
                'route' => 'docs.react.button.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'size', 'loading', 'href', 'ButtonGroup', 'className="rounded-full"'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.button.sections.overview.title',
                        'descKey' => 'components.button.sections.overview.desc',
                        'demo' => 'button-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, ButtonGroup } from 'vibeui';

export function ButtonOverview() {
  const [loading, setLoading] = useState(false);

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap items-center gap-2.5">
        <Button variant="primary" loading={loading ? 'Deploying...' : false} onClick={() => setLoading(true)}>
          Trigger Loading
        </Button>
        <Button variant="primary" className="rounded-full">Rounded Full</Button>
        <Button disabled variant="secondary">Disabled</Button>
        <Button href="/docs/react" variant="link">Anchor Link</Button>
      </div>
      <ButtonGroup variant="attached">
        <Button variant="secondary" size="sm">Day</Button>
        <Button variant="primary" size="sm">Week</Button>
        <Button variant="secondary" size="sm">Month</Button>
      </ButtonGroup>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.button.sections.variants.title',
                        'descKey' => 'components.button.sections.variants.desc',
                        'demo' => 'button-variants',
                        'code' => <<<'TSX'
import { Button } from 'vibeui';

export function ButtonVariants() {
  return (
    <div className="flex flex-wrap gap-2.5">
      <Button variant="default">Default</Button>
      <Button variant="primary">Primary</Button>
      <Button variant="secondary">Secondary</Button>
      <Button variant="outline">Outline</Button>
      <Button variant="ghost">Ghost</Button>
      <Button variant="surface">Surface</Button>
      <Button variant="destructive">Destructive</Button>
      <Button variant="danger">Danger</Button>
      <Button variant="success">Success</Button>
      <Button variant="warning">Warning</Button>
      <Button variant="info">Info</Button>
      <Button variant="link">Link</Button>
      <Button variant="tab">Tab</Button>
      <Button variant="plain">Plain</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.button.sections.sizes.title',
                        'descKey' => 'components.button.sections.sizes.desc',
                        'demo' => 'button-sizes',
                        'code' => <<<'TSX'
import { Button } from 'vibeui';

export function ButtonSizes() {
  return (
    <div className="space-y-3">
      <div className="flex flex-wrap items-center gap-2.5">
        <Button size="xs">Extra Small</Button>
        <Button size="sm">Small</Button>
        <Button size="md">Medium</Button>
        <Button size="lg">Large</Button>
        <Button size="xl">Extra Large</Button>
      </div>
      <div className="flex items-center gap-2">
        <Button size="icon-xs" variant="secondary" aria-label="xs">+</Button>
        <Button size="icon-md" variant="secondary" aria-label="md">+</Button>
        <Button size="icon-xl" variant="secondary" aria-label="xl">+</Button>
      </div>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'link' | 'tab' | 'plain' | 'unstyled'", "'primary'", 'Semantic visual style synchronized with Vibe CSS variables.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs'...'icon-2xl' | 'auto' | 'none'", "'md'", 'Controls button height, horizontal padding, icon box size, and border radius.'],
                    ['loading', 'boolean | string', 'false', 'Renders an accessible spinner and optional loading message while locking clicks.'],
                    ['href / renderAnchor', 'string / fn', '—', 'Switches root tag to <a> or custom Inertia <Link>.'],
                    ['animation / pulse', "'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble' | false", 'false', 'Optional Vibe keyframe micro-interaction class.'],
                    ['ButtonGroup', '{ orientation, variant, size }', "'horizontal' / 'default' / 'md'", 'Groups buttons with attached or spaced spacing rules.'],
                ],
            ],

            'badge' => [
                'route' => 'docs.react.badge.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'size', 'dot', 'pulse', 'onDismiss', 'className="rounded-full"'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.badge.sections.overview.title',
                        'descKey' => 'components.badge.sections.overview.desc',
                        'demo' => 'badge-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Badge } from 'vibeui';

export function BadgeOverview() {
  const [tags, setTags] = useState(['React 19', 'Inertia v3', 'Rust Axum']);

  return (
    <div className="flex flex-wrap items-center gap-2">
      <Badge variant="success" dot className="rounded-full">Online</Badge>
      <Badge variant="warning" dot pulse>Deploying</Badge>
      {tags.map((tag) => (
        <Badge key={tag} variant="secondary" onDismiss={() => setTags((t) => t.filter((x) => x !== tag))}>
          {tag}
        </Badge>
      ))}
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.badge.sections.variants.title',
                        'descKey' => 'components.badge.sections.variants.desc',
                        'demo' => 'badge-variants',
                        'code' => <<<'TSX'
import { Badge } from 'vibeui';

export function BadgeVariants() {
  return (
    <div className="flex flex-wrap gap-2">
      <Badge variant="default">Default</Badge>
      <Badge variant="primary">Primary</Badge>
      <Badge variant="secondary">Secondary</Badge>
      <Badge variant="outline">Outline</Badge>
      <Badge variant="ghost">Ghost</Badge>
      <Badge variant="destructive">Destructive</Badge>
      <Badge variant="success">Success</Badge>
      <Badge variant="warning">Warning</Badge>
      <Badge variant="info">Info</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.badge.sections.sizes.title',
                        'descKey' => 'components.badge.sections.sizes.desc',
                        'demo' => 'badge-sizes',
                        'code' => <<<'TSX'
import { Badge } from 'vibeui';

export function BadgeSizes() {
  return (
    <div className="flex flex-wrap items-center gap-2">
      <Badge size="xs" variant="primary">xs</Badge>
      <Badge size="sm" variant="primary">sm</Badge>
      <Badge size="md" variant="primary">md</Badge>
      <Badge size="lg" variant="primary">lg</Badge>
      <Badge size="xl" variant="primary">xl</Badge>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'Semantic pill background and foreground colors.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Scales padding and badge text size.'],
                    ['dot / dotPulse / pulse', 'boolean', 'false', 'Renders a leading live indicator dot with optional pulse animation.'],
                    ['onDismiss', '() => void', '—', 'Displays an accessible close button for removable tag chips.'],
                    ['icon / trailingIcon / prefix / suffix', 'ReactNode', '—', 'Icon or text affixes inside the pill.'],
                ],
            ],

            'avatar' => [
                'route' => 'docs.react.avatar.index',
                'groupKey' => 'actions',
                'badges' => ['src', 'name initials', 'shape: circle|square', 'size: xs–2xl', 'indicator', 'AvatarGroup'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.avatar.sections.overview.title',
                        'descKey' => 'components.avatar.sections.overview.desc',
                        'demo' => 'avatar-overview',
                        'code' => <<<'TSX'
import { Avatar, AvatarGroup } from 'vibeui';

export function AvatarOverview() {
  return (
    <div className="flex items-center gap-6">
      <Avatar name="Fahril Pratama" color="primary" indicator="online" />
      <Avatar name="Aria Nadia" color="info" indicator="away" />
      <AvatarGroup max={3} size="md">
        <Avatar name="Ayu Sari" color="primary" />
        <Avatar name="Budi Santoso" color="success" />
        <Avatar name="Citra Dewi" color="warning" />
        <Avatar name="Dimas Putra" color="info" />
      </AvatarGroup>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.avatar.sections.variants.title',
                        'descKey' => 'components.avatar.sections.variants.desc',
                        'demo' => 'avatar-variants',
                        'code' => <<<'TSX'
import { Avatar } from 'vibeui';

export function AvatarVariants() {
  return (
    <div className="flex flex-wrap gap-3">
      <Avatar name="Circle" shape="circle" color="primary" />
      <Avatar name="Square" shape="square" color="info" />
      <Avatar name="Success" color="success" />
      <Avatar name="Warning" color="warning" />
      <Avatar name="Danger" color="danger" />
      <Avatar name="Zinc" color="zinc" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.avatar.sections.sizes.title',
                        'descKey' => 'components.avatar.sections.sizes.desc',
                        'demo' => 'avatar-sizes',
                        'code' => <<<'TSX'
import { Avatar } from 'vibeui';

export function AvatarSizes() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Avatar size="xs" name="XS" color="primary" />
      <Avatar size="sm" name="SM" color="primary" />
      <Avatar size="md" name="MD" color="primary" />
      <Avatar size="lg" name="LG" color="primary" />
      <Avatar size="xl" name="XL" color="primary" />
      <Avatar size="2xl" name="2X" color="primary" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['src / alt', 'string | null / string', '—', 'Image URL; falls back cleanly to initials when unavailable or failed.'],
                    ['name / initials', 'string', '—', 'Automatically derives crisp two-letter initials when src fails or is omitted.'],
                    ['shape', "'circle' | 'square'", "'circle'", 'Controls full circle vs squircle Avatar geometry.'],
                    ['color', "'auto' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info' | 'zinc'", "'auto'", 'Fallback background color token.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Diameter and initials scale.'],
                    ['indicator', "'online' | 'offline' | 'busy' | 'away' | boolean", '—', 'Displays live presence status badge in corner.'],
                    ['AvatarGroup', '{ max?, size? }', '—', 'Stacks overlapping avatars with automatic +N overflow counter.'],
                ],
            ],

            'swipe' => [
                'route' => 'docs.react.swipe.index',
                'groupKey' => 'actions',
                'badges' => ['slide-to-confirm', 'threshold', 'loading', 'autoReset', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.swipe.sections.overview.title',
                        'descKey' => 'components.swipe.sections.overview.desc',
                        'demo' => 'swipe-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Swipe } from 'vibeui';

export function SwipeOverview() {
  const [loading, setLoading] = useState(false);

  return (
    <Swipe
      label="Slide to deploy release"
      confirmedLabel="Release Dispatched"
      loadingLabel="Deploying..."
      loading={loading}
      autoReset
      onConfirm={() => {
        setLoading(true);
        setTimeout(() => setLoading(false), 1100);
      }}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.swipe.sections.variants.title',
                        'descKey' => 'components.swipe.sections.variants.desc',
                        'demo' => 'swipe-variants',
                        'code' => <<<'TSX'
import { Swipe } from 'vibeui';

export function SwipeVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <Swipe variant="primary" label="Primary confirm" />
      <Swipe variant="success" label="Approve payout" />
      <Swipe variant="destructive" label="Slide to delete" />
      <Swipe variant="warning" label="Force restart" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.swipe.sections.sizes.title',
                        'descKey' => 'components.swipe.sections.sizes.desc',
                        'demo' => 'swipe-sizes',
                        'code' => <<<'TSX'
import { Swipe } from 'vibeui';

export function SwipeSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Swipe size="xs" label="xs" />
      <Swipe size="sm" label="sm" />
      <Swipe size="md" label="md" />
      <Swipe size="lg" label="lg" />
      <Swipe size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label / confirmedLabel / loadingLabel', 'string', 'Slide to confirm / Confirmed! / Processing...', 'Track labels across idle, locked, and async states.'],
                    ['onConfirm', '() => void', '—', 'Fires once user drags thumb past threshold percentage or presses Space/Enter.'],
                    ['threshold', 'number', '0.82', 'Fraction (0–1) of track width needed to commit.'],
                    ['autoReset / loading / disabled', 'boolean', 'false', 'Automatic bounce-back timing and disabled lock.'],
                    ['variant / size', 'SwipeVariant / SwipeSize', "'primary' / 'md'", 'Semantic highlight fill and track height.'],
                ],
            ],

            'clipboard' => [
                'route' => 'docs.react.clipboard.index',
                'groupKey' => 'actions',
                'badges' => ['mode: inline|box', 'masked', 'bubble', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.clipboard.sections.overview.title',
                        'descKey' => 'components.clipboard.sections.overview.desc',
                        'demo' => 'clipboard-overview',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardOverview() {
  return (
    <div className="space-y-4 max-w-md">
      <Clipboard
        label="API Endpoint"
        mode="box"
        variant="input"
        prefix="GET"
        value="https://api.vibeui.dev/v1/projects"
        bubble="top"
      />
      <Clipboard label="Secret Key" mode="box" variant="code" masked value="sk_live_vibeui_928374" bubble="right" />
      <Clipboard mode="inline" variant="outline" size="sm" value="npm install vibeui" buttonText="Copy Command" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.clipboard.sections.variants.title',
                        'descKey' => 'components.clipboard.sections.variants.desc',
                        'demo' => 'clipboard-variants',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <Clipboard mode="box" variant="default" value="default box" />
      <Clipboard mode="box" variant="field" value="field box" />
      <Clipboard mode="box" variant="input" value="input box" />
      <Clipboard mode="box" variant="code" value="cargo run --release" />
      <Clipboard mode="inline" variant="outline" value="outline inline" buttonText="Outline" />
      <Clipboard mode="inline" variant="primary" value="primary inline" buttonText="Primary" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.clipboard.sections.sizes.title',
                        'descKey' => 'components.clipboard.sections.sizes.desc',
                        'demo' => 'clipboard-sizes',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardSizes() {
  return (
    <div className="space-y-2.5 max-w-md">
      <Clipboard mode="box" size="xs" value="vibeui --size=xs" />
      <Clipboard mode="box" size="sm" value="vibeui --size=sm" />
      <Clipboard mode="box" size="md" value="vibeui --size=md" />
      <Clipboard mode="box" size="lg" value="vibeui --size=lg" />
      <Clipboard mode="box" size="xl" value="vibeui --size=xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', '—', 'Text written to navigator.clipboard on activation.'],
                    ['mode', "'inline' | 'box'", "'inline'", 'Switch between standalone action button and full read-only field box.'],
                    ['variant / size', 'ClipboardVariant / ClipboardSize', "'outline' / 'md'", 'Supports inline button & box surface styles from xs to xl.'],
                    ['masked', 'boolean', 'false', 'Conceals sensitive token display visually until reveal or copy.'],
                    ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'Position of floating copied feedback badge.'],
                ],
            ],

            'card' => [
                'route' => 'docs.react.card.index',
                'groupKey' => 'actions',
                'badges' => ['CardHeader', 'CardTitle', 'CardDescription', 'CardAlert', 'CardContent', 'CardFooter'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.card.sections.overview.title',
                        'descKey' => 'components.card.sections.overview.desc',
                        'demo' => 'card-overview',
                        'code' => <<<'TSX'
import { Badge, Button, Card, CardAlert, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from 'vibeui';

export function CardOverview() {
  return (
    <Card className="max-w-md">
      <CardHeader>
        <div className="flex items-start justify-between gap-2">
          <div>
            <CardTitle>Axum Cluster Node</CardTitle>
            <CardDescription>Zero-allocation Rust worker.</CardDescription>
          </div>
          <Badge variant="success" dot className="rounded-full">Active</Badge>
        </div>
      </CardHeader>
      <CardContent className="space-y-3">
        <CardAlert variant="info" appearance="accent-left" title="Telemetry Online">
          Streaming metrics with sub-15ms p95 latency.
        </CardAlert>
      </CardContent>
      <CardFooter className="justify-end gap-2">
        <Button variant="ghost" size="sm">Logs</Button>
        <Button variant="primary" size="sm">Scale Up</Button>
      </CardFooter>
    </Card>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.card.sections.variants.title',
                        'descKey' => 'components.card.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'card-variant-'.$v,
                                'code' => <<<TSX
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from 'vibeui';

export function CardVariantExample() {
  return (
    <Card variant="{$v}">
      <CardHeader>
        <CardTitle>{$v}</CardTitle>
        <CardDescription>Surface variant="{$v}"</CardDescription>
      </CardHeader>
      <CardContent>Consistent padding, OKLCH borders, and surface elevation.</CardContent>
    </Card>
  );
}
TSX,
                            ],
                            ['default', 'outline', 'muted', 'flat', 'elevated', 'ghost', 'container']
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.card.sections.sizes.title',
                        'descKey' => 'components.card.sections.sizes.desc',
                        'demo' => 'card-sizes',
                        'code' => <<<'TSX'
import { CardAlert } from 'vibeui';

export function CardAlertSizes() {
  return (
    <div className="space-y-3 max-w-lg">
      <CardAlert size="sm" variant="info" appearance="accent-left" title="Small CardAlert">Compact callout padding.</CardAlert>
      <CardAlert size="md" variant="info" appearance="accent-left" title="Medium CardAlert">Balanced body spacing.</CardAlert>
      <CardAlert size="lg" variant="info" appearance="accent-left" title="Large CardAlert">Spacious detail padding.</CardAlert>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['Card.variant', "'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container'", "'default'", 'Surface border, shadow, and background contrast tokens.'],
                    ['CardHeader / CardTitle / CardDescription', 'Slot Components', '—', 'Structured top slot with heading and muted lead subtitle.'],
                    ['CardContent / CardFooter', 'Slot Components', '—', 'Separated inner content area and button/metadata footer bar.'],
                    ['CardAlert', '{ variant, appearance, size, title }', "'info' / 'subtle' / 'md'", 'Contextual alert callout styled specifically for card panels.'],
                ],
            ],

            'separator' => [
                'route' => 'docs.react.separator.index',
                'groupKey' => 'actions',
                'badges' => ['orientation: horizontal|vertical', 'text', 'role="separator"'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.separator.sections.overview.title',
                        'descKey' => 'components.separator.sections.overview.desc',
                        'demo' => 'separator-overview',
                        'code' => <<<'TSX'
import { Separator } from 'vibeui';

export function SeparatorOverview() {
  return (
    <div className="space-y-5 max-w-md">
      <Separator />
      <Separator text="OR CONTINUE WITH" />
      <div className="flex items-center h-6 gap-4 text-xs text-muted-foreground">
        <span>Overview</span>
        <Separator orientation="vertical" />
        <span>API Keys</span>
        <Separator orientation="vertical" />
        <span>Webhooks</span>
      </div>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Controls separator axis with matching aria-orientation.'],
                    ['text', 'ReactNode', '—', 'Optional inline label centered along a horizontal rule.'],
                ],
            ],

            'header' => [
                'route' => 'docs.react.header.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'size', 'sticky', 'brand / actions slots'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.header.sections.overview.title',
                        'descKey' => 'components.header.sections.overview.desc',
                        'demo' => 'header-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Badge, Button, Header } from 'vibeui';

export function HeaderOverview() {
  return (
    <Header
      sticky={false}
      brand={<span className="font-bold text-sm">Teknovate Cloud</span>}
      actions={<Button variant="primary" size="xs">Deploy</Button>}
    >
      <nav className="flex items-center gap-4 text-xs">
        <a href="#overview">Overview</a>
        <a href="#metrics">Metrics</a>
      </nav>
    </Header>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.header.sections.variants.title',
                        'descKey' => 'components.header.sections.variants.desc',
                        'center' => false,
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'header-variant-'.$v,
                                'code' => <<<TSX
import { Button, Header } from 'vibeui';

export function HeaderVariantExample() {
  return (
    <Header
      variant="{$v}"
      size="sm"
      sticky={false}
      brand={<span className="font-semibold text-xs">{$v} Header</span>}
      actions={<Button size="xs" variant="secondary">Action</Button>}
    />
  );
}
TSX,
                            ],
                            ['default', 'glass', 'bordered', 'transparent', 'primary']
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.header.sections.sizes.title',
                        'descKey' => 'components.header.sections.sizes.desc',
                        'demo' => 'header-sizes',
                        'center' => false,
                        'code' => <<<'TSX'
import { Header } from 'vibeui';

export function HeaderSizes() {
  return (
    <div className="space-y-3">
      <Header size="sm" sticky={false} brand="Small (h-12)" />
      <Header size="md" sticky={false} brand="Medium (h-14)" />
      <Header size="lg" sticky={false} brand="Large (h-16)" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'glass' | 'bordered' | 'transparent' | 'primary'", "'default'", 'Controls background blur, border, and semantic contrast.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Bar height preset (h-12, h-14, h-16).'],
                    ['sticky', 'boolean', 'true', 'Applies sticky top-0 z-30 behavior.'],
                    ['brand / actions', 'ReactNode', '—', 'Leading logo/title and trailing utility button slots.'],
                ],
            ],

            'nav' => [
                'route' => 'docs.react.nav.index',
                'groupKey' => 'actions',
                'badges' => ['Nav', 'NavLabel', 'NavGroup', 'NavItem', 'variant', 'density', 'renderLink'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.nav.sections.overview.title',
                        'descKey' => 'components.nav.sections.overview.desc',
                        'demo' => 'nav-overview',
                        'code' => <<<'TSX'
import { Nav, NavGroup, NavItem, NavLabel } from 'vibeui';

export function NavOverview() {
  return (
    <Nav variant="sidebar" indicator className="max-w-xs">
      <NavLabel>Workspace</NavLabel>
      <NavItem active href="/overview">Overview</NavItem>
      <NavItem href="/tokens" badge="4">API Tokens</NavItem>
      <NavGroup title="Infrastructure" defaultOpen>
        <NavItem href="/nodes">Axum Nodes</NavItem>
        <NavItem href="/ssr">Vite SSR</NavItem>
      </NavGroup>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.nav.sections.variants.title',
                        'descKey' => 'components.nav.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'nav-variant-'.$v,
                                'code' => <<<TSX
import { Nav, NavItem, NavLabel } from 'vibeui';

export function NavVariantExample() {
  return (
    <Nav variant="{$v}" density="compact">
      <NavLabel>{$v}</NavLabel>
      <NavItem active href="#overview">Active Item</NavItem>
      <NavItem href="#metrics">Inactive Item</NavItem>
    </Nav>
  );
}
TSX,
                            ],
                            ['sidebar', 'primary', 'subtle', 'line']
                        ),
                    ],
                ],
                'props' => [
                    ['variant', "'sidebar' | 'primary' | 'subtle' | 'line'", "'sidebar'", 'Active item highlighting style.'],
                    ['density', "'compact' | 'default' | 'relaxed'", "'default'", 'Vertical spacing between navigation links.'],
                    ['indicator', 'boolean', 'false', 'Draws a subtle vertical accent rail on active items.'],
                    ['NavGroup', '{ title, icon?, defaultOpen? }', '—', 'Accessible collapsible accordion group for nested links.'],
                    ['NavItem.renderLink', 'Render Prop', '—', 'Inject Inertia <Link> without duplicating navigation styles.'],
                ],
            ],

            'breadcrumb' => [
                'route' => 'docs.react.breadcrumb.index',
                'groupKey' => 'actions',
                'badges' => ['items', 'separator: chevron|slash|arrow|dot', 'maxItems', 'showHome'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.breadcrumb.sections.overview.title',
                        'descKey' => 'components.breadcrumb.sections.overview.desc',
                        'demo' => 'breadcrumb-overview',
                        'code' => <<<'TSX'
import { Breadcrumb } from 'vibeui';

export function BreadcrumbOverview() {
  return (
    <Breadcrumb
      showHome
      separator="chevron"
      items={[
        { label: 'Docs', href: '/docs/react' },
        { label: 'Navigation', href: '/docs/react/nav' },
        { label: 'Breadcrumb', current: true },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.breadcrumb.sections.variants.title',
                        'descKey' => 'components.breadcrumb.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $sep): array => [
                                'title' => sprintf('separator="%s"', $sep),
                                'demo' => 'breadcrumb-variant-'.$sep,
                                'code' => <<<TSX
import { Breadcrumb } from 'vibeui';

export function BreadcrumbSeparatorExample() {
  return (
    <Breadcrumb
      showHome
      separator="{$sep}"
      items={[
        { label: 'Docs', href: '/docs/react' },
        { label: 'Navigation', href: '/docs/react/nav' },
        { label: 'Breadcrumb', current: true },
      ]}
    />
  );
}
TSX,
                            ],
                            ['chevron', 'slash', 'arrow', 'dot']
                        ),
                    ],
                ],
                'props' => [
                    ['items', 'BreadcrumbItemData[]', '[]', 'Ordered { label, href?, current? } trail items.'],
                    ['separator', "'chevron' | 'slash' | 'arrow' | 'dot'", "'chevron'", 'Delimiter symbol rendered between crumbs.'],
                    ['maxItems', 'number', '—', 'Automatically collapses middle items with an accessible ellipsis button.'],
                    ['showHome / homeHref', 'boolean / string', "false / '/'", 'Prepends a semantic home icon link.'],
                ],
            ],

            'grid' => [
                'route' => 'docs.react.grid.index',
                'groupKey' => 'actions',
                'badges' => ['cols', 'gap', 'GridItem.colSpan'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.grid.sections.overview.title',
                        'descKey' => 'components.grid.sections.overview.desc',
                        'demo' => 'grid-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Grid, GridItem } from 'vibeui';

export function GridOverview() {
  return (
    <Grid cols={12} gap="3">
      <GridItem colSpan={12}>Full width span (12)</GridItem>
      <GridItem colSpan={4}>Sidebar (4 cols)</GridItem>
      <GridItem colSpan={8}>Main Workspace (8 cols)</GridItem>
    </Grid>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['cols', '1 | 2 | 3 | 4 | 6 | 12', '12', 'Responsive CSS Grid column count across breakpoints.'],
                    ['gap', "'2' | '3' | '4' | '6'", "'4'", 'Gap spacing utility applied across grid cells.'],
                    ['GridItem.colSpan', '1 | 2 | 3 | 4 | 6 | 8 | 12', '—', 'Responsive md+ column span per child cell.'],
                ],
            ],

            'grid-list' => [
                'route' => 'docs.react.grid-list.index',
                'groupKey' => 'actions',
                'badges' => ['defaultLayout: grid|list', 'showSwitcher', 'badge / actions'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.grid-list.sections.overview.title',
                        'descKey' => 'components.grid-list.sections.overview.desc',
                        'demo' => 'grid-list-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { Badge, Card, CardDescription, CardHeader, CardTitle, GridList } from 'vibeui';

export function GridListOverview() {
  return (
    <GridList
      title="Active Microservices"
      description="Toggle between card grid and dense stacked rows."
      badge={<Badge variant="success" className="rounded-full">4 Online</Badge>}
      defaultLayout="grid"
    >
      <Card variant="outline">
        <CardHeader>
          <CardTitle>axum-edge</CardTitle>
          <CardDescription>Healthy · 99.98% uptime</CardDescription>
        </CardHeader>
      </Card>
    </GridList>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['defaultLayout', "'grid' | 'list'", "'grid'", 'Initial display layout for children items.'],
                    ['showSwitcher', 'boolean', 'true', 'Displays Grid/List toggle button group in the header.'],
                    ['title / description / badge / actions', 'ReactNode', '—', 'Header bar composition slots.'],
                ],
            ],

            'skeleton' => [
                'route' => 'docs.react.skeleton.index',
                'groupKey' => 'actions',
                'badges' => ['variant', 'lines', 'animated', 'width / height'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.skeleton.sections.overview.title',
                        'descKey' => 'components.skeleton.sections.overview.desc',
                        'demo' => 'skeleton-overview',
                        'code' => <<<'TSX'
import { Skeleton } from 'vibeui';

export function SkeletonOverview() {
  return (
    <div className="flex items-center gap-3.5 rounded-xl border border-border p-4">
      <Skeleton variant="avatar" />
      <div className="flex-1 space-y-2">
        <Skeleton variant="text" lines={2} />
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.skeleton.sections.variants.title',
                        'descKey' => 'components.skeleton.sections.variants.desc',
                        'demo' => 'skeleton-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Skeleton } from 'vibeui';

export function SkeletonVariants() {
  return (
    <div className="space-y-4">
      <Skeleton variant="text" lines={3} />
      <div className="flex items-center gap-3">
        <Skeleton variant="circle" />
        <Skeleton variant="button" />
      </div>
      <Skeleton variant="rect" />
      <Skeleton variant="card" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button'", "'text'", 'Pre-sized loading geometry preset.'],
                    ['lines', 'number', '1', 'Stacks realistic staggered lines when variant="text".'],
                    ['animated', 'boolean', 'true', 'Toggles Tailwind pulse shimmer animation.'],
                    ['width / height', 'number | string', '—', 'Optional explicit CSS dimensions override.'],
                ],
            ],

            'empty' => [
                'route' => 'docs.react.empty.index',
                'groupKey' => 'actions',
                'badges' => ['title / description', 'icon / action', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.empty.sections.overview.title',
                        'descKey' => 'components.empty.sections.overview.desc',
                        'demo' => 'empty-overview',
                        'code' => <<<'TSX'
import { Button, Empty } from 'vibeui';

export function EmptyOverview() {
  return (
    <Empty
      title="No deployments yet"
      description="Push a commit or run cargo build to deploy your first service."
      action={<Button variant="primary" size="sm">Create Deployment</Button>}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.empty.sections.variants.title',
                        'descKey' => 'components.empty.sections.variants.desc',
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'empty-variant-'.$v,
                                'code' => <<<TSX
import { Empty } from 'vibeui';

export function EmptyVariantExample() {
  return <Empty variant="{$v}" size="sm" title="Variant &quot;{$v}&quot;" description="Reusable empty state container." />;
}
TSX,
                            ],
                            ['default', 'card', 'dashed', 'compact']
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.empty.sections.sizes.title',
                        'descKey' => 'components.empty.sections.sizes.desc',
                        'demo' => 'empty-sizes',
                        'code' => <<<'TSX'
import { Empty } from 'vibeui';

export function EmptySizes() {
  return (
    <div className="space-y-3">
      <Empty variant="dashed" size="sm" title="Small" />
      <Empty variant="dashed" size="md" title="Medium" />
      <Empty variant="dashed" size="lg" title="Large" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['title / description', 'ReactNode', '—', 'Headline and explanation copy rendered inside the zero-data container.'],
                    ['icon / action', 'ReactNode', '—', 'Leading illustration/icon and CTA trigger button slot.'],
                    ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'Container surface and border treatment.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Controls vertical padding, icon diameter, and heading size.'],
                ],
            ],
        ];
    }
}
