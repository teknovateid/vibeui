import * as React from 'react';
import { Modal } from './Modal';
import { Button } from './Button';
import { formatShortcutKeys, useVibeShortcut } from '../hooks/useVibeShortcut';
import { cn } from '../lib/cn';

export interface ShortcutItem {
    id: string;
    label: string;
    description?: string;
    combo: string;
    altCombo?: string | string[];
    group?: string;
    available?: boolean;
    onRun?: () => void;
}

export interface ShortcutModalProps {
    id?: string;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    shortcuts: ShortcutItem[];
    toggleCombo?: string;
    altToggleCombo?: string | string[] | false;
    title?: string;
    description?: string;
    className?: string;
    onChangeCombo?: (id: string, nextCombo: string) => void;
    onResetDefaults?: () => void;
}

export const ShortcutModal = React.forwardRef<HTMLDialogElement, ShortcutModalProps>(function ShortcutModal(
    {
        id = 'shortcut-list-modal',
        open: controlledOpen,
        onOpenChange,
        shortcuts,
        toggleCombo = 'F1',
        altToggleCombo = '?',
        title = 'Keyboard Shortcuts',
        description = 'Speed up your workflow using keyboard shortcuts. Click Record to customize any binding.',
        className,
        onChangeCombo,
        onResetDefaults,
    },
    ref,
) {
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(false);
    const [recordingId, setRecordingId] = React.useState<string | null>(null);
    const [recordingStatus, setRecordingStatus] = React.useState('');
    const isControlled = controlledOpen !== undefined;
    const isOpen = isControlled ? controlledOpen : uncontrolledOpen;

    const setOpen = React.useCallback(
        (next: boolean) => {
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
            if (!next) {
                setRecordingId(null);
                setRecordingStatus('');
            }
        },
        [isControlled, onOpenChange],
    );

    const toggleAltKeys = React.useMemo(() => {
        if (altToggleCombo === false) return [];
        return Array.isArray(altToggleCombo) ? altToggleCombo : [altToggleCombo];
    }, [altToggleCombo]);

    useVibeShortcut(
        [
            {
                id: 'vibe-shortcut-modal-toggle',
                keys: toggleCombo,
                altKeys: toggleAltKeys,
                triggerInInputs: (_, idx) => idx === 0,
                allowInModal: true,
                action: () => setOpen(!isOpen),
            },
        ],
        !recordingId,
    );

    React.useEffect(() => {
        if (!recordingId) return;

        const handleCapture = (event: KeyboardEvent) => {
            event.preventDefault();
            event.stopPropagation();

            if (event.key === 'Escape') {
                setRecordingId(null);
                setRecordingStatus('Shortcut recording cancelled.');
                return;
            }

            if (['Control', 'Meta', 'Alt', 'Shift'].includes(event.key)) {
                return;
            }

            const parts: string[] = [];
            if (event.ctrlKey || event.metaKey) parts.push('mod');
            if (event.altKey) parts.push('alt');
            if (event.shiftKey) parts.push('shift');
            const normalizedKey = event.key === ' ' ? 'Space' : event.key.length === 1 ? event.key.toUpperCase() : event.key;
            parts.push(normalizedKey);

            const nextCombo = parts.join('+');
            onChangeCombo?.(recordingId, nextCombo);
            setRecordingId(null);
            setRecordingStatus(`Shortcut updated to ${nextCombo}.`);
        };

        window.addEventListener('keydown', handleCapture, { capture: true });
        return () => window.removeEventListener('keydown', handleCapture, { capture: true });
    }, [recordingId, onChangeCombo]);

    const handleToggleRecord = React.useCallback(
        (itemId: string) => {
            if (recordingId === itemId) {
                setRecordingId(null);
                setRecordingStatus('Shortcut recording cancelled.');
            } else {
                setRecordingId(itemId);
                setRecordingStatus('Press any key combination to assign shortcut, or Escape to cancel.');
            }
        },
        [recordingId],
    );

    return (
        <Modal
            ref={ref}
            id={id}
            open={isOpen}
            onOpenChange={setOpen}
            size="2xl"
            title={title}
            description={description}
            className={className}
            footer={
                <div className="flex w-full items-center justify-between gap-2">
                    <div>
                        {onResetDefaults ? (
                            <Button variant="ghost" size="sm" onClick={onResetDefaults}>
                                Reset defaults
                            </Button>
                        ) : null}
                    </div>
                    <Button variant="secondary" size="sm" onClick={() => setOpen(false)}>
                        Close
                    </Button>
                </div>
            }
        >
            <div role="status" aria-live="polite" className="sr-only">
                {recordingStatus}
            </div>
            <ShortcutGroupList
                open={isOpen}
                shortcuts={shortcuts}
                recordingId={recordingId}
                onToggleRecord={handleToggleRecord}
                onRequestClose={() => setOpen(false)}
                canRecord={Boolean(onChangeCombo)}
            />
        </Modal>
    );
});

ShortcutModal.displayName = 'ShortcutModal';

