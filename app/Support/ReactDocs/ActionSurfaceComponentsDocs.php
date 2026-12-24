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
                'secondaryBadge' => '<Button>',
                'heroPreview' => [
                    'demo' => 'button-overview',
                    'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

export function ButtonHeroPreview() {
  return (
    <div className="flex flex-wrap items-center justify-center gap-3">
      <Button variant="primary">Button</Button>
      <Button variant="secondary">Secondary</Button>
      <Button variant="secondary" size="icon-md" aria-label="Scroll to top">
        ↑
      </Button>
    </div>
  );
}
TSX,
                ],
                'installSlug' => 'button',
                'usage' => [
                    'descKey' => 'components.button.usage.desc',
                    'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

export function BasicButton() {
  return <Button>Save Changes</Button>;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'size',
                        'titleKey' => 'components.button.sections.sizes.title',
                        'descKey' => 'components.button.sections.sizes.desc',
                        'demo' => 'button-sizes',
                        'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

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
                        'id' => 'variants',
                        'titleKey' => 'components.button.sections.variants.title',
                        'descKey' => 'components.button.sections.variants.desc',
                        'demo' => 'button-variants',
                        'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

export function ButtonVariants() {
  return (
    <div className="space-y-4">
      <div className="flex flex-wrap gap-2.5">
        <Button variant="default">Default</Button>
        <Button variant="primary">Primary</Button>
        <Button variant="secondary">Secondary</Button>
        <Button variant="outline">Outline</Button>
        <Button variant="ghost">Ghost</Button>
        <Button variant="surface">Surface</Button>
        <Button variant="link">Link</Button>
        <Button variant="tab">Tab</Button>
        <Button variant="plain">Plain</Button>
        <Button variant="unstyled">Unstyled</Button>
      </div>
      <div className="flex flex-wrap gap-2.5">
        <Button variant="destructive">Destructive</Button>
        <Button variant="danger">Danger</Button>
        <Button variant="success">Success</Button>
        <Button variant="warning">Warning</Button>
        <Button variant="info">Info</Button>
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'icon',
                        'titleKey' => 'components.button.sections.icon.title',
                        'descKey' => 'components.button.sections.icon.desc',
                        'demo' => 'button-icons',
                        'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

export function ButtonWithIcons() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button variant="primary"><DownloadIcon /><span>Download</span></Button>
      <Button variant="secondary"><span>Continue</span><ArrowRightIcon /></Button>
      <Button size="icon-md" variant="secondary" aria-label="Add"><PlusIcon /></Button>
      <Button variant="secondary" className="flex-col">
        <DownloadIcon />
        <span className="text-xs">Upload File</span>
      </Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'pill',
                        'titleKey' => 'components.button.sections.pill.title',
                        'descKey' => 'components.button.sections.pill.desc',
                        'demo' => 'button-pill',
                        'code' => <<<'TSX'
import { Button } from '@teknovate/vibeui';

export function PillButtons() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button variant="primary" className="rounded-full">Get Started</Button>
      <Button variant="secondary" className="rounded-full">Learn More</Button>
      <Button variant="secondary" size="icon-md" className="rounded-full" aria-label="Add">+</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'loading',
                        'titleKey' => 'components.button.sections.loading.title',
                        'descKey' => 'components.button.sections.loading.desc',
                        'demo' => 'button-loading',
                        'callout' => [
                            'variant' => 'info',
                            'titleKey' => 'components.button.sections.loading.callout_title',
                            'bodyKey' => 'components.button.sections.loading.callout_body',
                        ],
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button } from '@teknovate/vibeui';

export function LoadingButtons() {
  const [isProcessing, setIsProcessing] = useState(false);

  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button loading variant="primary">Saving...</Button>
      <Button loading="Deploying..." variant="secondary">Deploy App</Button>
      <Button
        variant="primary"
        loading={isProcessing ? 'Deploying...' : false}
        onClick={() => {
          setIsProcessing(true);
          setTimeout(() => setIsProcessing(false), 1800);
        }}
      >
        Click to Deploy
      </Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'animations-states',
                        'titleKey' => 'components.button.sections.animations.title',
                        'descKey' => 'components.button.sections.animations.desc',
                        'demo' => 'button-animations',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button } from '@teknovate/vibeui';

export function ButtonAnimationsAndStates() {
  const [anim, setAnim] = useState<'pop' | 'shake' | 'wobble' | null>(null);

  return (
    <div className="space-y-4">
      <div className="flex flex-wrap items-center gap-3">
        <Button variant="primary" pulse>Continuous Pulse</Button>
        <Button variant="secondary" animation={anim === 'pop' ? 'pop' : false} onClick={() => setAnim('pop')}>Click Pop</Button>
        <Button variant="destructive" animation={anim === 'shake' ? 'shake' : false} onClick={() => setAnim('shake')}>Click Shake</Button>
        <Button variant="warning" animation={anim === 'wobble' ? 'wobble' : false} onClick={() => setAnim('wobble')}>Click Wobble</Button>
      </div>
      <div className="flex flex-wrap items-center gap-3">
        <Button disabled variant="primary">Disabled Primary</Button>
        <Button type="submit" variant="primary">Submit Form</Button>
        <Button type="reset" variant="secondary">Reset Form</Button>
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'as-link',
                        'titleKey' => 'components.button.sections.links.title',
                        'descKey' => 'components.button.sections.links.desc',
                        'demo' => 'button-links',
                        'code' => <<<'TSX'
import { Link } from '@inertiajs/react';
import { Button } from '@teknovate/vibeui';

export function ButtonLinks() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Button href="/dashboard" variant="primary">Dashboard Link</Button>
      <Button
        href="/settings"
        variant="secondary"
        renderAnchor={(props) => <Link href={props.href!} className={props.className}>{props.children}</Link>}
      >
        Inertia Route
      </Button>
      <Button href="/docs/react/installation" variant="link">Text Hyperlink</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'button-group',
                        'titleKey' => 'components.button.sections.group.title',
                        'descKey' => 'components.button.sections.group.desc',
                        'demo' => 'button-group',
                        'code' => <<<'TSX'
import { Button, ButtonGroup } from '@teknovate/vibeui';

export function ButtonGroups() {
  return (
    <div className="flex flex-wrap items-start gap-6">
      <ButtonGroup variant="attached">
        <Button variant="secondary">Day</Button>
        <Button variant="primary">Week</Button>
        <Button variant="secondary">Month</Button>
      </ButtonGroup>
      <ButtonGroup orientation="vertical" variant="attached" className="w-40">
        <Button variant="default">Overview</Button>
        <Button variant="default">Reports</Button>
      </ButtonGroup>
    </div>
  );
}
TSX,
                        'highlights' => [
                            [
                                'titleKey' => 'components.button.sections.group.modes.mode_1',
                                'captionKey' => 'components.button.sections.group.mode_1',
                                'code' => <<<'TSX'
<ButtonGroup variant="attached">
  <Button variant="default">Daily</Button>
  <Button variant="primary">Monthly</Button>
</ButtonGroup>
TSX,
                            ],
                            [
                                'titleKey' => 'components.button.sections.group.modes.mode_2',
                                'captionKey' => 'components.button.sections.group.mode_2',
                                'code' => <<<'TSX'
<ButtonGroup variant="surface" size="md">
  <Button variant="secondary">Active</Button>
  <Button variant="ghost">Pending</Button>
</ButtonGroup>
TSX,
                            ],
                            [
                                'titleKey' => 'components.button.sections.group.modes.mode_3',
                                'captionKey' => 'components.button.sections.group.mode_3',
                                'code' => <<<'TSX'
<ButtonGroup variant="attached" className="rounded-full">
  <Button variant="secondary">Prev</Button>
  <Button variant="primary">Next</Button>
</ButtonGroup>
TSX,
                            ],
                            [
                                'titleKey' => 'components.button.sections.group.modes.mode_4',
                                'captionKey' => 'components.button.sections.group.mode_4',
                                'code' => <<<'TSX'
<ButtonGroup orientation="vertical" variant="attached" className="w-44">
  <Button variant="default">Overview</Button>
  <Button variant="default">Reports</Button>
</ButtonGroup>
TSX,
                            ],
                        ],
                    ],
                    [
                        'id' => 'resource-actions',
                        'titleKey' => 'components.button.sections.resource_actions.title',
                        'descKey' => 'components.button.sections.resource_actions.desc',
                        'demo' => 'button-resource-actions',
                        'code' => <<<'TSX'
import { ButtonDelete, ButtonEdit, ButtonShow } from '@teknovate/vibeui';

export function TokenRowActions() {
  return (
    <div className="flex items-center gap-1.5">
      <ButtonShow size="sm" variant="secondary" url="/api/tokens/94" onSuccess={(data) => console.log(data)} />
      <ButtonEdit size="sm" variant="secondary" href="/tokens/94/edit">Edit</ButtonEdit>
      <ButtonDelete
        size="sm"
        variant="secondary"
        confirm
        confirmTitle="Revoke API token?"
        confirmMessage="Requests using this key will fail immediately."
        onConfirm={async () => {
          await fetch('/api/tokens/94', { method: 'DELETE' });
        }}
      />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'link' | 'tab' | 'plain' | 'unstyled'", "'primary'", 'components.button.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl' | 'icon-2xl' | '10' | 'icon-10' | '12' | 'icon-12' | 'auto' | 'none'", "'md'", 'components.button.props.size'],
                    ['loading', 'boolean | string', 'false', 'components.button.props.loading'],
                    ['pulse', 'boolean', 'false', 'components.button.props.pulse'],
                    ['animation', "false | 'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble'", 'false', 'components.button.props.animation'],
                    ['href', 'string', '—', 'components.button.props.href'],
                    ['renderAnchor', '(props: AnchorHTMLAttributes<HTMLAnchorElement> & { children: ReactNode }) => ReactNode', '—', 'components.button.props.renderAnchor'],
                    ['type', "'button' | 'submit' | 'reset'", "'button'", 'components.button.props.type'],
                    ['disabled', 'boolean', 'false', 'components.button.props.disabled'],
                    ['className', 'string', '—', 'components.button.props.className'],
                    ['children', 'ReactNode', '—', 'components.button.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'button-group-props',
                        'titleKey' => 'components.button.propGroups.group.title',
                        'descKey' => 'components.button.propGroups.group.desc',
                        'items' => [
                            ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.button.propGroups.group.props.orientation'],
                            ['attached', 'boolean', 'false', 'components.button.propGroups.group.props.attached'],
                            ['segmented', 'boolean', 'false', 'components.button.propGroups.group.props.segmented'],
                            ['variant', "'default' | 'outline' | 'ghost' | 'transparent' | 'surface' | 'attached' | 'plain' | 'unstyled'", "'default'", 'components.button.propGroups.group.props.variant'],
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", '—', 'components.button.propGroups.group.props.size'],
                            ['className', 'string', '—', 'components.button.propGroups.group.props.className'],
                            ['children', 'ReactNode', '—', 'components.button.propGroups.group.props.children'],
                        ],
                    ],
                    [
                        'id' => 'button-action-props',
                        'titleKey' => 'components.button.propGroups.actions.title',
                        'descKey' => 'components.button.propGroups.actions.desc',
                        'items' => [
                            ['iconSizeClass', 'string', 'Auto', 'components.button.propGroups.actions.props.iconSizeClass'],
                            ['url', 'string', '—', 'components.button.propGroups.actions.props.url'],
                            ['method', 'string', "'GET' | 'DELETE'", 'components.button.propGroups.actions.props.method'],
                            ['headers', 'HeadersInit', 'Accept JSON + CSRF', 'components.button.propGroups.actions.props.headers'],
                            ['onLoad', '() => void | Promise<void>', '—', 'components.button.propGroups.actions.props.onLoad'],
                            ['onSuccess', '(data: unknown, response: Response) => void', '—', 'components.button.propGroups.actions.props.onSuccess'],
                            ['onError', '(error: unknown) => void', '—', 'components.button.propGroups.actions.props.onError'],
                        ],
                    ],
                    [
                        'id' => 'button-delete-props',
                        'titleKey' => 'components.button.propGroups.delete.title',
                        'descKey' => 'components.button.propGroups.delete.desc',
                        'items' => [
                            ['confirm', 'boolean', 'false', 'components.button.propGroups.delete.props.confirm'],
                            ['confirmTitle', 'string', "'Delete item?'", 'components.button.propGroups.delete.props.confirmTitle'],
                            ['confirmMessage', 'string', "'This action cannot be undone.'", 'components.button.propGroups.delete.props.confirmMessage'],
                            ['confirmText', 'string', "'Delete'", 'components.button.propGroups.delete.props.confirmText'],
                            ['cancelText', 'string', "'Cancel'", 'components.button.propGroups.delete.props.cancelText'],
                            ['destructive', 'boolean', 'true', 'components.button.propGroups.delete.props.destructive'],
                            ['method', "'DELETE' | 'POST' | 'PUT' | 'PATCH'", "'DELETE'", 'components.button.propGroups.delete.props.method'],
                            ['onConfirm', '() => void | Promise<void>', '—', 'components.button.propGroups.delete.props.onConfirm'],
                        ],
                    ],
                ],
            ],

            'badge' => [
                'route' => 'docs.react.badge.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Badge>',
                'heroPreview' => [
                    'demo' => 'badge-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Badge } from '@teknovate/vibeui';

export function BadgeHeroPreview() {
  const [visible, setVisible] = useState(true);
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="success" dot dotPulse>Live</Badge>
      <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
      {visible && <Badge variant="secondary" onDismiss={() => setVisible(false)}>Filter: TypeScript</Badge>}
    </div>
  );
}
TSX,
                ],
                'installSlug' => 'badge',
                'usage' => [
                    'descKey' => 'components.badge.usage.desc',
                    'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BasicBadge() {
  return <Badge variant="secondary">In Review</Badge>;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.badge.sections.variants.title',
                        'descKey' => 'components.badge.sections.variants.desc',
                        'demo' => 'badge-variants',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgeVariants() {
  return (
    <div className="flex flex-wrap gap-2">
      <Badge variant="default">Default</Badge>
      <Badge variant="primary">Primary</Badge>
      <Badge variant="secondary">Secondary</Badge>
      <Badge variant="outline">Outline</Badge>
      <Badge variant="ghost">Ghost</Badge>
      <Badge variant="destructive">Destructive</Badge>
      <Badge variant="danger">Danger</Badge>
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
import { Badge } from '@teknovate/vibeui';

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
                        'id' => 'pill',
                        'titleKey' => 'components.badge.sections.pill.title',
                        'descKey' => 'components.badge.sections.pill.desc',
                        'demo' => 'badge-pill',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgePillShape() {
  return (
    <div className="flex flex-wrap gap-2">
      <Badge className="rounded-full" variant="primary">Default Pill</Badge>
      <Badge className="rounded-full" variant="success">Success Pill</Badge>
      <Badge className="rounded-full" variant="info">Info Pill</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'status-dot',
                        'titleKey' => 'components.badge.sections.indicators.title',
                        'descKey' => 'components.badge.sections.indicators.desc',
                        'demo' => 'badge-indicators',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgeStatusDots() {
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="success" dot>Operational</Badge>
      <Badge variant="success" dot dotPulse>Live Streaming</Badge>
      <Badge variant="info" dot dotPulse>Queue Active</Badge>
      <Badge variant="destructive" dot dotPulse>Incident Alert</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'animations',
                        'titleKey' => 'components.badge.sections.animations.title',
                        'descKey' => 'components.badge.sections.animations.desc',
                        'demo' => 'badge-animations',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgeAnimations() {
  return (
    <div className="flex flex-wrap items-center gap-3">
      <Badge variant="primary" animation="pulse">animation="pulse"</Badge>
      <Badge variant="success" animation="pop">animation="pop"</Badge>
      <Badge variant="warning" animation="shake">animation="shake"</Badge>
      <Badge variant="info" animation="wobble">animation="wobble"</Badge>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'icons-addons',
                        'titleKey' => 'components.badge.sections.affixes.title',
                        'descKey' => 'components.badge.sections.affixes.desc',
                        'demo' => 'badge-affixes',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgeIconsAddons() {
  return (
    <div className="flex flex-wrap items-center gap-2.5">
      <Badge variant="primary" className="rounded-full" prefix="v">2.4.0</Badge>
      <Badge variant="secondary" suffix="ms">14.2</Badge>
      <Badge variant="success">Verified Publisher</Badge>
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
import { Badge } from '@teknovate/vibeui';

export function DismissibleBadges() {
  const [tags, setTags] = useState(['React 19', 'TypeScript', 'Tailwind v4']);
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
                    [
                        'id' => 'as-link',
                        'titleKey' => 'components.badge.sections.as_link.title',
                        'descKey' => 'components.badge.sections.as_link.desc',
                        'demo' => 'badge-links',
                        'code' => <<<'TSX'
import { Badge } from '@teknovate/vibeui';

export function BadgeLinks() {
  return (
    <div className="flex flex-wrap gap-2.5">
      <Badge variant="primary" href="#api-reference">API Reference</Badge>
      <Badge variant="info" href="/docs/react/button">Explore Buttons</Badge>
      <Badge variant="outline" href="#installation" className="rounded-full">Installation</Badge>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info'", "'default'", 'components.badge.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.badge.props.size'],
                    ['dot', 'boolean', 'false', 'components.badge.props.dot'],
                    ['dotPulse', 'boolean', 'false', 'components.badge.props.dotPulse'],
                    ['pulse', 'boolean', 'false', 'components.badge.props.pulse'],
                    ['animation', "false | 'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble'", 'false', 'components.badge.props.animation'],
                    ['icon', 'ReactNode', '—', 'components.badge.props.icon'],
                    ['trailingIcon', 'ReactNode', '—', 'components.badge.props.trailingIcon'],
                    ['prefix', 'ReactNode', '—', 'components.badge.props.prefix'],
                    ['suffix', 'ReactNode', '—', 'components.badge.props.suffix'],
                    ['onDismiss', '() => void', '—', 'components.badge.props.onDismiss'],
                    ['dismissLabel', 'string', "'Remove'", 'components.badge.props.dismissLabel'],
                    ['href', 'string', '—', 'components.badge.props.href'],
                    ['className', 'string', '—', 'components.badge.props.className'],
                    ['children', 'ReactNode', '—', 'components.badge.props.children'],
                ],
            ],

            'avatar' => [
                'route' => 'docs.react.avatar.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Avatar>',
                'heroPreview' => [
                    'demo' => 'avatar-overview',
                    'code' => <<<'TSX'
import { Avatar, AvatarGroup } from '@teknovate/vibeui';

export function AvatarHeroPreview() {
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
                'installSlug' => 'avatar',
                'usage' => [
                    'descKey' => 'components.avatar.usage.desc',
                    'code' => <<<'TSX'
import { Avatar } from '@teknovate/vibeui';

export function BasicAvatar() {
  return <Avatar name="Fahril Pratama" indicator="online" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'fallbacks',
                        'titleKey' => 'components.avatar.sections.fallbacks.title',
                        'descKey' => 'components.avatar.sections.fallbacks.desc',
                        'demo' => 'avatar-fallbacks',
                        'code' => <<<'TSX'
import { Avatar } from '@teknovate/vibeui';

export function AvatarFallbacks() {
  return (
    <div className="flex flex-wrap items-center gap-4">
      <Avatar name="Fahril Pratama" />
      <Avatar initials="VT" color="info" />
      <Avatar src="/invalid.jpg" name="Broken Fallback" color="warning" />
      <Avatar />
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
import { Avatar } from '@teknovate/vibeui';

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
import { Avatar } from '@teknovate/vibeui';

export function AvatarShapes() {
  return (
    <div className="flex flex-wrap items-center gap-4">
      <Avatar name="Circle User" shape="circle" color="primary" />
      <Avatar name="Square Workspace" shape="square" color="info" />
      <Avatar initials="VX" shape="square" color="warning" />
      <Avatar name="Engineering" shape="circle" color="success" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'indicators',
                        'titleKey' => 'components.avatar.sections.indicators.title',
                        'descKey' => 'components.avatar.sections.indicators.desc',
                        'demo' => 'avatar-indicators',
                        'code' => <<<'TSX'
import { Avatar } from '@teknovate/vibeui';

export function AvatarIndicators() {
  return (
    <div className="flex flex-wrap items-center gap-5">
      <Avatar name="Online User" color="primary" indicator="online" />
      <Avatar name="Away User" color="warning" indicator="away" />
      <Avatar name="Busy User" color="danger" indicator="busy" />
      <Avatar name="Offline User" color="zinc" indicator="offline" />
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
import { Avatar } from '@teknovate/vibeui';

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
                        'id' => 'group',
                        'titleKey' => 'components.avatar.sections.group.title',
                        'descKey' => 'components.avatar.sections.group.desc',
                        'demo' => 'avatar-group',
                        'code' => <<<'TSX'
import { Avatar, AvatarGroup } from '@teknovate/vibeui';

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
                    ['src', 'string | null', 'null', 'components.avatar.props.src'],
                    ['alt', 'string', '—', 'components.avatar.props.alt'],
                    ['name', 'string', '—', 'components.avatar.props.name'],
                    ['initials', 'string', '—', 'components.avatar.props.initials'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'components.avatar.props.size'],
                    ['shape', "'circle' | 'square'", "'circle'", 'components.avatar.props.shape'],
                    ['color', "'auto' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info' | 'zinc'", "'auto'", 'components.avatar.props.color'],
                    ['indicator', "boolean | 'online' | 'offline' | 'busy' | 'away'", 'false', 'components.avatar.props.indicator'],
                    ['className', 'string', '—', 'components.avatar.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'avatar-group-props',
                        'titleKey' => 'components.avatar.propGroups.group.title',
                        'descKey' => 'components.avatar.propGroups.group.desc',
                        'items' => [
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'", "'md'", 'components.avatar.propGroups.group.props.size'],
                            ['max', 'number', '—', 'components.avatar.propGroups.group.props.max'],
                            ['className', 'string', '—', 'components.avatar.propGroups.group.props.className'],
                        ],
                    ],
                ],
            ],

            'swipe' => [
                'route' => 'docs.react.swipe.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Swipe>',
                'heroPreview' => [
                    'demo' => 'swipe-overview',
                    'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

export function SwipeHeroPreview() {
  return <Swipe label="Slide to authorize deploy" confirmedLabel="Deployed" onConfirm={() => console.log('Confirmed')} />;
}
TSX,
                ],
                'installSlug' => 'swipe',
                'usage' => [
                    'descKey' => 'components.swipe.usage.desc',
                    'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

export function BasicSwipe() {
  return <Swipe label="Slide to confirm" onConfirm={() => console.log('Done')} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.swipe.sections.basic_usage.title',
                        'descKey' => 'components.swipe.sections.basic_usage.desc',
                        'demo' => 'swipe-basic',
                        'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

export function SwipeBasicUsage() {
  return <Swipe label="Slide to confirm action" confirmedLabel="Confirmed" onConfirm={() => console.log('Confirmed')} />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.swipe.sections.variants.title',
                        'descKey' => 'components.swipe.sections.variants.desc',
                        'demo' => 'swipe-variants',
                        'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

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
import { Swipe } from '@teknovate/vibeui';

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
                        'id' => 'corner-shape',
                        'titleKey' => 'components.swipe.sections.corner_shape.title',
                        'descKey' => 'components.swipe.sections.corner_shape.desc',
                        'demo' => 'swipe-corner-shape',
                        'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

export function SwipePillCorner() {
  return (
    <div className="space-y-3 max-w-md">
      <Swipe label="Standard Rounded Track" />
      <Swipe label="Full Pill Shape (rounded-full)" className="rounded-full" variant="success" />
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
import { Swipe } from '@teknovate/vibeui';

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
                    [
                        'id' => 'form-reset',
                        'titleKey' => 'components.swipe.sections.form_reset.title',
                        'descKey' => 'components.swipe.sections.form_reset.desc',
                        'demo' => 'swipe-form-reset',
                        'code' => <<<'TSX'
import { Swipe } from '@teknovate/vibeui';

export function FormSubmitAndResetSwipe() {
  return (
    <form method="POST" action="/transfers/authorize">
      <Swipe
        name="authorize_transfer"
        value="approved"
        type="submit"
        variant="success"
        className="rounded-full"
        label="Slide to submit form"
        autoReset={2200}
        onReset={() => console.log('Reset back to idle')}
      />
    </form>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', '—', 'components.swipe.props.id'],
                    ['name', 'string', '—', 'components.swipe.props.name'],
                    ['value', 'string', "'1'", 'components.swipe.props.value'],
                    ['type', "'button' | 'submit'", "'button'", 'components.swipe.props.type'],
                    ['label', 'string', "'Slide to confirm'", 'components.swipe.props.label'],
                    ['confirmedLabel', 'string', "'Confirmed'", 'components.swipe.props.confirmedLabel'],
                    ['loadingLabel', 'string', "'Processing...'", 'components.swipe.props.loadingLabel'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.swipe.props.size'],
                    ['variant', "'primary' | 'success' | 'destructive' | 'danger' | 'warning' | 'info' | 'secondary'", "'primary'", 'components.swipe.props.variant'],
                    ['threshold', 'number', '0.85', 'components.swipe.props.threshold'],
                    ['autoReset', 'boolean | number', 'false', 'components.swipe.props.autoReset'],
                    ['loading', 'boolean', 'false', 'components.swipe.props.loading'],
                    ['disabled', 'boolean', 'false', 'components.swipe.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.swipe.props.readOnly'],
                    ['haptic', 'boolean', 'true', 'components.swipe.props.haptic'],
                    ['icon', 'ReactNode', 'Arrow SVG', 'components.swipe.props.icon'],
                    ['confirmedIcon', 'ReactNode', 'Check SVG', 'components.swipe.props.confirmedIcon'],
                    ['loadingIcon', 'ReactNode', 'Spinner SVG', 'components.swipe.props.loadingIcon'],
                    ['wrapperClassName', 'string', '—', 'components.swipe.props.wrapperClassName'],
                    ['onConfirm', '() => void | Promise<void>', '—', 'components.swipe.props.onConfirm'],
                    ['onReset', '() => void', '—', 'components.swipe.props.onReset'],
                    ['className', 'string', '—', 'components.swipe.props.className'],
                ],
            ],

            'clipboard' => [
                'route' => 'docs.react.clipboard.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Clipboard>',
                'heroPreview' => [
                    'demo' => 'clipboard-overview',
                    'code' => <<<'TSX'
import { Clipboard } from '@teknovate/vibeui';

export function ClipboardHeroPreview() {
  return <Clipboard mode="box" variant="code" prefix="$" label="Install CLI Component" value="npx vibeui add clipboard" />;
}
TSX,
                ],
                'installSlug' => 'clipboard',
                'usage' => [
                    'descKey' => 'components.clipboard.usage.desc',
                    'code' => <<<'TSX'
import { Clipboard } from '@teknovate/vibeui';

export function BasicClipboard() {
  return <Clipboard mode="inline" variant="secondary" buttonText="Copy Command" value="npx vibeui add button" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.clipboard.sections.basic_usage.title',
                        'descKey' => 'components.clipboard.sections.basic_usage.desc',
                        'demo' => 'clipboard-basic',
                        'code' => <<<'TSX'
import { Clipboard } from '@teknovate/vibeui';

export function ClipboardBasicUsage() {
  return <Clipboard mode="inline" variant="secondary" value="npx vibeui init" buttonText="Copy CLI Command" />;
}
TSX,
                    ],
                    [
                        'id' => 'target-element',
                        'titleKey' => 'components.clipboard.sections.target_element.title',
                        'descKey' => 'components.clipboard.sections.target_element.desc',
                        'demo' => 'clipboard-target',
                        'code' => <<<'TSX'
import { Clipboard } from '@teknovate/vibeui';

export function ClipboardDomTarget() {
  return (
    <div className="flex items-center gap-3">
      <code id="api-token">vibe_dom_token_88a2_live</code>
      <Clipboard mode="inline" variant="secondary" target="#api-token" copyLabel="Copy Target Text" />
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
import { Clipboard } from '@teknovate/vibeui';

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
import { Clipboard } from '@teknovate/vibeui';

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
import { Clipboard } from '@teknovate/vibeui';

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
import { Clipboard } from '@teknovate/vibeui';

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
                    [
                        'id' => 'bank-account',
                        'titleKey' => 'components.clipboard.sections.bank_account.title',
                        'descKey' => 'components.clipboard.sections.bank_account.desc',
                        'demo' => 'clipboard-bank-account',
                        'code' => <<<'TSX'
import { Badge, Card, Clipboard, useVibeToast } from '@teknovate/vibeui';

export function ClipboardBankAccount() {
  const toast = useVibeToast();

  return (
    <Card className="w-full max-w-xl p-5 sm:p-6">
      <div className="flex items-start justify-between gap-3">
        <div>
          <p className="text-xs font-medium uppercase tracking-wider text-muted-foreground">Bank Mandiri · Virtual Account</p>
          <p className="mt-0.5 text-sm font-medium text-foreground">PT Teknovate Digital Indonesia</p>
        </div>
        <Badge variant="info">Instant Verification</Badge>
      </div>

      <div className="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-border/80 bg-muted/40 px-4 py-3.5">
        <span className="font-mono text-xl sm:text-3xl font-bold tracking-wide tabular-nums text-foreground select-all">
          8801 2345 6789 0120
        </span>
        <Clipboard
          mode="inline"
          variant="secondary"
          bubble="top"
          buttonText="Copy"
          copiedText="Copied"
          value="8801234567890120"
          className="shrink-0 self-start sm:self-auto"
          onCopy={() => toast.success('Account number copied to clipboard.')}
        />
      </div>
    </Card>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value', 'string', 'required', 'components.clipboard.props.value'],
                    ['target', 'string', '—', 'components.clipboard.props.target'],
                    ['mode', "'inline' | 'box'", "'inline'", 'components.clipboard.props.mode'],
                    ['variant', "'outline' | 'ghost' | 'primary' | 'secondary' | 'surface' | 'default' | 'field' | 'input' | 'code' | 'box'", "'outline'", 'components.clipboard.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl'", "'md'", 'components.clipboard.props.size'],
                    ['masked', 'boolean', 'false', 'components.clipboard.props.masked'],
                    ['bubble', "'top' | 'bottom' | 'left' | 'right' | false", "'top'", 'components.clipboard.props.bubble'],
                    ['duration', 'number', '2000', 'components.clipboard.props.duration'],
                    ['prefix', 'ReactNode', '—', 'components.clipboard.props.prefix'],
                    ['icon', 'ReactNode', '—', 'components.clipboard.props.icon'],
                    ['label', 'ReactNode', '—', 'components.clipboard.props.label'],
                    ['description', 'ReactNode', '—', 'components.clipboard.props.description'],
                    ['buttonText', 'string', '—', 'components.clipboard.props.buttonText'],
                    ['copyLabel', 'string', '—', 'components.clipboard.props.copyLabel'],
                    ['copiedText', 'string', "'Copied!'", 'components.clipboard.props.copiedText'],
                    ['copiedLabel', 'string', '—', 'components.clipboard.props.copiedLabel'],
                    ['failedText', 'string', "'Failed'", 'components.clipboard.props.failedText'],
                    ['failedLabel', 'string', '—', 'components.clipboard.props.failedLabel'],
                    ['onCopy', '(value: string) => void', '—', 'components.clipboard.props.onCopy'],
                    ['toast', 'boolean | string', 'false', 'components.clipboard.props.toast'],
                    ['disabled', 'boolean', 'false', 'components.clipboard.props.disabled'],
                    ['className', 'string', '—', 'components.clipboard.props.className'],
                    ['wrapperClassName', 'string', '—', 'components.clipboard.props.wrapperClassName'],
                ],
            ],

            'card' => [
                'route' => 'docs.react.card.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Card>',
                'heroPreview' => [
                    'demo' => 'card-overview',
                    'code' => <<<'TSX'
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter, Button } from '@teknovate/vibeui';

export function CardHeroPreview() {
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
                'installSlug' => 'card',
                'usage' => [
                    'descKey' => 'components.card.usage.desc',
                    'code' => <<<'TSX'
import { Card, CardContent, CardHeader, CardTitle } from '@teknovate/vibeui';

export function BasicCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Summary</CardTitle>
      </CardHeader>
      <CardContent>Monthly active workspaces rose 18%.</CardContent>
    </Card>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.card.sections.variants.title',
                        'descKey' => 'components.card.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="default"', 'demo' => 'card-variant-default', 'code' => '<Card variant="default"><CardHeader><CardTitle>Default Card</CardTitle></CardHeader><CardContent>Standard border and background.</CardContent></Card>'],
                            ['title' => 'variant="outline"', 'demo' => 'card-variant-outline', 'code' => '<Card variant="outline"><CardHeader><CardTitle>Outline Card</CardTitle></CardHeader><CardContent>Transparent fill with crisp border.</CardContent></Card>'],
                            ['title' => 'variant="muted"', 'demo' => 'card-variant-muted', 'code' => '<Card variant="muted"><CardHeader><CardTitle>Muted Card</CardTitle></CardHeader><CardContent>Subtle neutral background fill.</CardContent></Card>'],
                            ['title' => 'variant="flat"', 'demo' => 'card-variant-flat', 'code' => '<Card variant="flat"><CardHeader><CardTitle>Flat Card</CardTitle></CardHeader><CardContent>Flat surface without shadow elevation.</CardContent></Card>'],
                            ['title' => 'variant="elevated"', 'demo' => 'card-variant-elevated', 'code' => '<Card variant="elevated"><CardHeader><CardTitle>Elevated Card</CardTitle></CardHeader><CardContent>Shadowed surface card.</CardContent></Card>'],
                            ['title' => 'variant="ghost"', 'demo' => 'card-variant-ghost', 'code' => '<Card variant="ghost"><CardHeader><CardTitle>Ghost Card</CardTitle></CardHeader><CardContent>Borderless container card.</CardContent></Card>'],
                            ['title' => 'variant="container"', 'demo' => 'card-variant-container', 'code' => '<Card variant="container"><CardHeader><CardTitle>Container Card</CardTitle></CardHeader><CardContent>Dedicated container surface token.</CardContent></Card>'],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.card.sections.sizes.title',
                        'descKey' => 'components.card.sections.sizes.desc',
                        'demo' => 'card-sizes',
                        'code' => <<<'TSX'
import { Card } from '@teknovate/vibeui';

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
import { CardAlert } from '@teknovate/vibeui';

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
import { Badge, Button, Card, CardAlert, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@teknovate/vibeui';

export function ClusterStatusCard() {
  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle>Edge Cluster Node</CardTitle>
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
                    [
                        'id' => 'empty-state',
                        'titleKey' => 'components.card.sections.empty.title',
                        'descKey' => 'components.card.sections.empty.desc',
                        'demo' => 'card-empty',
                        'code' => <<<'TSX'
import { Button, Card, CardContent, CardDescription, CardEmpty, CardHeader, CardTitle } from '@teknovate/vibeui';

export function EmptyCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle>Recent Sync Jobs</CardTitle>
        <CardDescription>Automated webhook sync activity for this workspace.</CardDescription>
      </CardHeader>
      <CardContent>
        <CardEmpty
          icon="database"
          title="No Sync Jobs Recorded"
          description="Trigger an import or connect an integration to see sync runs here."
          actions={<Button variant="secondary">Run Sync</Button>}
        />
      </CardContent>
    </Card>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'outline' | 'muted' | 'flat' | 'elevated' | 'ghost' | 'container'", "'default'", 'components.card.props.variant'],
                    ['padding', "'none' | 'sm' | 'md' | 'lg'", "'md'", 'components.card.props.padding'],
                    ['className', 'string', '—', 'components.card.props.className'],
                    ['children', 'ReactNode', '—', 'components.card.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'card-subcomponents',
                        'titleKey' => 'components.card.propGroups.subcomponents.title',
                        'descKey' => 'components.card.propGroups.subcomponents.desc',
                        'headersKey' => 'components.card.propGroups.subcomponents.headers',
                        'items' => [
                            ['CardHeader', 'Flex header block', 'components.card.propGroups.subcomponents.rows.0.2'],
                            ['CardTitle', '<h3> headline', 'components.card.propGroups.subcomponents.rows.1.2'],
                            ['CardDescription', '<p> muted subtitle', 'components.card.propGroups.subcomponents.rows.2.2'],
                            ['CardContent', 'Body container', 'components.card.propGroups.subcomponents.rows.3.2'],
                            ['CardFooter', 'Flex action bar', 'components.card.propGroups.subcomponents.rows.4.2'],
                            ['CardEmpty', 'Empty fallback', 'components.card.propGroups.subcomponents.rows.5.2'],
                        ],
                    ],
                    [
                        'id' => 'card-empty-props',
                        'titleKey' => 'components.card.propGroups.empty.title',
                        'descKey' => 'components.card.propGroups.empty.desc',
                        'items' => [
                            ['variant', "'compact' | 'default' | 'card' | 'dashed'", "'compact'", 'components.card.propGroups.empty.props.variant'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.card.propGroups.empty.props.size'],
                            ['icon', "EmptyIconPreset | ReactNode", "'inbox'", 'components.card.propGroups.empty.props.icon'],
                            ['title', 'ReactNode', "'No items in this card' (bare)", 'components.card.propGroups.empty.props.title'],
                            ['description', 'ReactNode', '—', 'components.card.propGroups.empty.props.description'],
                            ['actions', 'ReactNode', '—', 'components.card.propGroups.empty.props.actions'],
                        ],
                    ],
                    [
                        'id' => 'card-alert-props',
                        'titleKey' => 'components.card.propGroups.alert.title',
                        'descKey' => 'components.card.propGroups.alert.desc',
                        'items' => [
                            ['variant', "'default' | 'neutral' | 'info' | 'success' | 'warning' | 'destructive' | 'danger' | 'error' | 'primary'", "'default'", 'components.card.propGroups.alert.props.variant'],
                            ['appearance', "'subtle' | 'soft' | 'outline' | 'solid' | 'filled' | 'accent-left' | 'border-left'", "'subtle'", 'components.card.propGroups.alert.props.appearance'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.card.propGroups.alert.props.size'],
                            ['title', 'string', '—', 'components.card.propGroups.alert.props.title'],
                            ['description', 'string', '—', 'components.card.propGroups.alert.props.description'],
                            ['icon', 'ReactNode | boolean', 'true', 'components.card.propGroups.alert.props.icon'],
                            ['sparkles', 'boolean', 'false', 'components.card.propGroups.alert.props.sparkles'],
                            ['dismissible', 'boolean', 'false', 'components.card.propGroups.alert.props.dismissible'],
                            ['children', 'ReactNode', '—', 'components.card.propGroups.alert.props.children'],
                            ['className', 'string', '—', 'components.card.propGroups.alert.props.className'],
                        ],
                    ],
                ],
            ],

            'separator' => [
                'route' => 'docs.react.separator.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Separator>',
                'heroPreview' => [
                    'demo' => 'separator-overview',
                    'code' => <<<'TSX'
import { Separator } from '@teknovate/vibeui';

export function SeparatorHeroPreview() {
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
                'installSlug' => 'separator',
                'usage' => [
                    'descKey' => 'components.separator.usage.desc',
                    'code' => <<<'TSX'
import { Separator } from '@teknovate/vibeui';

export function BasicSeparator() {
  return <Separator />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'orientations',
                        'titleKey' => 'components.separator.sections.orientations.title',
                        'descKey' => 'components.separator.sections.orientations.desc',
                        'demo' => 'separator-orientations',
                        'code' => <<<'TSX'
import { Separator } from '@teknovate/vibeui';

export function SeparatorOrientations() {
  return (
    <div className="space-y-4">
      <Separator />
      <div className="flex h-6 items-center gap-3">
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
                    [
                        'id' => 'labeled',
                        'titleKey' => 'components.separator.sections.context.title',
                        'descKey' => 'components.separator.sections.context.desc',
                        'demo' => 'separator-context',
                        'code' => <<<'TSX'
import { Button, Separator } from '@teknovate/vibeui';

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
                    ['orientation', "'horizontal' | 'vertical'", "'horizontal'", 'components.separator.props.orientation'],
                    ['text', 'ReactNode', '—', 'components.separator.props.text'],
                    ['className', 'string', '—', 'components.separator.props.className'],
                ],
            ],

            'header' => [
                'route' => 'docs.react.header.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Header>',
                'heroPreview' => [
                    'titleKey' => 'components.header.hero_preview_title',
                    'center' => false,
                    'demo' => 'header-overview',
                    'code' => <<<'TSX'
import { Button, Header, HeaderActions, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function HeaderHeroPreview() {
  return (
    <Header className="rounded-xl border">
      <div>
        <HeaderHeading>Deployments Overview</HeaderHeading>
        <HeaderSubheading>Monitor regional edge rollout pipelines, audit logs, and environment secrets.</HeaderSubheading>
      </div>
      <HeaderActions>
        <Button variant="secondary">View Logs</Button>
        <Button variant="primary">New Release</Button>
      </HeaderActions>
    </Header>
  );
}
TSX,
                ],
                'installSlug' => 'header',
                'usage' => [
                    'descKey' => 'components.header.usage.desc',
                    'code' => <<<'TSX'
import { Button, Header, HeaderActions, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function BasicHeader() {
  return (
    <Header>
      <div>
        <HeaderHeading>User Management</HeaderHeading>
        <HeaderSubheading>Manage member access and security permissions.</HeaderSubheading>
      </div>
      <HeaderActions>
        <Button variant="primary">Invite Member</Button>
      </HeaderActions>
    </Header>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.header.sections.basic_usage.title',
                        'descKey' => 'components.header.sections.basic_usage.desc',
                        'previewTitleKey' => 'components.header.sections.basic_usage.preview_title',
                        'center' => false,
                        'demo' => 'header-basic',
                        'code' => <<<'TSX'
import { Button, Header, HeaderActions, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function StandardHeader() {
  return (
    <Header className="rounded-xl border">
      <div>
        <HeaderHeading>Team Directory</HeaderHeading>
        <HeaderSubheading>Configure role permissions and multi-factor requirements.</HeaderSubheading>
      </div>
      <HeaderActions>
        <Button variant="secondary">Export CSV</Button>
        <Button variant="primary">Add Member</Button>
      </HeaderActions>
    </Header>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.header.sections.sizes.title',
                        'descKey' => 'components.header.sections.sizes.desc',
                        'previewTitleKey' => 'components.header.sections.sizes.preview_title',
                        'center' => false,
                        'demo' => 'header-sizes',
                        'code' => <<<'TSX'
import { Header, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function HeaderSizes() {
  return (
    <div className="space-y-4">
      <Header size="sm" className="rounded-xl border">
        <div>
          <HeaderHeading>Small Header (sm)</HeaderHeading>
          <HeaderSubheading>Compact padding for drawer or dialog containers.</HeaderSubheading>
        </div>
      </Header>
      <Header size="default" className="rounded-xl border">
        <div>
          <HeaderHeading>Default Header (default)</HeaderHeading>
          <HeaderSubheading>Standard responsive page header spacing.</HeaderSubheading>
        </div>
      </Header>
      <Header size="lg" className="rounded-xl border">
        <div>
          <HeaderHeading>Large Header (lg)</HeaderHeading>
          <HeaderSubheading>Spacious overview spacing for top-level hubs.</HeaderSubheading>
        </div>
      </Header>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.header.sections.variants.title',
                        'descKey' => 'components.header.sections.variants.desc',
                        'previewTitleKey' => 'components.header.sections.variants.preview_title',
                        'center' => false,
                        'demo' => 'header-variants',
                        'code' => <<<'TSX'
<Header variant="default" className="rounded-xl border">...</Header>
<Header variant="header" className="rounded-xl border">...</Header>
<Header variant="muted" className="rounded-xl border">...</Header>
<Header variant="glass" className="rounded-xl border">...</Header>
<Header variant="primary" className="rounded-xl border">...</Header>
TSX,
                    ],
                    [
                        'id' => 'sticky',
                        'titleKey' => 'components.header.sections.sticky.title',
                        'descKey' => 'components.header.sections.sticky.desc',
                        'previewTitleKey' => 'components.header.sections.sticky.preview_title',
                        'center' => false,
                        'demo' => 'header-sticky',
                        'code' => <<<'TSX'
import { Button, Header, HeaderActions, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function StickyGlassHeader() {
  return (
    <Header variant="sticky" threshold={10}>
      <div>
        <HeaderHeading>Payment Transaction Details</HeaderHeading>
        <HeaderSubheading>Reference ID: TRX-2026-981023</HeaderSubheading>
      </div>
      <HeaderActions>
        <Button size="sm" variant="primary">Save Changes</Button>
      </HeaderActions>
    </Header>
  );
}
TSX,
                    ],
                    [
                        'id' => 'rich-composition',
                        'titleKey' => 'components.header.sections.composition.title',
                        'descKey' => 'components.header.sections.composition.desc',
                        'previewTitleKey' => 'components.header.sections.composition.preview_title',
                        'center' => false,
                        'demo' => 'header-composition',
                        'code' => <<<'TSX'
import { Avatar, Badge, Button, Header, HeaderActions, HeaderHeading, HeaderSubheading } from '@teknovate/vibeui';

export function RichPageHeader() {
  return (
    <Header className="rounded-xl border">
      <div className="flex items-center gap-3.5">
        <Avatar name="Sarah Jenkins" size="md" />
        <div>
          <div className="flex items-center gap-2">
            <HeaderHeading>Sarah Jenkins</HeaderHeading>
            <Badge variant="success">Active</Badge>
          </div>
          <HeaderSubheading>Lead Product Designer • Design Systems</HeaderSubheading>
        </div>
      </div>
      <HeaderActions>
        <Button variant="secondary">Settings</Button>
        <Button variant="primary">Edit Profile</Button>
      </HeaderActions>
    </Header>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'header' | 'muted' | 'card' | 'glass' | 'bordered' | 'transparent' | 'primary' | 'sticky'", "'default'", 'components.header.props.variant'],
                    ['size', "'sm' | 'default' | 'md' | 'lg'", "'default'", 'components.header.props.size'],
                    ['sticky', 'boolean', 'false', 'components.header.props.sticky'],
                    ['threshold', 'number', '10', 'components.header.props.threshold'],
                    ['scrolledClassName', 'string', '—', 'components.header.props.scrolledClassName'],
                    ['unscrolledClassName', 'string', '—', 'components.header.props.unscrolledClassName'],
                    ['brand', 'ReactNode', '—', 'components.header.props.brand'],
                    ['actions', 'ReactNode', '—', 'components.header.props.actions'],
                    ['className', 'string', '—', 'components.header.props.className'],
                    ['children', 'ReactNode', '—', 'components.header.props.children'],
                ],
                'propGroups' => [
                    [
                        'id' => 'header-subcomponents',
                        'titleKey' => 'components.header.propGroups.subcomponents.title',
                        'descKey' => 'components.header.propGroups.subcomponents.desc',
                        'headersKey' => 'components.header.propGroups.subcomponents.headers',
                        'items' => [
                            ['HeaderHeading', '<h2> · font-semibold', 'components.header.propGroups.subcomponents.items.HeaderHeading'],
                            ['HeaderSubheading', '<p> · text-muted-foreground', 'components.header.propGroups.subcomponents.items.HeaderSubheading'],
                            ['HeaderActions', '<div> · right toolbar row', 'components.header.propGroups.subcomponents.items.HeaderActions'],
                        ],
                    ],
                ],
            ],

            'nav' => [
                'route' => 'docs.react.nav.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Nav>',
                'heroPreview' => [
                    'titleKey' => 'components.nav.hero_preview_title',
                    'demo' => 'nav-overview',
                    'code' => <<<'TSX'
import { Nav, NavGroup, NavItem } from '@teknovate/vibeui';

export function NavHeroPreview() {
  return (
    <Nav variant="sidebar">
      <NavItem href="/dashboard" active>Dashboard</NavItem>
      <NavItem href="/analytics" badge="12" badgeColor="primary">Analytics</NavItem>
      <NavGroup title="Settings" defaultOpen>
        <NavItem href="/settings/general">General</NavItem>
        <NavItem href="/settings/security">Security</NavItem>
      </NavGroup>
    </Nav>
  );
}
TSX,
                ],
                'installSlug' => 'nav',
                'usage' => [
                    'descKey' => 'components.nav.usage.desc',
                    'code' => <<<'TSX'
import { Nav, NavItem } from '@teknovate/vibeui';

export function BasicNav() {
  return (
    <Nav>
      <NavItem href="/dashboard" active>Dashboard</NavItem>
      <NavItem href="/projects">Projects</NavItem>
    </Nav>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.nav.sections.basic_usage.title',
                        'descKey' => 'components.nav.sections.basic_usage.desc',
                        'previewTitleKey' => 'components.nav.sections.basic_usage.preview_title',
                        'demo' => 'nav-basic',
                        'code' => <<<'TSX'
import { Nav, NavItem } from '@teknovate/vibeui';

export function BasicMenu() {
  return (
    <Nav>
      <NavItem href="#dashboard" active>Dashboard</NavItem>
      <NavItem href="#analytics">Analytics</NavItem>
      <NavItem href="#inbox" badge="4" badgeColor="info">Inbox</NavItem>
      <NavItem href="#notifications" badge="New" badgeColor="success">Notifications</NavItem>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'groups',
                        'titleKey' => 'components.nav.sections.groups.title',
                        'descKey' => 'components.nav.sections.groups.desc',
                        'previewTitleKey' => 'components.nav.sections.groups.preview_title',
                        'demo' => 'nav-groups',
                        'code' => <<<'TSX'
import { Link } from '@inertiajs/react';
import { Nav, NavGroup, NavItem } from '@teknovate/vibeui';

export function NavGroups() {
  return (
    <Nav>
      <NavGroup title="E-Commerce" active defaultOpen>
        <NavItem href="/products" active renderLink={(p) => <Link href={p.href!} className={p.className}>{p.children}</Link>}>Products</NavItem>
        <NavItem href="/orders">Orders</NavItem>
        <NavItem href="/customers">Customers</NavItem>
      </NavGroup>
      <NavGroup title="Content">
        <NavItem href="/articles">Articles</NavItem>
        <NavItem href="/categories">Categories</NavItem>
      </NavGroup>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'labels',
                        'titleKey' => 'components.nav.sections.labels.title',
                        'descKey' => 'components.nav.sections.labels.desc',
                        'previewTitleKey' => 'components.nav.sections.labels.preview_title',
                        'demo' => 'nav-labels',
                        'code' => <<<'TSX'
import { Nav, NavItem, NavLabel } from '@teknovate/vibeui';

export function TieredNavLabels() {
  return (
    <Nav>
      <NavLabel title="WORKSPACE" collapsible defaultOpen>
        <NavItem href="#dashboard">Dashboard</NavItem>
      </NavLabel>
      <NavLabel title="ADMINISTRATION" collapsible defaultOpen>
        <NavItem href="#users">Users &amp; Roles</NavItem>
        <NavItem href="#security">Security</NavItem>
        <NavItem href="#audit">Audit Logs</NavItem>
      </NavLabel>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.nav.sections.variants.title',
                        'descKey' => 'components.nav.sections.variants.desc',
                        'previewTitleKey' => 'components.nav.sections.variants.preview_title',
                        'demo' => 'nav-density',
                        'code' => <<<'TSX'
<Nav variant="line" indicator>
  <NavItem href="#dashboard" active>Dashboard</NavItem>
  <NavItem href="#orders">Orders</NavItem>
</Nav>

<Nav variant="subtle" density="compact">
  <NavItem href="#dashboard" active>Dashboard</NavItem>
  <NavItem href="#orders">Orders</NavItem>
</Nav>
TSX,
                    ],
                    [
                        'id' => 'pinning',
                        'titleKey' => 'components.nav.sections.pinning_history.title',
                        'descKey' => 'components.nav.sections.pinning_history.desc',
                        'previewTitleKey' => 'components.nav.sections.pinning_history.preview_title',
                        'demo' => 'nav-pinned-history',
                        'code' => <<<'TSX'
import { Nav, NavHistory, NavItem, NavLabel, NavPinned } from '@teknovate/vibeui';

export function PinnableSidebar() {
  return (
    <Nav variant="sidebar" pinnable maxPin={3} storageKey="app-pinned-nav">
      <NavPinned title="Pinned Shortcuts" />
      <NavHistory title="Recently Visited" limit={5} />
      <NavLabel title="WORKSPACE FEATURES" collapsible defaultOpen>
        <NavItem pinId="pin-perf" href="/analytics">Performance</NavItem>
        <NavItem pinId="pin-orders" href="/orders" badge={4} badgeColor="info">Incoming Orders</NavItem>
      </NavLabel>
    </Nav>
  );
}
TSX,
                    ],
                    [
                        'id' => 'minified-sheet',
                        'titleKey' => 'components.nav.sections.minified_sheet.title',
                        'descKey' => 'components.nav.sections.minified_sheet.desc',
                        'demo' => 'nav-minified-sheet',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Nav, NavItem, Sheet } from '@teknovate/vibeui';

export function MinifiedSidebarNav() {
  const [minified, setMinified] = useState(false);
  return (
    <Sheet layout="relative" position="left" variant="sidebar" behavior="minify" minified={minified} onMinifiedChange={setMinified} showToggle>
      <Nav variant="sidebar" density="compact">
        <NavItem active href="/overview">{minified ? '' : 'Overview'}</NavItem>
        <NavItem href="/analytics" badge={minified ? undefined : 3}>{minified ? '' : 'Analytics'}</NavItem>
      </Nav>
    </Sheet>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'sidebar' | 'primary' | 'subtle' | 'line'", "'sidebar'", 'components.nav.props.variant'],
                    ['density', "'compact' | 'default' | 'relaxed'", "'default'", 'components.nav.props.density'],
                    ['indicator', 'boolean', 'false', 'components.nav.props.indicator'],
                    ['pinnable', 'boolean', 'false', 'components.nav.props.pinnable'],
                    ['maxPin', 'number', '—', 'components.nav.props.maxPin'],
                    ['storageKey', 'string', "'vibe-nav-pinned'", 'components.nav.props.storageKey'],
                    ['pinLabel', 'string', "'Pin'", 'components.nav.props.pinLabel'],
                    ['unpinLabel', 'string', "'Unpin'", 'components.nav.props.unpinLabel'],
                    ['className', 'string', '—', 'components.nav.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'nav-item-props',
                        'titleKey' => 'components.nav.propGroups.item.title',
                        'descKey' => 'components.nav.propGroups.item.desc',
                        'items' => [
                            ['href', 'string', "'#'", 'components.nav.propGroups.subcomponents.props.nav_item_href'],
                            ['active', 'boolean', 'false', 'components.nav.propGroups.subcomponents.props.nav_item_active'],
                            ['icon', 'ReactNode', '—', 'components.nav.propGroups.subcomponents.props.nav_item_icon'],
                            ['badge', 'ReactNode', '—', 'components.nav.propGroups.subcomponents.props.nav_item_badge'],
                            ['badgeColor', "'vibe' | 'secondary' | 'primary' | 'success' | 'info' | 'warning' | 'destructive'", "'vibe'", 'components.nav.propGroups.subcomponents.props.nav_item_badge_color'],
                            ['variant', "'sidebar' | 'primary' | 'subtle' | 'line'", 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_item_variant'],
                            ['density', "'compact' | 'default' | 'relaxed'", 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_item_density'],
                            ['indicator', 'boolean', 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_item_indicator'],
                            ['pinnable', 'boolean', 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_item_pinnable'],
                            ['pinId', 'string', 'Auto href', 'components.nav.propGroups.subcomponents.props.nav_item_pin_id'],
                            ['renderLink', '(props) => ReactNode', '—', 'components.nav.propGroups.subcomponents.props.nav_item_render_link'],
                        ],
                    ],
                    [
                        'id' => 'nav-group-props',
                        'titleKey' => 'components.nav.propGroups.group.title',
                        'descKey' => 'components.nav.propGroups.group.desc',
                        'items' => [
                            ['title', 'ReactNode', 'required', 'components.nav.propGroups.subcomponents.props.nav_group_title'],
                            ['icon', 'ReactNode', '—', 'components.nav.propGroups.subcomponents.props.nav_group_icon'],
                            ['active', 'boolean', 'false', 'components.nav.propGroups.subcomponents.props.nav_group_active'],
                            ['defaultOpen', 'boolean', 'false', 'components.nav.propGroups.subcomponents.props.nav_group_default_open'],
                            ['open', 'boolean', '—', 'components.nav.propGroups.subcomponents.props.nav_group_open'],
                            ['onOpenChange', '(open: boolean) => void', '—', 'components.nav.propGroups.subcomponents.props.nav_group_on_open_change'],
                            ['variant', "'sidebar' | 'primary' | 'subtle' | 'line'", 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_group_variant'],
                            ['density', "'compact' | 'default' | 'relaxed'", 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_group_density'],
                            ['indicator', 'boolean', 'Inherit', 'components.nav.propGroups.subcomponents.props.nav_group_indicator'],
                        ],
                    ],
                    [
                        'id' => 'nav-label-props',
                        'titleKey' => 'components.nav.propGroups.label.title',
                        'descKey' => 'components.nav.propGroups.label.desc',
                        'items' => [
                            ['title', 'string', '—', 'components.nav.propGroups.subcomponents.props.nav_label_title'],
                            ['collapsible', 'boolean', 'false', 'components.nav.propGroups.subcomponents.props.nav_label_collapsible'],
                            ['defaultOpen', 'boolean', 'true', 'components.nav.propGroups.subcomponents.props.nav_label_default_open'],
                            ['open', 'boolean', '—', 'components.nav.propGroups.subcomponents.props.nav_label_open'],
                            ['onToggle', '(open: boolean) => void', '—', 'components.nav.propGroups.subcomponents.props.nav_label_on_toggle'],
                        ],
                    ],
                    [
                        'id' => 'nav-pinned-history-props',
                        'titleKey' => 'components.nav.propGroups.pinnedHistory.title',
                        'descKey' => 'components.nav.propGroups.pinnedHistory.desc',
                        'items' => [
                            ['NavPinned.title', 'ReactNode', "'Pinned'", 'components.nav.propGroups.pinnedHistory.props.pinned_title'],
                            ['NavPinned.items', 'PinnedNavEntry[]', 'Context entries', 'components.nav.propGroups.pinnedHistory.props.pinned_items'],
                            ['NavPinned.resolveEntry', '(entry: PinnedNavEntry) => PinnedNavEntry', '—', 'components.nav.propGroups.pinnedHistory.props.pinned_resolve_entry'],
                            ['NavPinned.onItemSelect', '(entry: PinnedNavEntry) => void', '—', 'components.nav.propGroups.pinnedHistory.props.pinned_on_item_select'],
                            ['NavPinned.renderLink', 'NavItemProps["renderLink"]', '—', 'components.nav.propGroups.pinnedHistory.props.pinned_render_link'],
                            ['NavHistory.title', 'ReactNode', "'Recent'", 'components.nav.propGroups.pinnedHistory.props.history_title'],
                            ['NavHistory.limit', 'number', '10', 'components.nav.propGroups.pinnedHistory.props.history_limit'],
                            ['NavHistory.storageKey', 'string', "'vibe-page-history'", 'components.nav.propGroups.pinnedHistory.props.history_storage_key'],
                            ['NavHistory.onSelect', '(entry: NavHistoryEntry) => void', '—', 'components.nav.propGroups.pinnedHistory.props.history_on_select'],
                            ['NavHistory.onClear', '() => void', '—', 'components.nav.propGroups.pinnedHistory.props.history_on_clear'],
                        ],
                    ],
                ],
            ],

            'breadcrumb' => [
                'route' => 'docs.react.breadcrumb.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Breadcrumb>',
                'heroPreview' => [
                    'titleKey' => 'components.breadcrumb.hero_preview_title',
                    'center' => false,
                    'demo' => 'breadcrumb-overview',
                    'code' => <<<'TSX'
import { Breadcrumb, BreadcrumbItem, Button } from '@teknovate/vibeui';

export function BreadcrumbHeroPreview() {
  return (
    <Breadcrumb title="Project Overview" titleTag="h1" showHome={false} actions={<Button variant="primary">Deploy</Button>}>
      <BreadcrumbItem href="/">Home</BreadcrumbItem>
      <BreadcrumbItem href="/workspaces">Workspaces</BreadcrumbItem>
      <BreadcrumbItem current>Core UI</BreadcrumbItem>
    </Breadcrumb>
  );
}
TSX,
                ],
                'installSlug' => 'breadcrumb',
                'usage' => [
                    'descKey' => 'components.breadcrumb.usage.desc',
                    'code' => <<<'TSX'
import { Breadcrumb, BreadcrumbItem } from '@teknovate/vibeui';

export function BasicBreadcrumb() {
  return (
    <Breadcrumb showHome={false}>
      <BreadcrumbItem href="/">Home</BreadcrumbItem>
      <BreadcrumbItem href="/docs">Docs</BreadcrumbItem>
      <BreadcrumbItem current>Breadcrumb</BreadcrumbItem>
    </Breadcrumb>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.breadcrumb.sections.basic_usage.title',
                        'descKey' => 'components.breadcrumb.sections.basic_usage.desc',
                        'previewTitleKey' => 'components.breadcrumb.sections.basic_usage.preview_title',
                        'center' => false,
                        'demo' => 'breadcrumb-basic',
                        'code' => <<<'TSX'
<Breadcrumb title="User Management" showHome={false}>
  <BreadcrumbItem href="#">Home</BreadcrumbItem>
  <BreadcrumbItem href="#">Products</BreadcrumbItem>
  <BreadcrumbItem href="#">Electronics</BreadcrumbItem>
  <BreadcrumbItem current>Workstation Pro</BreadcrumbItem>
</Breadcrumb>

<Breadcrumb showHome={false}>
  <BreadcrumbItem href="#">Home</BreadcrumbItem>
  <BreadcrumbItem current>Workstation Pro</BreadcrumbItem>
</Breadcrumb>
TSX,
                    ],
                    [
                        'id' => 'button-slot',
                        'titleKey' => 'components.breadcrumb.sections.button_slot.title',
                        'descKey' => 'components.breadcrumb.sections.button_slot.desc',
                        'previewTitleKey' => 'components.breadcrumb.sections.button_slot.preview_title',
                        'center' => false,
                        'demo' => 'breadcrumb-button-slot',
                        'code' => <<<'TSX'
<Breadcrumb
  title="User Management"
  showHome={false}
  actions={
    <div className="flex items-center gap-2">
      <Button variant="secondary">Export</Button>
      <Button variant="primary">Add Member</Button>
    </div>
  }
>
  <BreadcrumbItem href="#">Home</BreadcrumbItem>
  <BreadcrumbItem current>User Management</BreadcrumbItem>
</Breadcrumb>
TSX,
                    ],
                    [
                        'id' => 'icons-separators',
                        'titleKey' => 'components.breadcrumb.sections.variants.title',
                        'descKey' => 'components.breadcrumb.sections.variants.desc',
                        'center' => false,
                        'previews' => [
                            ['title' => 'separator="chevron"', 'demo' => 'breadcrumb-variant-chevron', 'code' => '<Breadcrumb separator="chevron" showHome={false}><BreadcrumbItem href="#">Home</BreadcrumbItem><BreadcrumbItem href="#">Orders</BreadcrumbItem><BreadcrumbItem current>Invoice #INV-2026</BreadcrumbItem></Breadcrumb>'],
                            ['title' => 'separator="slash"', 'demo' => 'breadcrumb-variant-slash', 'code' => '<Breadcrumb separator="slash" showHome={false}>...</Breadcrumb>'],
                            ['title' => 'separator="arrow"', 'demo' => 'breadcrumb-variant-arrow', 'code' => '<Breadcrumb separator="arrow" showHome={false}>...</Breadcrumb>'],
                            ['title' => 'separator="dot"', 'demo' => 'breadcrumb-variant-dot', 'code' => '<Breadcrumb separator="dot" showHome={false}>...</Breadcrumb>'],
                        ],
                    ],
                    [
                        'id' => 'collapse',
                        'titleKey' => 'components.breadcrumb.sections.collapse.title',
                        'descKey' => 'components.breadcrumb.sections.collapse.desc',
                        'previewTitleKey' => 'components.breadcrumb.sections.collapse.preview_title',
                        'center' => false,
                        'demo' => 'breadcrumb-collapse',
                        'code' => <<<'TSX'
import { Breadcrumb } from '@teknovate/vibeui';

export function CollapsedBreadcrumb() {
  return (
    <div className="space-y-4">
      <Breadcrumb
        maxItems={3}
        separator="chevron"
        showHome={false}
        items={[
          { label: 'Organization', href: '#org' },
          { label: 'Production Cluster', href: '#cluster' },
          { label: 'Workloads', href: '#workloads' },
          { label: 'Core Edge API', current: true },
        ]}
      />
      <Breadcrumb
        showHome={false}
        separator="slash"
        items={[
          { label: 'Docs', href: '#docs' },
          { label: 'React', href: '#react' },
          { label: 'Breadcrumb', current: true },
        ]}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'auto-items',
                        'titleKey' => 'components.breadcrumb.sections.auto_title.title',
                        'descKey' => 'components.breadcrumb.sections.auto_title.desc',
                        'previewTitleKey' => 'components.breadcrumb.sections.auto_title.preview_title',
                        'center' => false,
                        'demo' => 'breadcrumb-auto-title',
                        'code' => <<<'TSX'
import { Breadcrumb, BreadcrumbItem, Button } from '@teknovate/vibeui';

export function AutoPathBreadcrumbHeader() {
  return (
    <div className="space-y-4">
      <Breadcrumb
        auto
        pathname="/organizations/42/billing/invoices"
        hideNumericIds
        routeLabels={{ billing: 'Billing & Plan' }}
        title="Invoices & Usage"
        titleTag="h3"
        actions={<Button variant="secondary">Export PDF</Button>}
      />
      <Breadcrumb wrap separator="->" showHome={false}>
        <BreadcrumbItem href="/">Home</BreadcrumbItem>
        <BreadcrumbItem href="/settings">Settings</BreadcrumbItem>
        <BreadcrumbItem current>SSH Deploy Keys</BreadcrumbItem>
      </Breadcrumb>
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['items', 'BreadcrumbItemData[]', '[]', 'components.breadcrumb.props.items'],
                    ['separator', "BreadcrumbSeparatorType | ReactNode", "'chevron'", 'components.breadcrumb.props.separator'],
                    ['maxItems', 'number', '—', 'components.breadcrumb.props.maxItems'],
                    ['auto', 'boolean', 'false', 'components.breadcrumb.props.auto'],
                    ['pathname', 'string', 'window.location.pathname', 'components.breadcrumb.props.pathname'],
                    ['routeLabels', 'Record<string, string>', '{}', 'components.breadcrumb.props.routeLabels'],
                    ['hideNumericIds', 'boolean', 'false', 'components.breadcrumb.props.hideNumericIds'],
                    ['showHome', 'boolean', 'Auto', 'components.breadcrumb.props.showHome'],
                    ['homeHref', 'string', "'/'", 'components.breadcrumb.props.homeHref'],
                    ['homeLabel', 'ReactNode', "'Home'", 'components.breadcrumb.props.homeLabel'],
                    ['title', 'boolean | ReactNode', '—', 'components.breadcrumb.props.title'],
                    ['titleClassName', 'string', '—', 'components.breadcrumb.props.titleClassName'],
                    ['titleTag', "'h1' | 'h2' | 'h3' | 'h4' | 'span' | 'div'", "'h2'", 'components.breadcrumb.props.titleTag'],
                    ['appName', 'string', "'App'", 'components.breadcrumb.props.appName'],
                    ['actions', 'ReactNode', '—', 'components.breadcrumb.props.actions'],
                    ['wrap', 'boolean', 'false', 'components.breadcrumb.props.wrap'],
                    ['renderLink', '(item: BreadcrumbItemData, className: string) => ReactNode', '—', 'components.breadcrumb.props.renderLink'],
                    ['className', 'string', '—', 'components.breadcrumb.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'breadcrumb-item-props',
                        'titleKey' => 'components.breadcrumb.propGroups.item.title',
                        'descKey' => 'components.breadcrumb.propGroups.item.desc',
                        'headersKey' => 'components.breadcrumb.propGroups.item.headers',
                        'items' => [
                            ['label', 'ReactNode', 'components.breadcrumb.propGroups.item.rows.0.2'],
                            ['href', 'string?', 'components.breadcrumb.propGroups.item.rows.1.2'],
                            ['current', 'boolean?', 'components.breadcrumb.propGroups.item.rows.2.2'],
                            ['active', 'boolean?', 'components.breadcrumb.propGroups.item.rows.3.2'],
                            ['separator', 'BreadcrumbSeparatorType | ReactNode?', 'components.breadcrumb.propGroups.item.rows.4.2'],
                            ['wrapperClassName', 'string?', 'components.breadcrumb.propGroups.item.rows.5.2'],
                            ['renderLink', '(item: BreadcrumbItemData, className: string) => ReactNode', 'components.breadcrumb.propGroups.item.rows.6.2'],
                        ],
                    ],
                ],
            ],

            'grid' => [
                'route' => 'docs.react.grid.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Grid>',
                'heroPreview' => [
                    'demo' => 'grid-overview',
                    'code' => <<<'TSX'
import { Grid, GridCard, GridToolbar } from '@teknovate/vibeui';

export function GridHeroPreview() {
  return (
    <Grid id="hero-board" cols={12} gap="4" reorderable resizable persist={false} dragHandle="visible">
      <GridToolbar title="Operations Cockpit" description="Reorder or resize dashboard spans cleanly." />
      <GridCard id="tenants" title="Active Tenants" colSpan={4}>1,284</GridCard>
      <GridCard id="queue" title="Queue Throughput" colSpan={4} variant="elevated">4,920/s</GridCard>
      <GridCard id="latency" title="Edge Latency" colSpan={4} variant="muted">11.4 ms</GridCard>
    </Grid>
  );
}
TSX,
                ],
                'installSlug' => 'grid',
                'usage' => [
                    'descKey' => 'components.grid.usage.desc',
                    'code' => <<<'TSX'
import { Grid, GridItem } from '@teknovate/vibeui';

export function BasicGrid() {
  return (
    <Grid>
      <GridItem>Column A</GridItem>
      <GridItem>Column B</GridItem>
      <GridItem>Column C</GridItem>
    </Grid>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'columns',
                        'titleKey' => 'components.grid.sections.columns.title',
                        'descKey' => 'components.grid.sections.columns.desc',
                        'demo' => 'grid-columns',
                        'code' => <<<'TSX'
import { Grid, GridItem } from '@teknovate/vibeui';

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
import { Grid, GridItem } from '@teknovate/vibeui';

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
                    [
                        'id' => 'interactive-board',
                        'titleKey' => 'components.grid.sections.interactive_board.title',
                        'descKey' => 'components.grid.sections.interactive_board.desc',
                        'demo' => 'grid-interactive-board',
                        'code' => <<<'TSX'
import { Grid, GridCard, GridToolbar } from '@teknovate/vibeui';

export function DashboardBoard() {
  return (
    <Grid id="ops-grid" cols={12} gap="4" reorderable resizable persist dragHandle="visible">
      <GridToolbar title="Operations Cockpit" description="Reorder, resize, or reset cards cleanly." />
      <GridCard id="tenants" title="Active Tenants" colSpan={4} minColSpan={3} maxColSpan={8}>
        1,284
      </GridCard>
      <GridCard id="queue" title="Queue (Fixed Width)" colSpan={4} resizable={false} variant="elevated">
        4,920/s
      </GridCard>
      <GridCard id="latency" title="Latency (Fixed Order)" colSpan={4} reorderable={false} variant="muted">
        11.4 ms
      </GridCard>
    </Grid>
  );
}
TSX,
                    ],
                    [
                        'id' => 'empty-state',
                        'titleKey' => 'components.grid.sections.empty.title',
                        'descKey' => 'components.grid.sections.empty.desc',
                        'demo' => 'grid-empty',
                        'code' => <<<'TSX'
import { Button, Grid, GridEmpty, GridToolbar } from '@teknovate/vibeui';

export function EmptyGridBoard() {
  return (
    <Grid id="empty-board" cols={12} gap="4" persist={false}>
      <GridToolbar title="Operations Widgets" showReset={false} />
      <GridEmpty
        title="No Dashboard Widgets Configured"
        description="Add KPI widgets or connect data sources to populate this board."
        actions={<Button variant="secondary">Add Widget</Button>}
      />
    </Grid>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['cols', '1 | 2 | 3 | 4 | 6 | 12', '12', 'components.grid.props.cols'],
                    ['gap', "'2' | '3' | '4' | '6' | '8'", "'4'", 'components.grid.props.gap'],
                    ['responsive', 'boolean', 'true', 'components.grid.props.responsive'],
                    ['reorderable', 'boolean', 'false', 'components.grid.props.reorderable'],
                    ['resizable', 'boolean', 'false', 'components.grid.props.resizable'],
                    ['persist', 'boolean', 'true', 'components.grid.props.persist'],
                    ['storageKey', 'string', 'Auto `vibe-grid:{id}`', 'components.grid.props.storageKey'],
                    ['dragHandle', "'hover' | 'visible' | 'hidden'", "'hover'", 'components.grid.props.dragHandle'],
                    ['className', 'string', '—', 'components.grid.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'grid-item-props',
                        'titleKey' => 'components.grid.propGroups.item.title',
                        'descKey' => 'components.grid.propGroups.item.desc',
                        'items' => [
                            ['colSpan', '1 | 2 | 3 | 4 | 6 | 8 | 12', '—', 'components.grid.propGroups.item.props.colSpan'],
                            ['className', 'string', '—', 'components.grid.propGroups.item.props.className'],
                        ],
                    ],
                    [
                        'id' => 'grid-card-props',
                        'titleKey' => 'components.grid.propGroups.card.title',
                        'descKey' => 'components.grid.propGroups.card.desc',
                        'items' => [
                            ['id', 'string', 'Auto useId', 'components.grid.propGroups.card.props.id'],
                            ['title', 'ReactNode', '—', 'components.grid.propGroups.card.props.title'],
                            ['description', 'ReactNode', '—', 'components.grid.propGroups.card.props.description'],
                            ['colSpan', 'number', '4', 'components.grid.propGroups.card.props.colSpan'],
                            ['minColSpan', 'number', '2', 'components.grid.propGroups.card.props.minColSpan'],
                            ['maxColSpan', 'number', '12', 'components.grid.propGroups.card.props.maxColSpan'],
                            ['resizable', 'boolean', 'true', 'components.grid.propGroups.card.props.resizable'],
                            ['reorderable', 'boolean', 'true', 'components.grid.propGroups.card.props.reorderable'],
                            ['variant', "'default' | 'outline' | 'flat' | 'muted' | 'elevated'", "'default'", 'components.grid.propGroups.card.props.variant'],
                            ['padding', "'none' | 'sm' | 'default' | 'lg'", "'default'", 'components.grid.propGroups.card.props.padding'],
                        ],
                    ],
                    [
                        'id' => 'grid-toolbar-props',
                        'titleKey' => 'components.grid.propGroups.toolbar.title',
                        'descKey' => 'components.grid.propGroups.toolbar.desc',
                        'items' => [
                            ['title', 'ReactNode', '—', 'components.grid.propGroups.toolbar.props.title'],
                            ['description', 'ReactNode', '—', 'components.grid.propGroups.toolbar.props.description'],
                            ['showReset', 'boolean', 'true', 'components.grid.propGroups.toolbar.props.showReset'],
                            ['resetLabel', 'string', "'Reset layout'", 'components.grid.propGroups.toolbar.props.resetLabel'],
                            ['children', 'ReactNode', '—', 'components.grid.propGroups.toolbar.props.children'],
                        ],
                    ],
                    [
                        'id' => 'grid-empty-props',
                        'titleKey' => 'components.grid.propGroups.empty.title',
                        'descKey' => 'components.grid.propGroups.empty.desc',
                        'items' => [
                            ['variant', "'dashed' | 'default' | 'card' | 'compact'", "'dashed'", 'components.grid.propGroups.empty.props.variant'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.grid.propGroups.empty.props.size'],
                            ['icon', 'EmptyIconPreset | ReactNode', "'inbox'", 'components.grid.propGroups.empty.props.icon'],
                            ['title', 'ReactNode', "'No widgets or items yet' (bare)", 'components.grid.propGroups.empty.props.title'],
                            ['description', 'ReactNode', '—', 'components.grid.propGroups.empty.props.description'],
                            ['actions', 'ReactNode', '—', 'components.grid.propGroups.empty.props.actions'],
                        ],
                    ],
                ],
            ],

            'grid-list' => [
                'route' => 'docs.react.grid-list.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<GridList>',
                'heroPreview' => [
                    'demo' => 'grid-list-overview',
                    'code' => <<<'TSX'
import { Card, CardHeader, CardTitle, GridList } from '@teknovate/vibeui';

export function GridListHeroPreview() {
  return (
    <GridList title="Active Microservices" badge="4 Online" defaultLayout="list" showSwitcher>
      <Card><CardHeader><CardTitle>vibe-edge</CardTitle></CardHeader></Card>
      <Card><CardHeader><CardTitle>inertia-bridge</CardTitle></CardHeader></Card>
    </GridList>
  );
}
TSX,
                ],
                'installSlug' => 'grid-list',
                'usage' => [
                    'descKey' => 'components.grid-list.usage.desc',
                    'code' => <<<'TSX'
import { Card, CardContent, GridList } from '@teknovate/vibeui';

export function BasicGridList() {
  return (
    <GridList title="Repositories">
      <Card><CardContent>vibe-ui</CardContent></Card>
      <Card><CardContent>vibe-kit</CardContent></Card>
    </GridList>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.grid-list.sections.basic_usage.title',
                        'descKey' => 'components.grid-list.sections.basic_usage.desc',
                        'demo' => 'grid-list-basic',
                        'code' => <<<'TSX'
import { Card, CardHeader, CardTitle, GridList } from '@teknovate/vibeui';

export function BasicGridListShowcase() {
  return (
    <GridList title="Workspace Services" defaultLayout="grid" showSwitcher>
      <Card><CardHeader><CardTitle>api-gateway</CardTitle></CardHeader></Card>
      <Card><CardHeader><CardTitle>auth-service</CardTitle></CardHeader></Card>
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
import { Button, Card, CardDescription, CardHeader, CardTitle, GridList } from '@teknovate/vibeui';

export function CustomGridList() {
  return (
    <GridList
      title="Cluster Nodes"
      description="Pre-configured list layout with actions."
      badge="3 active"
      defaultLayout="list"
      actions={<Button variant="secondary">Export CSV</Button>}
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
                    [
                        'id' => 'rich-empty',
                        'titleKey' => 'components.grid-list.sections.rich_empty.title',
                        'descKey' => 'components.grid-list.sections.rich_empty.desc',
                        'demo' => 'grid-list-rich-empty',
                        'code' => <<<'TSX'
import { Badge, Button, GridList, GridListCard, GridListEmpty } from '@teknovate/vibeui';

export function DeploymentsDirectory({ items }: { items: { id: string; title: string }[] }) {
  return (
    <GridList id="deployments" persist badge={`${items.length} live`} badgeVariant="success" defaultLayout="grid">
      {items.length === 0 ? (
        <GridListEmpty title="No matching deployments" description="Reset filters or trigger a release.">
          <Button variant="secondary">Reset Filter</Button>
        </GridListEmpty>
      ) : (
        items.map((item) => (
          <GridListCard
            key={item.id}
            title={item.title}
            actions={<Badge variant="success" size="xs">Live</Badge>}
            footer={<span>99.99% SLA</span>}
          />
        ))
      )}
    </GridList>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'Auto useId', 'components.grid-list.props.id'],
                    ['title', 'ReactNode', '—', 'components.grid-list.props.title'],
                    ['description', 'ReactNode', '—', 'components.grid-list.props.description'],
                    ['badge', 'ReactNode', '—', 'components.grid-list.props.badge'],
                    ['badgeVariant', 'BadgeVariant', "'secondary'", 'components.grid-list.props.badgeVariant'],
                    ['actions', 'ReactNode', '—', 'components.grid-list.props.actions'],
                    ['defaultLayout', "'grid' | 'list'", "'list'", 'components.grid-list.props.defaultLayout'],
                    ['persist', 'boolean', 'false', 'components.grid-list.props.persist'],
                    ['showSwitcher', 'boolean', 'true', 'components.grid-list.props.showSwitcher'],
                    ['gridClassName', 'string', "'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4'", 'components.grid-list.props.gridClassName'],
                    ['listClassName', 'string', "'flex flex-col gap-3'", 'components.grid-list.props.listClassName'],
                    ['className', 'string', '—', 'components.grid-list.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'grid-list-card-props',
                        'titleKey' => 'components.grid-list.propGroups.card.title',
                        'descKey' => 'components.grid-list.propGroups.card.desc',
                        'items' => [
                            ['variant', 'CardVariant', "'default'", 'components.grid-list.propGroups.card.props.variant'],
                            ['padding', 'CardPadding', "'sm'", 'components.grid-list.propGroups.card.props.padding'],
                            ['hover', 'boolean', 'true', 'components.grid-list.propGroups.card.props.hover'],
                            ['title', 'ReactNode', '—', 'components.grid-list.propGroups.card.props.title'],
                            ['description', 'ReactNode', '—', 'components.grid-list.propGroups.card.props.description'],
                            ['header', 'ReactNode', '—', 'components.grid-list.propGroups.card.props.header'],
                            ['actions', 'ReactNode', '—', 'components.grid-list.propGroups.card.props.actions'],
                            ['footer', 'ReactNode', '—', 'components.grid-list.propGroups.card.props.footer'],
                        ],
                    ],
                    [
                        'id' => 'grid-list-empty-props',
                        'titleKey' => 'components.grid-list.propGroups.empty.title',
                        'descKey' => 'components.grid-list.propGroups.empty.desc',
                        'items' => [
                            ['title', 'ReactNode', "'No data available'", 'components.grid-list.propGroups.empty.props.title'],
                            ['description', 'ReactNode', '—', 'components.grid-list.propGroups.empty.props.description'],
                            ['icon', 'EmptyIconPreset | ReactNode', "'search'", 'components.grid-list.propGroups.empty.props.icon'],
                            ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'components.grid-list.propGroups.empty.props.variant'],
                            ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.grid-list.propGroups.empty.props.size'],
                            ['actions', 'ReactNode', '—', 'components.grid-list.propGroups.empty.props.actions'],
                            ['children', 'ReactNode', '—', 'components.grid-list.propGroups.empty.props.children'],
                        ],
                    ],
                ],
            ],

            'skeleton' => [
                'route' => 'docs.react.skeleton.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Skeleton>',
                'heroPreview' => [
                    'demo' => 'skeleton-overview',
                    'code' => <<<'TSX'
import { Skeleton } from '@teknovate/vibeui';

export function SkeletonHeroPreview() {
  return <Skeleton variant="card" />;
}
TSX,
                ],
                'installSlug' => 'skeleton',
                'usage' => [
                    'descKey' => 'components.skeleton.usage.desc',
                    'code' => <<<'TSX'
import { Skeleton } from '@teknovate/vibeui';

export function BasicSkeleton() {
  return <Skeleton variant="text" lines={3} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.skeleton.sections.variants.title',
                        'descKey' => 'components.skeleton.sections.variants.desc',
                        'demo' => 'skeleton-variants',
                        'code' => <<<'TSX'
import { Skeleton } from '@teknovate/vibeui';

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
import { Avatar, Badge, Button, Card, CardDescription, CardHeader, CardTitle, Skeleton } from '@teknovate/vibeui';

export function InPlaceSkeletonCard() {
  const [ready, setReady] = useState(false);

  return (
    <div className="space-y-4">
      <Button variant="secondary" onClick={() => setReady((r) => !r)}>
        {ready ? 'Reset to Loading' : 'Simulate Data Loaded'}
      </Button>
      <Card>
        <CardHeader className="border-b-0 pb-0">
          <div className="flex items-start justify-between gap-3">
            <div className="flex items-center gap-3 min-w-0">
              <Skeleton loading={!ready} variant="avatar" className="shrink-0">
                <Avatar name="Edge Telemetry" size="md" />
              </Skeleton>
              <div className="min-w-0 flex flex-col gap-1">
                <Skeleton loading={!ready}><CardTitle>Telemetry Report Ready</CardTitle></Skeleton>
                <Skeleton loading={!ready}><CardDescription>Loaded cleanly with zero layout shift.</CardDescription></Skeleton>
              </div>
            </div>
            <Skeleton loading={!ready} rounded="rounded-full" className="shrink-0">
              <Badge variant="success" dot className="rounded-full">Live</Badge>
            </Skeleton>
          </div>
        </CardHeader>
      </Card>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'load-more',
                        'titleKey' => 'components.skeleton.sections.load_more.title',
                        'descKey' => 'components.skeleton.sections.load_more.desc',
                        'demo' => 'skeleton-load-more',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Avatar, Badge, Button, Skeleton } from '@teknovate/vibeui';

interface FeedItem { id: number; title: string; meta: string; status: string }
const PLACEHOLDER: FeedItem = { id: 0, title: 'Deployment #1042 — edge-cluster-1', meta: '2m ago · 18ms p95', status: 'Healthy' };

function FeedRow({ item, loading = false }: { item: FeedItem; loading?: boolean }) {
  return (
    <div className="flex items-center justify-between gap-3 rounded-lg border border-border bg-card p-3">
      <div className="flex items-center gap-3 min-w-0 flex-1">
        <Skeleton loading={loading} variant="avatar" className="shrink-0">
          <Avatar name={`Node ${item.id}`} size="sm" />
        </Skeleton>
        <div className="min-w-0 flex-1 space-y-0.5">
          <Skeleton loading={loading}><p className="text-xs font-medium truncate">{item.title}</p></Skeleton>
          <Skeleton loading={loading}><p className="text-[11px] text-muted-foreground truncate">{item.meta}</p></Skeleton>
        </div>
      </div>
      <Skeleton loading={loading} rounded="rounded-full" className="shrink-0">
        <Badge variant="success" size="xs" className="rounded-full">{item.status}</Badge>
      </Skeleton>
    </div>
  );
}

export function LoadMoreFeed({ fetchPage }: { fetchPage: (page: number) => Promise<FeedItem[]> }) {
  const [items, setItems] = useState<FeedItem[]>([PLACEHOLDER]);
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(false);

  const loadMore = async () => {
    setLoading(true);
    const next = await fetchPage(page + 1);
    setItems((prev) => [...prev, ...next]);
    setPage((p) => p + 1);
    setLoading(false);
  };

  return (
    <div className="space-y-3">
      <p role="status" className="sr-only">
        {loading ? 'Loading more items...' : `Showing ${items.length} items`}
      </p>
      <div aria-busy={loading} className="space-y-2">
        {items.map((item) => <FeedRow key={item.id} item={item} />)}
        {loading ? (
          <div className="space-y-2">
            <FeedRow item={PLACEHOLDER} loading />
            <FeedRow item={PLACEHOLDER} loading />
          </div>
        ) : null}
      </div>
      <Button variant="secondary" loading={loading} onClick={loadMore}>Load More</Button>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'infinite-scroll',
                        'titleKey' => 'components.skeleton.sections.infinite_scroll.title',
                        'descKey' => 'components.skeleton.sections.infinite_scroll.desc',
                        'demo' => 'skeleton-infinite-scroll',
                        'code' => <<<'TSX'
import { useEffect, useRef, useState } from 'react';
import { Avatar, Skeleton } from '@teknovate/vibeui';

export function InfiniteScrollFeed({ fetchMore }: { fetchMore: () => Promise<string[]> }) {
  const [items, setItems] = useState(['Event #1', 'Event #2', 'Event #3']);
  const [loading, setLoading] = useState(false);
  const rootRef = useRef<HTMLDivElement | null>(null);
  const sentinelRef = useRef<HTMLDivElement | null>(null);

  useEffect(() => {
    const root = rootRef.current;
    const sentinel = sentinelRef.current;
    if (!root || !sentinel) return;

    const observer = new IntersectionObserver(async (entries) => {
      if (!entries.some((e) => e.isIntersecting) || loading) return;
      setLoading(true);
      const next = await fetchMore();
      setItems((prev) => [...prev, ...next]);
      setLoading(false);
    }, { root, rootMargin: '40px' });

    observer.observe(sentinel);
    return () => observer.disconnect();
  }, [loading, fetchMore]);

  return (
    <div ref={rootRef} aria-busy={loading} className="h-72 overflow-y-auto space-y-2 p-3 border border-border rounded-xl">
      {items.map((title) => (
        <div key={title} className="flex items-center gap-3 rounded-lg border border-border bg-card p-3">
          <Avatar name={title} size="sm" />
          <span className="text-xs font-medium">{title}</span>
        </div>
      ))}
      {loading ? (
        <div className="flex items-center gap-3 rounded-lg border border-border bg-card p-3">
          <Skeleton loading variant="avatar"><Avatar name="Loading" size="sm" /></Skeleton>
          <Skeleton loading><p className="text-xs font-medium">Loading next deployment event...</p></Skeleton>
        </div>
      ) : null}
      <div ref={sentinelRef} aria-hidden="true" className="h-4" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'modal-loading',
                        'titleKey' => 'components.skeleton.sections.modal_loading.title',
                        'descKey' => 'components.skeleton.sections.modal_loading.desc',
                        'demo' => 'skeleton-modal',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Avatar, Badge, Button, Modal, Skeleton } from '@teknovate/vibeui';

export function AsyncModalSkeleton({ loadProfile }: { loadProfile: () => Promise<{ name: string; role: string; bio: string }> }) {
  const [open, setOpen] = useState(false);
  const [loading, setLoading] = useState(false);
  const [profile, setProfile] = useState({ name: 'Raka Pratama', role: 'Staff Engineer', bio: 'Maintains production clusters and observability alerts.' });

  const openModal = async () => {
    setOpen(true);
    setLoading(true);
    setProfile(await loadProfile());
    setLoading(false);
  };

  return (
    <>
      <Button variant="primary" onClick={openModal}>Inspect Member</Button>
      <Modal open={open} onOpenChange={setOpen} title="Member Details">
        <div className="space-y-4">
          <div className="flex items-center justify-between gap-3">
            <div className="flex items-center gap-3 min-w-0">
              <Skeleton loading={loading} variant="avatar" className="shrink-0">
                <Avatar name={profile.name} size="lg" />
              </Skeleton>
              <div className="min-w-0 space-y-1">
                <Skeleton loading={loading}><p className="text-sm font-semibold">{profile.name}</p></Skeleton>
                <Skeleton loading={loading}><p className="text-xs text-muted-foreground">{profile.role}</p></Skeleton>
              </div>
            </div>
            <Skeleton loading={loading} rounded="rounded-full" className="shrink-0">
              <Badge variant="success" dot className="rounded-full">Active</Badge>
            </Skeleton>
          </div>
          <Skeleton loading={loading} lines={2} className="w-full">
            <p className="text-xs text-muted-foreground leading-relaxed">{profile.bio}</p>
          </Skeleton>
        </div>
      </Modal>
    </>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button'", "'text'", 'components.skeleton.props.variant'],
                    ['lines', 'number', '1', 'components.skeleton.props.lines'],
                    ['width', 'string', '—', 'components.skeleton.props.width'],
                    ['height', 'string', '—', 'components.skeleton.props.height'],
                    ['rounded', 'string', 'variant default', 'components.skeleton.props.rounded'],
                    ['animated', 'boolean', 'true', 'components.skeleton.props.animated'],
                    ['loading', 'boolean', 'true', 'components.skeleton.props.loading'],
                    ['label', 'string', '—', 'components.skeleton.props.label'],
                    ['children', 'ReactNode', '—', 'components.skeleton.props.children'],
                    ['className', 'string', '—', 'components.skeleton.props.className'],
                ],
            ],

            'empty' => [
                'route' => 'docs.react.empty.index',
                'groupKey' => 'actions',
                'secondaryBadge' => '<Empty>',
                'heroPreview' => [
                    'demo' => 'empty-overview',
                    'code' => <<<'TSX'
import { Button, Empty } from '@teknovate/vibeui';

export function EmptyHeroPreview() {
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
                'installSlug' => 'empty',
                'usage' => [
                    'descKey' => 'components.empty.usage.desc',
                    'code' => <<<'TSX'
import { Empty } from '@teknovate/vibeui';

export function BasicEmpty() {
  return <Empty title="No records" description="Add a record to get started." />;
}
TSX,
                ],
                'sections' => [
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
import { Empty } from '@teknovate/vibeui';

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
import { Button, Empty } from '@teknovate/vibeui';

export function EmptyWebhookState() {
  return (
    <Empty
      variant="card"
      size="lg"
      title="No Webhook Endpoints Yet"
      description="Create a signed endpoint to receive real-time webhook billing events."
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
                    ['title', 'ReactNode', "'No data available' (bare)", 'components.empty.props.title'],
                    ['description', 'ReactNode', '—', 'components.empty.props.description'],
                    ['icon', "'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist' | ReactNode", "'inbox'", 'components.empty.props.icon'],
                    ['action', 'ReactNode', '—', 'components.empty.props.action'],
                    ['variant', "'default' | 'card' | 'dashed' | 'compact'", "'default'", 'components.empty.props.variant'],
                    ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.empty.props.size'],
                    ['titleTag', "'h2' | 'h3' | 'h4' | 'p' | 'div'", "'h3'", 'components.empty.props.titleTag'],
                    ['className', 'string', '—', 'components.empty.props.className'],
                    ['children', 'ReactNode', '—', 'components.empty.props.children'],
                ],
            ],
        ];
    }
}
