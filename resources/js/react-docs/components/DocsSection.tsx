import * as React from 'react';
import { Badge, type BadgeVariant } from '../../react/components/Badge';
import { cn } from '../../react/lib/cn';
import { DocsInlineText } from './DocsInlineText';

export function DocsSection({
    id,
    title,
    description,
    divider = false,
    badge,
    badgeVariant = 'outline',
    copyLinkLabel = 'Copy section link',
    onNavigate,
    children,
    className,
}: {
    id: string;
    title: string;
    description?: string | null;
    divider?: boolean;
    badge?: string | null;
    badgeVariant?: BadgeVariant;
    copyLinkLabel?: string;
    onNavigate?: (url: string) => void;
    children: React.ReactNode;
    className?: string;
}) {
    return (
        <section
            aria-labelledby={id}
            className={cn('space-y-4', divider && 'pt-6 border-t border-border/60', className)}
        >
            <div className="space-y-1.5">
                <div className="group/heading flex flex-wrap items-center gap-2">
                    <h2 id={id} className="text-xl sm:text-2xl font-bold tracking-tight text-foreground">
                        {title}
                    </h2>
                    {badge ? (
                        <Badge variant={badgeVariant} size="xs" className="rounded-full">
                            {badge}
                        </Badge>
                    ) : null}
                    <a
                        href={`#${id}`}
                        className="docs-heading-anchor"
                        aria-label={`${copyLinkLabel}: ${title}`}
                        title={`#${id}`}
                    >
                        #
                    </a>
                </div>
                {description ? (
                    <p className="text-sm text-muted-foreground leading-relaxed max-w-[68ch]">
                        <DocsInlineText text={description} onNavigate={onNavigate} />
                    </p>
                ) : null}
            </div>

            {children}
        </section>
    );
}