function ShortcutGroupList({
    open,
    shortcuts,
    recordingId,
    onToggleRecord,
    onRequestClose,
    canRecord,
}: {
    open: boolean;
    shortcuts: ShortcutItem[];
    recordingId: string | null;
    onToggleRecord: (id: string) => void;
    onRequestClose: () => void;
    canRecord: boolean;
}) {
    const [search, setSearch] = React.useState('');

    React.useEffect(() => {
        if (!open) setSearch('');
    }, [open]);

    const filtered = shortcuts.filter((item) => {
        const q = search.trim().toLowerCase();
        if (!q) return true;
        const altStr = Array.isArray(item.altCombo) ? item.altCombo.join('+') : (item.altCombo ?? '');
        return (
            item.label.toLowerCase().includes(q) ||
            (item.description ?? '').toLowerCase().includes(q) ||
            item.combo.toLowerCase().includes(q) ||
            altStr.toLowerCase().includes(q) ||
            (item.group ?? 'General').toLowerCase().includes(q)
        );
    });

    const grouped = new Map<string, ShortcutItem[]>();
    for (const item of filtered) {
        const groupName = item.group || 'General';
        const list = grouped.get(groupName) ?? [];
        list.push(item);
        grouped.set(groupName, list);
    }

    return (
        <div className="space-y-4">
            <div className="relative">
                <input
                    type="search"
                    autoFocus
                    value={search}
                    onChange={(e) => setSearch(e.target.value)}
                    placeholder="Filter shortcuts..."
                    aria-label="Filter shortcuts"
                    className="h-9 w-full rounded-lg border border-input bg-background px-3 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-primary"
                />
            </div>

            {grouped.size === 0 ? (
                <div className="rounded-xl border border-dashed border-border py-8 text-center text-xs text-muted-foreground">
                    No shortcuts match &ldquo;{search}&rdquo;.
                </div>
            ) : (
                <div className="space-y-4">
                    {Array.from(grouped.entries()).map(([groupName, groupItems]) => (
                        <section key={groupName} className="space-y-2">
                            <div className="flex items-center justify-between gap-2 px-1">
                                <h4 className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                    {groupName}
                                </h4>
                                <span className="inline-flex items-center rounded-md bg-muted px-1.5 py-0.5 text-[11px] font-mono text-muted-foreground">
                                    {groupItems.length}
                                </span>
                            </div>
                            <div className="vibe-shortcut-list divide-y divide-border/70 rounded-lg border border-border/80 bg-background/50 overflow-hidden">
                                {groupItems.map((item) => {
                                    const isRecording = recordingId === item.id;
                                    const keys = formatShortcutKeys(item.combo);
                                    const altKeys = item.altCombo ? formatShortcutKeys(item.altCombo) : [];
                                    const isUnavailable = item.available === false;
                                    return (
                                        <div
                                            key={item.id}
                                            className="flex items-center justify-between gap-3 px-3.5 py-2.5 text-sm hover:bg-muted/40 transition-colors"
                                        >
                                            <div className="min-w-0 flex-1">
                                                <div className="flex items-center gap-2">
                                                    <span className="font-medium text-foreground truncate">{item.label}</span>
                                                    {isUnavailable ? (
                                                        <span className="vibe-shortcut-badge text-[10px] px-1.5 py-0.5 rounded bg-muted text-muted-foreground">
                                                            Unavailable
                                                        </span>
                                                    ) : null}
                                                </div>
                                                {item.description ? (
                                                    <p className="text-xs text-muted-foreground truncate mt-0.5">
                                                        {item.description}
                                                    </p>
                                                ) : null}
                                            </div>
                                            <div className="flex items-center gap-2 shrink-0">
                                                {canRecord ? (
                                                    <Button
                                                        type="button"
                                                        variant={isRecording ? 'primary' : 'ghost'}
                                                        size="xs"
                                                        onClick={() => onToggleRecord(item.id)}
                                                    >
                                                        {isRecording ? 'Press keys...' : 'Record'}
                                                    </Button>
                                                ) : null}
                                                <span className="inline-flex items-center gap-1">
                                                    {keys.map((k, idx) => (
                                                        <kbd
                                                            key={`${item.id}-${idx}`}
                                                            className={cn(
                                                                'vibe-kbd',
                                                                isRecording && 'border-primary text-primary',
                                                            )}
                                                        >
                                                            {k}
                                                        </kbd>
                                                    ))}
                                                </span>
                                                {altKeys.length > 0 ? (
                                                    <>
                                                        <span className="text-xs text-muted-foreground">/</span>
                                                        <span className="inline-flex items-center gap-1">
                                                            {altKeys.map((k, idx) => (
                                                                <kbd key={`${item.id}-alt-${idx}`} className="vibe-kbd">
                                                                    {k}
                                                                </kbd>
                                                            ))}
                                                        </span>
                                                    </>
                                                ) : null}
                                                {item.onRun && !isUnavailable ? (
                                                    <Button
                                                        type="button"
                                                        variant="secondary"
                                                        size="xs"
                                                        className="vibe-shortcut-run ml-1"
                                                        onClick={() => {
                                                            onRequestClose();
                                                            item.onRun?.();
                                                        }}
                                                    >
                                                        Run
                                                    </Button>
                                                ) : null}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </section>
                    ))}
                </div>
            )}
        </div>
    );
}
