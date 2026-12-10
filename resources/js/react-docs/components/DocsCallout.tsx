import { CardAlert } from '../../react/components/Card';
import type { DocsCalloutSpec } from '../types';
import { DocsInlineText } from './DocsInlineText';

export function DocsCallout({
    callout,
    onNavigate,
}: {
    callout: DocsCalloutSpec;
    onNavigate?: (url: string) => void;
}) {
    return (
        <CardAlert
            variant={callout.variant ?? 'info'}
            appearance="subtle"
            size="md"
            title={callout.title ?? undefined}
        >
            <DocsInlineText text={callout.body} onNavigate={onNavigate} />
        </CardAlert>
    );
}
