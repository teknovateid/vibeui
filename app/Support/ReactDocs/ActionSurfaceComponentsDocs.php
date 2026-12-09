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
                'badges' => ['15 variants', '17 sizes', 'loading', 'animation', 'href / renderAnchor', 'ButtonGroup', 'className="rounded-full"'],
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
        <Button variant="secondary">Day</Button>
        <Button variant="primary">Week</Button>
        <Button variant="secondary">Month</Button>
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
                    [
                        'id' => 'animations',
                        'titleKey' => 'components.button.sections.animations.title',
                        'descKey' => 'components.button.sections.animations.desc',
                        'demo' => 'button-animations',
                        'code' => <<<'TSX'
import { Button } from 'vibeui';

export function ButtonAnimations() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button variant="primary" animation="pulse">Pulse</Button>
      <Button variant="secondary" animation="pop">Pop</Button>
      <Button variant="destructive" animation="shake">Shake</Button>
      <Button variant="success" animation="wobble">Wobble</Button>
      <Button variant="primary" pulse>Boolean pulse</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'links',
                        'titleKey' => 'components.button.sections.links.title',
                        'descKey' => 'components.button.sections.links.desc',
                        'demo' => 'button-links',
                        'code' => <<<'TSX'
import { Link } from '@inertiajs/react';
import { Button } from 'vibeui';

export function InertiaLinkButtons() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button
        href="/dashboard"
        variant="primary"
        renderAnchor={(props) => <Link href={props.href!} className={props.className}>{props.children}</Link>}
      >
        Inertia Route
      </Button>
      <Button variant="secondary" loading="Saving...">Saving State</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'group',
                        'titleKey' => 'components.button.sections.group.title',
                        'descKey' => 'components.button.sections.group.desc',
                        'demo' => 'button-group',
                        'code' => <<<'TSX'
import { Button, ButtonGroup } from 'vibeui';

export function ButtonGroups() {
  return (
    <div className="flex flex-wrap items-start gap-6">
      <ButtonGroup variant="attached">
        <Button variant="secondary">Day</Button>
        <Button variant="primary">Week</Button>
        <Button variant="secondary">Month</Button>
      </ButtonGroup>
      <ButtonGroup orientation="vertical" variant="surface">
        <Button variant="ghost">Top</Button>
        <Button variant="ghost">Bottom</Button>
      </ButtonGroup>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'link' | 'tab' | 'plain' | 'unstyled'", "'primary'", 'Semantic visual token treatment. Use secondary for supporting buttons.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' .. 'icon-2xl' | '10' | 'icon-10' | '12' | 'icon-12' | 'auto' | 'none'", "'md'", 'Text scale, height, square icon sizes, and border radius.'],
                    ['loading', 'boolean | string', 'false', 'Locks clicks cleanly, sets aria-busy, renders spinner and optional loading label.'],
                    ['pulse', 'boolean', 'false', 'Shorthand for animation="pulse".'],
                    ['animation', "false | 'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble'", 'false', 'Keyframed attention feedback animation classes.'],
                    ['href', 'string', '—', 'Switches underlying tag to an accessible <a> anchor (when not disabled or loading).'],
                    ['renderAnchor', '(props: AnchorHTMLAttributes & { children }) => ReactNode', '—', 'Wrap href navigation inside @inertiajs/react <Link> seamlessly.'],
                    ['type / disabled / className', "'button' | 'submit' | 'reset' / boolean / string", "'button' / false", 'Full HTMLButtonElement attributes merged cleanly.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'button-group-props',
                        'titleKey' => 'components.button.propGroups.group.title',
                        'descKey' => 'components.button.propGroups.group.desc',
                        'items' => [
                            ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Arranges child buttons horizontally or vertically.'],
                            ['attached', 'boolean', 'false', 'Collapses adjacent button borders cleanly into one joined segmented bar.'],
                            ['variant', "'default' | 'outline' | 'ghost' | 'transparent' | 'surface' | 'attached' | 'plain' | 'unstyled'", "'default'", 'Group container frame styling.'],
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", '—', 'Applies spacing padding smoothly around non-attached button groups.'],
                        ],
                    ],
                ],
            ],

            'badge' => [
                'route' => 'docs.react.badge.index',
                'groupKey' => 'actions',
                'badges' => ['10 variants', '5 sizes', 'dot / dotPulse', 'animation', 'onDismiss', 'prefix / suffix / href'],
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
  const [visible, setVisible] = useState(true);
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="success" dot dotPulse>Live</Badge>
      <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
      {visible && <Badge variant="secondary" onDismiss={() => setVisible(false)}>Filter: Rust</Badge>}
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
      <Badge variant="success">Success</Badge>
      <Badge variant="warning">Warning</Badge>
      <Badge variant="destructive">Destructive</Badge>
      <Badge variant="danger">Danger</Badge>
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
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge size="xs">xs</Badge>
      <Badge size="sm">sm</Badge>
      <Badge size="md">md</Badge>
      <Badge size="lg">lg</Badge>
      <Badge size="xl">xl</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'indicators',
                        'titleKey' => 'components.badge.sections.indicators.title',
                        'descKey' => 'components.badge.sections.indicators.desc',
                        'demo' => 'badge-indicators',
                        'code' => <<<'TSX'
import { Badge } from 'vibeui';

export function BadgeIndicators() {
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="success" dot>Operational</Badge>
      <Badge variant="success" dot dotPulse>Streaming</Badge>
      <Badge variant="warning" animation="pulse">Indexing</Badge>
      <Badge variant="destructive" dot dotPulse>Degraded</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'affixes',
                        'titleKey' => 'components.badge.sections.affixes.title',
                        'descKey' => 'components.badge.sections.affixes.desc',
                        'demo' => 'badge-affixes',
                        'code' => <<<'TSX'
import { Badge } from 'vibeui';

export function BadgeAffixes() {
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
      <Badge variant="secondary" suffix="ms">14.2</Badge>
      <Badge variant="info" href="/docs/react/badge">Clickable Link Badge</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'dismiss',
                        'titleKey' => 'components.badge.sections.dismiss.title',
                        'descKey' => 'components.badge.sections.dismiss.desc',
                        'demo' => 'badge-dismiss',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Badge } from 'vibeui';

export function DismissibleBadges() {
  const [tags, setTags] = useState(['React 19', 'Inertia v3', 'Rust Axum']);
  return (
    <div className="flex flex-wrap gap-2">
      {tags.map((tag) => (
        <Badge key={tag} variant="secondary" className="rounded-full" onDismiss={() => setTags((p) => p.filter((x) => x !== tag))}>
          {tag}
        </Badge>
      ))}
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'Semantic surface contrast token.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Pill height, spacing, icon dimensions, and text scaling.'],
                    ['dot / dotPulse', 'boolean / boolean', 'false / false', 'Prepends a colored indicator circle with optional live ripple pulse animation.'],
                    ['pulse / animation', "boolean / false | 'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble'", 'false / false', 'Animates the entire badge pill attentionally.'],
                    ['icon / trailingIcon', 'ReactNode', '—', 'Inline vector icon slots before or after badge children.'],
                    ['prefix / suffix', 'ReactNode', '—', 'Muted monospace prefix or suffix annotations (e.g. v / ms).'],
                    ['onDismiss / dismissLabel', '() => void / string', '— / "Remove"', 'Renders an accessible × close trigger on dismissible filter badges.'],
                    ['href', 'string', '—', 'Turns badge into a styled interactive <a> hyperlink.'],
                ],
            ],

            'avatar' => [
                'route' => 'docs.react.avatar.index',
                'groupKey' => 'actions',
                'badges' => ['initials', 'auto color hash', 'indicator: online|busy|away|offline', 'shape: circle|square', 'AvatarGroup'],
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
    <div className="flex flex-wrap items-center gap-6">
      <Avatar name="Fahril Pratama" indicator="online" />
      <AvatarGroup max={3}>
        <Avatar name="Alice" />
        <Avatar name="Bob" />
        <Avatar name="Charlie" />
        <Avatar name="Diana" />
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

export function AvatarColors() {
  return (
    <div className="flex flex-wrap gap-3">
      <Avatar name="Auto Seed" color="auto" />
      <Avatar name="Primary" color="primary" />
      <Avatar name="Success" color="success" />
      <Avatar name="Warning" color="warning" />
      <Avatar name="Danger" color="danger" />
      <Avatar name="Info" color="info" />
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
      <Avatar size="xs" name="XS" />
      <Avatar size="sm" name="SM" />
      <Avatar size="md" name="MD" />
      <Avatar size="lg" name="LG" />
      <Avatar size="xl" name="XL" />
      <Avatar size="2xl" name="2X" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'shapes',
                        'titleKey' => 'components.avatar.sections.shapes.title',
                        'descKey' => 'components.avatar.sections.shapes.desc',
                        'demo' => 'avatar-shapes',
                        'code' => <<<'TSX'
import { Avatar } from 'vibeui';

export function AvatarShapes() {
  return (
    <div className="flex flex-wrap items-center gap-4">
      <Avatar name="Fahril Dev" shape="circle" indicator="online" />
      <Avatar name="Lina Ops" shape="square" indicator="busy" color="info" />
      <Avatar initials="VX" shape="square" indicator="away" color="warning" />
      <Avatar src="/invalid.jpg" name="Broken Fallback" indicator="offline" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'group',
                        'titleKey' => 'components.avatar.sections.group.title',
                        'descKey' => 'components.avatar.sections.group.desc',
                        'demo' => 'avatar-group',
                        'code' => <<<'TSX'
import { Avatar, AvatarGroup } from 'vibeui';

export function AvatarStack() {
  return (
    <AvatarGroup size="md" max={3}>
      <Avatar name="Alice Ray" color="primary" />
      <Avatar name="Bob Chen" color="success" />
      <Avatar name="Cara Lin" color="warning" />
      <Avatar name="Dan Park" color="info" />
      <Avatar name="Eva Wu" color="danger" />
    </AvatarGroup>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['src / alt', 'string | null / string', 'null', 'Image URL; falls back cleanly to computed initials on error or empty URL.'],
                    ['name / initials', 'string', '—', 'Full name auto-derives up to 2 uppercase initials unless initials is explicit.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'Avatar box diameter from 24px (xs) up to 80px (2xl).'],
                    ['shape', "'circle' | 'square'", "'circle'", 'Full circle or rounded-xl square framing.'],
                    ['color', "'auto' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info' | 'zinc'", "'auto'", 'Deterministic name seed hash or explicit semantic palette color.'],
                    ['indicator', "boolean | 'online' | 'offline' | 'busy' | 'away'", 'false', 'Status presence corner dot synced cleanly with avatar corner radius.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'avatar-group-props',
                        'titleKey' => 'components.avatar.propGroups.group.title',
                        'descKey' => 'components.avatar.propGroups.group.desc',
                        'items' => [
                            ['size', 'AvatarSize', "'md'", 'Propagates shared uniform dimensions to stacked avatars.'],
                            ['max', 'number', '—', 'Slices overflowing avatars into an automatic +N summary ring badge.'],
                        ],
                    ],
                ],
            ],

            'swipe' => [
                'route' => 'docs.react.swipe.index',
                'groupKey' => 'actions',
                'badges' => ['drag / keyboard threshold', 'autoReset', 'async onConfirm', '7 variants', '5 sizes'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.swipe.sections.overview.title',
                        'descKey' => 'components.swipe.sections.overview.desc',
                        'demo' => 'swipe-overview',
                        'code' => <<<'TSX'
import { Swipe } from 'vibeui';

export function SwipeOverview() {
  return <Swipe label="Slide to authorize deploy" confirmedLabel="Deployed" onConfirm={() => console.log('Confirmed')} />;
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
    <div className="space-y-3 max-w-md">
      <Swipe variant="primary" label="Primary Deploy" />
      <Swipe variant="success" label="Success Confirm" />
      <Swipe variant="destructive" label="Destructive Purge" />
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
      <Swipe size="xs" label="xs track" />
      <Swipe size="md" label="md track" />
      <Swipe size="xl" label="xl track" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'async',
                        'titleKey' => 'components.swipe.sections.async.title',
                        'descKey' => 'components.swipe.sections.async.desc',
                        'demo' => 'swipe-async',
                        'code' => <<<'TSX'
import { Swipe } from 'vibeui';

export function AsyncSwipe() {
  return (
    <Swipe
      variant="destructive"
      label="Slide to purge cache"
      loadingLabel="Purging keys..."
      confirmedLabel="Cache Cleared"
      threshold={0.8}
      autoReset={1400}
      onConfirm={async () => await fetch('/api/cache/purge', { method: 'POST' })}
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label / confirmedLabel / loadingLabel', 'string', 'defaults', 'State labels rendered along center track at rest, loading, and confirmed states.'],
                    ['variant', "'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary'", "'primary'", 'Semantic thumb & progress fill palette.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Track height (36px–64px) and thumb sizing.'],
                    ['threshold', 'number (0–1)', '0.85', 'Fraction of horizontal track drag distance required to commit action.'],
                    ['autoReset', 'boolean | number', 'false', 'Resets track cleanly back to rest state after true or millisecond delay.'],
                    ['loading / disabled', 'boolean', 'false', 'Prevents drag interaction cleanly during async execution or locks.'],
                    ['onConfirm', '() => void | Promise<void>', '—', 'Async callback triggered when drag exceeds threshold (shows spinner while pending).'],
                ],
            ],

            'clipboard' => [
                'route' => 'docs.react.clipboard.index',
                'groupKey' => 'actions',
                'badges' => ['mode: inline|box', 'masked secrets', 'bubble', 'duration', '10 variants'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.clipboard.sections.overview.title',
                        'descKey' => 'components.clipboard.sections.overview.desc',
                        'demo' => 'clipboard-overview',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardOverview() {
  return <Clipboard mode="box" variant="code" prefix="$" value="npm install vibeui" />;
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
    <div className="flex flex-wrap gap-3">
      <Clipboard mode="inline" variant="secondary" buttonText="Secondary" value="abc" />
      <Clipboard mode="inline" variant="primary" buttonText="Primary" value="abc" />
      <Clipboard mode="inline" variant="ghost" buttonText="Ghost" value="abc" />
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
    <div className="space-y-3 max-w-md">
      <Clipboard mode="box" size="xs" value="xs size" />
      <Clipboard mode="box" size="md" value="md size" />
      <Clipboard mode="box" size="xl" value="xl size" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.clipboard.sections.modes.title',
                        'descKey' => 'components.clipboard.sections.modes.desc',
                        'demo' => 'clipboard-modes',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardModes() {
  return (
    <div className="space-y-4">
      <Clipboard mode="box" variant="code" prefix="$" value="npx vibeui add modal table toast" />
      <Clipboard mode="box" masked label="Webhook Secret" value="whsec_live_9f8a7c6b5e4d" />
      <Clipboard mode="inline" variant="secondary" buttonText="Copy Key" copiedText="Copied!" value="VIBE-2026-PRO" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'bubbles',
                        'titleKey' => 'components.clipboard.sections.bubbles.title',
                        'descKey' => 'components.clipboard.sections.bubbles.desc',
                        'demo' => 'clipboard-bubbles',
                        'code' => <<<'TSX'
import { Clipboard } from 'vibeui';

export function ClipboardBubbles() {
  return (
    <div className="flex flex-wrap gap-3">
      <Clipboard mode="inline" variant="secondary" bubble="top" buttonText="Bubble Top" value="top" />
      <Clipboard mode="inline" variant="secondary" bubble="bottom" buttonText="Bubble Bottom" value="bottom" />
      <Clipboard mode="inline" variant="secondary" bubble="right" buttonText="Bubble Right" value="right" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', 'required', 'Exact raw payload string written silently to navigator.clipboard.'],
                    ['mode', "'inline' | 'box'", "'inline'", 'Compact action button or boxed copyable field container.'],
                    ['variant', "'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default' | 'field' | 'input' | 'code' | 'box'", "'secondary'", 'Visual surface chrome for button or boxed field.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' .. 'icon-xl'", "'md'", 'Height & spacing tokens matching sibling Inputs and Buttons.'],
                    ['masked', 'boolean', 'false', 'Conceals confidential secrets in bullets visually while copying real value.'],
                    ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'Floating confirmation tooltip direction when copied.'],
                    ['duration', 'number', '2000', 'Milliseconds before copied confirmation reverts automatically.'],
                    ['prefix / icon / label / description', 'ReactNode', '—', 'Affix symbol, icon override, label, and description metadata.'],
                    ['buttonText / copiedText / failedText', 'string', 'defaults', 'Localized status copy displayed in inline/bubble feedback.'],
                    ['onCopy / disabled', '(value: string) => void / boolean', '—', 'Success callback hook and disabled state.'],
                ],
            ],

            'card' => [
                'route' => 'docs.react.card.index',
                'groupKey' => 'actions',
                'badges' => ['7 variants', 'CardHeader', 'CardContent', 'CardFooter', 'CardAlert (4 appearances)'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.card.sections.overview.title',
                        'descKey' => 'components.card.sections.overview.desc',
                        'demo' => 'card-overview',
                        'code' => <<<'TSX'
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter, Button } from 'vibeui';

export function CardOverview() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Production Database</CardTitle>
        <CardDescription>PostgreSQL 17 Primary</CardDescription>
      </CardHeader>
      <CardContent>Connection pooling healthy.</CardContent>
      <CardFooter>
        <Button variant="secondary">Inspect</Button>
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
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'card-variant-default', 'code' => '<Card variant="default">...</Card>'],
                            ['title' => 'variant="outline"', 'demo' => 'card-variant-outline', 'code' => '<Card variant="outline">...</Card>'],
                            ['title' => 'variant="muted"', 'demo' => 'card-variant-muted', 'code' => '<Card variant="muted">...</Card>'],
                            ['title' => 'variant="flat"', 'demo' => 'card-variant-flat', 'code' => '<Card variant="flat">...</Card>'],
                            ['title' => 'variant="elevated"', 'demo' => 'card-variant-elevated', 'code' => '<Card variant="elevated">...</Card>'],
                            ['title' => 'variant="ghost"', 'demo' => 'card-variant-ghost', 'code' => '<Card variant="ghost">...</Card>'],
                            ['title' => 'variant="container"', 'demo' => 'card-variant-container', 'code' => '<Card variant="container">...</Card>'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.card.sections.sizes.title',
                        'descKey' => 'components.card.sections.sizes.desc',
                        'demo' => 'card-sizes',
                        'code' => <<<'TSX'
import { Card } from 'vibeui';

export function CardPaddingSizes() {
  return (
    <div className="space-y-3">
      <Card className="p-3 text-xs">Compact Card (p-3)</Card>
      <Card className="p-6 text-sm">Roomy Feature Card (p-6)</Card>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'alerts',
                        'titleKey' => 'components.card.sections.alerts.title',
                        'descKey' => 'components.card.sections.alerts.desc',
                        'demo' => 'card-alerts',
                        'code' => <<<'TSX'
import { CardAlert } from 'vibeui';

export function CardAlerts() {
  return (
    <div className="space-y-3">
      <CardAlert variant="info" appearance="subtle" title="Subtle Banner" description="Contextual info note." />
      <CardAlert variant="success" appearance="accent-left" title="Deployed" description="Zero downtime." dismissible />
      <CardAlert variant="warning" appearance="outline" title="Quota Warning" description="85% used." />
      <CardAlert variant="destructive" appearance="solid" title="Critical" description="Webhook failed." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'composition',
                        'titleKey' => 'components.card.sections.composition.title',
                        'descKey' => 'components.card.sections.composition.desc',
                        'demo' => 'card-composition',
                        'code' => <<<'TSX'
import { Badge, Button, Card, CardAlert, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from 'vibeui';

export function ClusterStatusCard() {
  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle>Axum Cluster Node</CardTitle>
          <Badge variant="success" dot dotPulse>Healthy</Badge>
        </div>
        <CardDescription>ap-southeast-1</CardDescription>
      </CardHeader>
      <CardContent>
        <CardAlert variant="info" appearance="subtle" title="SSR Active" description="Zero cold starts." />
      </CardContent>
      <CardFooter className="justify-end gap-2">
        <Button variant="secondary">View Logs</Button>
        <Button variant="primary">Scale Node</Button>
      </CardFooter>
    </Card>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'outline' | 'muted' | 'flat' | 'elevated' | 'ghost' | 'container'", "'default'", 'Surface border, backdrop, elevation shadow, and token background.'],
                    ['className', 'string', '—', 'Adjust padding (`p-3`, `p-6`) or radius (`rounded-2xl`) seamlessly via cn().'],
                ],
                'propGroups' => [
                    [
                        'id' => 'card-subcomponents',
                        'titleKey' => 'components.card.propGroups.subcomponents.title',
                        'descKey' => 'components.card.propGroups.subcomponents.desc',
                        'headers' => ['Component', 'Default Role', 'Styling'],
                        'items' => [
                            ['CardHeader', 'Flex header block', 'Bottom hairline divider with 6px vertical spacing for title and description.'],
                            ['CardTitle', '<h3> headline', 'Tracking-tight bold headline respecting dark/light foreground contrast.'],
                            ['CardDescription', '<p> muted subtitle', 'Readable muted description aligned under CardTitle.'],
                            ['CardContent', 'Body container', 'Standard 16px vertical padding framing inputs, charts, or prose.'],
                            ['CardFooter', 'Flex action bar', 'Top hairline divider with `justify-between` spacing for toolbar buttons.'],
                        ],
                    ],
                    [
                        'id' => 'card-alert-props',
                        'titleKey' => 'components.card.propGroups.alert.title',
                        'descKey' => 'components.card.propGroups.alert.desc',
                        'items' => [
                            ['variant', "'default' | 'neutral' | 'info' | 'success' | 'warning' | 'destructive' | 'danger' | 'primary'", "'info'", 'Semantic palette tone paired with matching SVG icon.'],
                            ['appearance', "'subtle' | 'outline' | 'solid' | 'accent-left'", "'subtle'", 'Visual emphasis weight inside cards or form sections.'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'Compact, standard, or generous alert padding and icon scale.'],
                            ['title / description / icon', 'ReactNode', '—', 'Headline, body text, and optional custom SVG icon override.'],
                            ['dismissible', 'boolean', 'false', 'Mounts close button hiding the inline CardAlert cleanly when clicked.'],
                        ],
                    ],
                ],
            ],

            'separator' => [
                'route' => 'docs.react.separator.index',
                'groupKey' => 'actions',
                'badges' => ['orientation: horizontal|vertical', 'inline text divider', 'role="separator"'],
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
    <div className="space-y-4">
      <Separator />
      <Separator text="OR" />
      <div className="flex items-center gap-3 h-5">
        <span>Left</span>
        <Separator orientation="vertical" />
        <span>Right</span>
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'context',
                        'titleKey' => 'components.separator.sections.context.title',
                        'descKey' => 'components.separator.sections.context.desc',
                        'demo' => 'separator-context',
                        'code' => <<<'TSX'
import { Button, Separator } from 'vibeui';

export function AuthDividerCard() {
  return (
    <div className="space-y-4">
      <Button className="w-full" variant="secondary">Continue with GitHub SSO</Button>
      <Separator text="OR CONTINUE WITH EMAIL" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'Direction rendered with semantic aria-orientation attribute.'],
                    ['text', 'ReactNode', '—', 'Centered inline text/badge splitting horizontal rule into two balanced halves.'],
                    ['className', 'string', '—', 'Margin, height (for vertical), or opacity overrides.'],
                ],
            ],

            'header' => [
                'route' => 'docs.react.header.index',
                'groupKey' => 'actions',
                'badges' => ['5 variants', '3 sizes', 'sticky backdrop blur', 'brand & actions'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.header.sections.overview.title',
                        'descKey' => 'components.header.sections.overview.desc',
                        'demo' => 'header-overview',
                        'code' => <<<'TSX'
import { Button, Header } from 'vibeui';

export function HeaderOverview() {
  return <Header brand={<span className="font-bold">Vibe Cloud</span>} actions={<Button variant="secondary">Sign In</Button>} />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.header.sections.variants.title',
                        'descKey' => 'components.header.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'header-variant-default', 'code' => '<Header variant="default" brand="Vibe" />'],
                            ['title' => 'variant="glass"', 'demo' => 'header-variant-glass', 'code' => '<Header variant="glass" brand="Vibe" />'],
                            ['title' => 'variant="bordered"', 'demo' => 'header-variant-bordered', 'code' => '<Header variant="bordered" brand="Vibe" />'],
                            ['title' => 'variant="transparent"', 'demo' => 'header-variant-transparent', 'code' => '<Header variant="transparent" brand="Vibe" />'],
                            ['title' => 'variant="primary"', 'demo' => 'header-variant-primary', 'code' => '<Header variant="primary" brand="Vibe" />'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.header.sections.sizes.title',
                        'descKey' => 'components.header.sections.sizes.desc',
                        'demo' => 'header-sizes',
                        'code' => <<<'TSX'
import { Header } from 'vibeui';

export function HeaderSizes() {
  return (
    <div className="space-y-3">
      <Header size="sm" variant="bordered" brand="sm (48px)" />
      <Header size="md" variant="bordered" brand="md (56px)" />
      <Header size="lg" variant="bordered" brand="lg (64px)" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sticky',
                        'titleKey' => 'components.header.sections.sticky.title',
                        'descKey' => 'components.header.sections.sticky.desc',
                        'demo' => 'header-sticky',
                        'code' => <<<'TSX'
import { Button, Header } from 'vibeui';

export function StickyGlassHeader() {
  return (
    <Header
      sticky
      variant="glass"
      brand={<span className="font-bold">Sticky Glass Header</span>}
      actions={<Button size="xs" variant="secondary">Docs</Button>}
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'glass' | 'bordered' | 'transparent' | 'primary'", "'default'", 'Surface bar fill, backdrop-blur filter, or border chrome.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Sets exact height (48px, 56px, 64px) and horizontal padding.'],
                    ['sticky', 'boolean', 'false', 'Applies sticky top-0 z-40 pinning over scrollable containers.'],
                    ['brand / actions', 'ReactNode', '—', 'Leading brand/navigation group and trailing toolbar slot.'],
                ],
            ],

            'nav' => [
                'route' => 'docs.react.nav.index',
                'groupKey' => 'actions',
                'badges' => ['sidebar | primary | subtle | line', 'density', 'indicator', 'NavGroup accordion', 'renderLink'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.nav.sections.overview.title',
                        'descKey' => 'components.nav.sections.overview.desc',
                        'demo' => 'nav-overview',
                        'code' => <<<'TSX'
import { Nav, NavLabel, NavGroup, NavItem } from 'vibeui';

export function NavOverview() {
  return (
    <Nav variant="sidebar">
      <NavLabel>Workspace</NavLabel>
      <NavItem href="/dashboard" active>Overview</NavItem>
      <NavGroup title="Settings" defaultOpen>
        <NavItem href="/billing">Billing</NavItem>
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
                        'previews' => [
                            ['title' => 'variant="sidebar"', 'demo' => 'nav-variant-sidebar', 'code' => '<Nav variant="sidebar">...</Nav>'],
                            ['title' => 'variant="primary"', 'demo' => 'nav-variant-primary', 'code' => '<Nav variant="primary">...</Nav>'],
                            ['title' => 'variant="subtle"', 'demo' => 'nav-variant-subtle', 'code' => '<Nav variant="subtle">...</Nav>'],
                            ['title' => 'variant="line"', 'demo' => 'nav-variant-line', 'code' => '<Nav variant="line">...</Nav>'],
                        ],
                    ],
                    [
                        'id' => 'density',
                        'titleKey' => 'components.nav.sections.density.title',
                        'descKey' => 'components.nav.sections.density.desc',
                        'demo' => 'nav-density',
                        'code' => <<<'TSX'
import { Nav, NavLabel, NavItem } from 'vibeui';

export function NavDensities() {
  return (
    <Nav variant="sidebar" density="compact" indicator>
      <NavLabel>Compact Indicator</NavLabel>
      <NavItem active badge="New">Dashboard</NavItem>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'groups',
                        'titleKey' => 'components.nav.sections.groups.title',
                        'descKey' => 'components.nav.sections.groups.desc',
                        'demo' => 'nav-groups',
                        'code' => <<<'TSX'
import { Link } from '@inertiajs/react';
import { Nav, NavGroup, NavItem, NavLabel } from 'vibeui';

export function SidebarNavGroups() {
  return (
    <Nav variant="sidebar" indicator>
      <NavLabel>Platform</NavLabel>
      <NavItem href="/logs" renderLink={(p) => <Link href={p.href!} className={p.className}>{p.children}</Link>}>Logs</NavItem>
      <NavGroup title="Observability" defaultOpen>
        <NavItem href="/alerts">Alert Rules</NavItem>
      </NavGroup>
    </Nav>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'sidebar' | 'primary' | 'subtle' | 'line'", "'sidebar'", 'Active item styling propagated via React Context to NavItem links.'],
                    ['density', "'compact' | 'default' | 'relaxed'", "'default'", 'Vertical item padding & font sizing across the sidebar tree.'],
                    ['indicator', 'boolean', 'false', 'Enables sidebar active edge indicator accents.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'nav-group-item-props',
                        'titleKey' => 'components.nav.propGroups.subcomponents.title',
                        'descKey' => 'components.nav.propGroups.subcomponents.desc',
                        'items' => [
                            ['NavGroup.title / icon / defaultOpen', 'ReactNode / boolean', '— / false', 'Collapsible vertical accordion group containing nested NavItem links.'],
                            ['NavItem.active / icon / badge', 'boolean / ReactNode', 'false', 'Active page marker (sets aria-current="page") + icon & trailing count pill.'],
                            ['NavItem.renderLink', '(props) => ReactNode', '<a> tag', 'Pluggable router wrapper for Inertia <Link> client navigation.'],
                            ['NavLabel', 'HTMLAttributes<HTMLDivElement>', '—', 'Uppercase muted section heading inside navigation lists.'],
                        ],
                    ],
                ],
            ],

            'breadcrumb' => [
                'route' => 'docs.react.breadcrumb.index',
                'groupKey' => 'actions',
                'badges' => ['chevron | slash | arrow | dot', 'maxItems collapse', 'showHome', 'aria-current'],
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
                        'previews' => [
                            ['title' => 'separator="chevron"', 'demo' => 'breadcrumb-variant-chevron', 'code' => '<Breadcrumb separator="chevron" items={[...]} />'],
                            ['title' => 'separator="slash"', 'demo' => 'breadcrumb-variant-slash', 'code' => '<Breadcrumb separator="slash" items={[...]} />'],
                            ['title' => 'separator="arrow"', 'demo' => 'breadcrumb-variant-arrow', 'code' => '<Breadcrumb separator="arrow" items={[...]} />'],
                            ['title' => 'separator="dot"', 'demo' => 'breadcrumb-variant-dot', 'code' => '<Breadcrumb separator="dot" items={[...]} />'],
                        ],
                    ],
                    [
                        'id' => 'collapse',
                        'titleKey' => 'components.breadcrumb.sections.collapse.title',
                        'descKey' => 'components.breadcrumb.sections.collapse.desc',
                        'demo' => 'breadcrumb-collapse',
                        'code' => <<<'TSX'
import { Breadcrumb } from 'vibeui';

export function CollapsedBreadcrumb() {
  return (
    <Breadcrumb
      maxItems={3}
      separator="chevron"
      items={[
        { label: 'Org', href: '#org' },
        { label: 'Cluster', href: '#cluster' },
        { label: 'Workloads', href: '#workloads' },
        { label: 'Edge API', current: true },
      ]}
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['items', 'BreadcrumbItemData[]', '[]', 'Ordered trail segments rendered inside semantic <nav aria-label="Breadcrumb">.'],
                    ['separator', "'chevron' | 'slash' | 'arrow' | 'dot'", "'chevron'", 'Visual separator symbol between trail items.'],
                    ['maxItems', 'number', '—', 'Automatically collapses middle segments to `…` when item count exceeds limit (>= 3).'],
                    ['showHome / homeHref', 'boolean / string', "true / '/'", 'Prepends accessible Home link before trail items cleanly.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'breadcrumb-item-props',
                        'titleKey' => 'components.breadcrumb.propGroups.item.title',
                        'descKey' => 'components.breadcrumb.propGroups.item.desc',
                        'headers' => ['Key', 'Type', 'Notes'],
                        'items' => [
                            ['label', 'ReactNode', 'Rendered link or active leaf text.'],
                            ['href', 'string?', 'Destination path; omits anchor element when undefined.'],
                            ['current', 'boolean?', 'Marks active page leaf with aria-current="page" and muted emphasis.'],
                        ],
                    ],
                ],
            ],

            'grid' => [
                'route' => 'docs.react.grid.index',
                'groupKey' => 'actions',
                'badges' => ['cols: 1..12', 'gap: 2..6', 'GridItem colSpan'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.grid.sections.overview.title',
                        'descKey' => 'components.grid.sections.overview.desc',
                        'demo' => 'grid-overview',
                        'code' => <<<'TSX'
import { Grid, GridItem } from 'vibeui';

export function GridOverview() {
  return (
    <Grid cols={3} gap="4">
      <GridItem>Compute Cluster</GridItem>
      <GridItem>Edge Cache</GridItem>
      <GridItem>Queue Worker</GridItem>
    </Grid>
  );
}
TSX,
                    ],
                    [
                        'id' => 'columns',
                        'titleKey' => 'components.grid.sections.columns.title',
                        'descKey' => 'components.grid.sections.columns.desc',
                        'demo' => 'grid-columns',
                        'code' => <<<'TSX'
import { Grid, GridItem } from 'vibeui';

export function GridFourColumns() {
  return (
    <Grid cols={4} gap="3">
      <GridItem>1 / 4</GridItem>
      <GridItem>2 / 4</GridItem>
      <GridItem>3 / 4</GridItem>
      <GridItem>4 / 4</GridItem>
    </Grid>
  );
}
TSX,
                    ],
                    [
                        'id' => 'bento',
                        'titleKey' => 'components.grid.sections.bento.title',
                        'descKey' => 'components.grid.sections.bento.desc',
                        'demo' => 'grid-bento',
                        'code' => <<<'TSX'
import { Grid, GridItem } from 'vibeui';

export function BentoGrid() {
  return (
    <Grid cols={12} gap="4">
      <GridItem colSpan={8}>colSpan=8 Main Workspace</GridItem>
      <GridItem colSpan={4}>colSpan=4 Inspector</GridItem>
    </Grid>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['cols', '1 | 2 | 3 | 4 | 6 | 12', '3', 'Responsive CSS Grid column breakpoints collapsing cleanly to 1-col on mobile.'],
                    ['gap', "'2' | '3' | '4' | '6'", "'4'", 'Uniform Tailwind gap rhythm across horizontal and vertical tracks.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'grid-item-props',
                        'titleKey' => 'components.grid.propGroups.item.title',
                        'descKey' => 'components.grid.propGroups.item.desc',
                        'items' => [
                            ['colSpan', '1 | 2 | 3 | 4 | 6 | 8 | 12', '—', 'Responsive md:col-span-* width for asymmetrical Bento grid compositions.'],
                        ],
                    ],
                ],
            ],

            'grid-list' => [
                'route' => 'docs.react.grid-list.index',
                'groupKey' => 'actions',
                'badges' => ['Grid / List switcher', 'defaultLayout', 'showSwitcher', 'badge & actions'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.grid-list.sections.overview.title',
                        'descKey' => 'components.grid-list.sections.overview.desc',
                        'demo' => 'grid-list-overview',
                        'code' => <<<'TSX'
import { Card, CardHeader, CardTitle, GridList } from 'vibeui';

export function GridListOverview() {
  return (
    <GridList title="Deployed Apps" badge="3" defaultLayout="grid" showSwitcher>
      <Card><CardHeader><CardTitle>api-gateway</CardTitle></CardHeader></Card>
      <Card><CardHeader><CardTitle>billing-worker</CardTitle></CardHeader></Card>
    </GridList>
  );
}
TSX,
                    ],
                    [
                        'id' => 'custom',
                        'titleKey' => 'components.grid-list.sections.custom.title',
                        'descKey' => 'components.grid-list.sections.custom.desc',
                        'demo' => 'grid-list-custom',
                        'code' => <<<'TSX'
import { Button, Card, CardDescription, CardHeader, CardTitle, GridList } from 'vibeui';

export function CustomGridList() {
  return (
    <GridList
      title="Cluster Nodes"
      description="Pre-configured list layout with actions."
      badge="3 active"
      defaultLayout="list"
      actions={<Button size="xs" variant="secondary">Export CSV</Button>}
    >
      <Card>
        <CardHeader>
          <CardTitle className="text-sm">edge-sin-01</CardTitle>
          <CardDescription>Singapore · 99.99% uptime</CardDescription>
        </CardHeader>
      </Card>
    </GridList>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['title / description / badge', 'ReactNode', '—', 'Section heading metadata paired cleanly with secondary badge count.'],
                    ['actions', 'ReactNode', '—', 'Custom buttons placed left of the Grid/List view mode switcher.'],
                    ['defaultLayout', "'grid' | 'list'", "'grid'", 'Initial display orientation controlled cleanly inside local component state.'],
                    ['showSwitcher', 'boolean', 'true', 'Renders attached Grid/List ButtonGroup toggle in the header corner.'],
                    ['gridClassName / listClassName', 'string', 'responsive defaults', 'Tailwind grid or vertical stack classes toggled dynamically.'],
                ],
            ],

            'skeleton' => [
                'route' => 'docs.react.skeleton.index',
                'groupKey' => 'actions',
                'badges' => ['text | circle | avatar | rect | card | button', 'lines', 'animated', 'width / height'],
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
    <div className="space-y-3">
      <Skeleton variant="text" lines={3} />
      <Skeleton variant="card" />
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
                        'code' => <<<'TSX'
import { Skeleton } from 'vibeui';

export function SkeletonShapes() {
  return (
    <div className="flex flex-wrap items-center gap-4">
      <Skeleton variant="avatar" />
      <Skeleton variant="circle" />
      <Skeleton variant="button" />
      <Skeleton variant="rect" width="160px" height="40px" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'toggle',
                        'titleKey' => 'components.skeleton.sections.toggle.title',
                        'descKey' => 'components.skeleton.sections.toggle.desc',
                        'demo' => 'skeleton-toggle',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Card, CardHeader, CardTitle, Skeleton } from 'vibeui';

export function AsyncSkeletonSwitch() {
  const [ready, setReady] = useState(false);
  return (
    <div className="space-y-3">
      <Button size="xs" variant="secondary" onClick={() => setReady((v) => !v)}>Toggle Loaded</Button>
      {ready ? <Card><CardHeader><CardTitle>Report Ready</CardTitle></CardHeader></Card> : <Skeleton variant="rect" height="68px" />}
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button'", "'text'", 'Preset loading placeholder geometry matching Vibe UI controls.'],
                    ['lines', 'number', '1', 'Renders multi-line paragraph skeletons (last line trims cleanly to 75%).'],
                    ['width / height', 'string', '—', 'Explicit inline style dimensions overriding variant size defaults.'],
                    ['animated', 'boolean', 'true', 'Applies smooth Tailwind `animate-pulse` shimmer automatically.'],
                ],
            ],

            'empty' => [
                'route' => 'docs.react.empty.index',
                'groupKey' => 'actions',
                'badges' => ['default | card | dashed | compact', 'sm | md | lg', 'icon', 'action CTA'],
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
      title="No invoices matched"
      description="Try clearing search filters or generate your first invoice."
      action={<Button variant="primary">Create Invoice</Button>}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.empty.sections.variants.title',
                        'descKey' => 'components.empty.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'empty-variant-default', 'code' => '<Empty variant="default" />'],
                            ['title' => 'variant="card"', 'demo' => 'empty-variant-card', 'code' => '<Empty variant="card" />'],
                            ['title' => 'variant="dashed"', 'demo' => 'empty-variant-dashed', 'code' => '<Empty variant="dashed" />'],
                            ['title' => 'variant="compact"', 'demo' => 'empty-variant-compact', 'code' => '<Empty variant="compact" />'],
                        ],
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
    <div className="space-y-4">
      <Empty size="sm" title="Compact Empty" />
      <Empty size="md" title="Default Empty" />
      <Empty size="lg" title="Spacious Hero Empty" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'custom',
                        'titleKey' => 'components.empty.sections.custom.title',
                        'descKey' => 'components.empty.sections.custom.desc',
                        'demo' => 'empty-custom',
                        'code' => <<<'TSX'
import { Button, Empty } from 'vibeui';

export function EmptyWebhookState() {
  return (
    <Empty
      variant="card"
      size="lg"
      title="No Webhook Endpoints Yet"
      description="Create a signed endpoint to receive real-time Axum billing events."
      action={
        <div className="flex gap-2">
          <Button variant="secondary">CLI Instructions</Button>
          <Button variant="primary">Add Endpoint</Button>
        </div>
      }
    />
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['title / description', 'ReactNode', 'defaults', 'Primary headline and muted guidance text explaining empty data state.'],
                    ['icon', 'ReactNode', 'default SVG', 'Custom illustration or outline SVG scaled nicely inside rounded badge box.'],
                    ['action', 'ReactNode', '—', 'Call-to-action button(s) rendered cleanly underneath the message.'],
                    ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'dashed'", 'Surface border & background treatment matching surrounding context.'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'Vertical spacing and icon scale proportions.'],
                ],
            ],
        ];
    }
}
