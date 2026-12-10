import { Badge } from '../../react/components/Badge';
import { Button, ButtonGroup } from '../../react/components/Button';
import { cn } from '../../react/lib/cn';
import type { DocsHeroSpec, DocsLocaleOption, LocaleCode } from '../types';
import { DocsInlineText } from './DocsInlineText';

export function DocsHero({
    hero,
    locale,
    locales,
    languageLabel,
    onSwitchLocale,
    onNavigate,
}: {
    hero: DocsHeroSpec;
    locale: LocaleCode;
    locales: DocsLocaleOption[];
    languageLabel: string;
    onSwitchLocale: (code: LocaleCode, url: string) => void;
    onNavigate: (url: string) => void;
}) {
    return (
        <header className="space-y-4 pb-6 border-b border-border/70">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div className="flex flex-wrap items-center gap-2 min-w-0">
                    {hero.badge ? (
                        <Badge variant={hero.badgeVariant ?? 'secondary'} className="rounded-full">
                            {hero.badge}
                        </Badge>
                    ) : null}
                    {hero.secondaryBadge ? (
                        <Badge variant="outline" className="rounded-full font-mono text-[11px]">
                            {hero.secondaryBadge}
                        </Badge>
                    ) : null}
                    {hero.group ? <span className="text-xs text-muted-foreground">{hero.group}</span> : null}
                </div>

                <div className="flex items-center gap-2 shrink-0">
                    <ButtonGroup
                        variant="surface"
                        segmented
                        className="rounded-full text-[11px] font-medium shrink-0"
                        aria-label={languageLabel}
                    >
                        {locales.map((loc) => {
                            const active = locale === loc.code;
                            return (
                                <a
                                    key={loc.code}
                                    href={loc.url}
                                    onClick={(event) => {
                                        if (
                                            !event.metaKey &&
                                            !event.ctrlKey &&
                                            !event.shiftKey &&
                                            !event.altKey
                                        ) {
                                            event.preventDefault();
                                            if (!active) {
                                                onSwitchLocale(loc.code, loc.url);
                                            }
                                        }
                                    }}
                                    aria-current={active ? 'true' : undefined}
                                    className={cn(
                                        'inline-flex items-center justify-center px-2.5 py-0.5 min-h-6 text-[11px] rounded-full transition-colors cursor-pointer',
                                        active
                                            ? 'is-active bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold'
                                            : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50',
                                    )}
                                >
                                    {loc.label}
                                </a>
                            );
                        })}
                    </ButtonGroup>
                </div>
            </div>

            <h1 className="text-3xl sm:text-4xl font-bold tracking-tight text-foreground text-balance">
                {hero.title}
            </h1>

            {hero.description ? (
                <p className="vibe-lead">
                    <DocsInlineText text={hero.description} onNavigate={onNavigate} />
                </p>
            ) : null}

            {hero.actions && hero.actions.length > 0 ? (
                <div className="flex flex-wrap gap-2.5 pt-2">
                    {hero.actions.map((action) => (
                        <Button
                            key={action.label}
                            variant={action.variant}
                            href={action.url}
                            onClick={
                                action.spa
                                    ? (event) => {
                                          if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
                                              event.preventDefault();
                                              onNavigate(action.url);
                                          }
                                      }
                                    : undefined
                            }
                        >
                            {action.label}
                        </Button>
                    ))}
                </div>
            ) : null}
        </header>
    );
}
