import * as React from 'react';
import { Modal } from './Modal';
import { Button } from './Button';
import { formatShortcutKeys, useVibeShortcut } from '../hooks/useVibeShortcut';
import { cn } from '../lib/cn';

export interface ShortcutItem {
    id: string;
    label: string;
    combo: string;
    group?: string;
}

export interface ShortcutModalProps {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    shortcuts: ShortcutItem[];
    toggleCombo?: string;
    title?: string;
    description?: string;
    onChangeCombo?: (id: string, nextCombo: string) => void;
    onResetDefaults?: () => void;
}

export function ShortcutModal({
    open: controlledOpen,
    onOpenChange,
    shortcuts,
    toggleCombo = 'F1',
    title = 'Keyboard Shortcuts',
    description = 'Speed up your workflow using keyboard shortcuts. Click Record to customize any binding.',
    onChangeCombo,
    onResetDefaults,
}: ShortcutModalProps) {
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(false);
    const [recordingId, setRecordingId] = React.useState<string | null>(null);
    const isControlled = controlledOpen !== undefined;
    const isOpen = isControlled ? controlledOpen : uncontrolledOpen;

    const setOpen = React.useCallback(
        (next: boolean) => {
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
            if (!next) setRecordingId(null);
        },
        [isControlled, onOpenChange],
    );

    useVibeShortcut(
        [
            {
                id: 'vibe-shortcut-modal-toggle',
                keys: toggleCombo,
                triggerInInputs: true,
                action: () => setOpen(!isOpen),
            },
        ],
        true,
    );

    React.useEffect(() => {
        if (!recordingId) return;

        const handleCapture = (event: KeyboardEvent) => {
            event.preventDefault();
            event.stopPropagation();

            if (event.key === 'Escape') {
                setRecordingId(null);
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

            onChangeCombo?.(recordingId, parts.join('+'));
            setRecordingId(null);
        };

        window.addEventListener('keydown', handleCapture, { capture: true });
        return () => window.removeEventListener('keydown', handleCapture, { capture: true });
    }, [recordingId, onChangeCombo]);

    return (
        <Modal
            open={isOpen}
            onOpenChange={setOpen}
            size="lg"
            title={title}
            description={description}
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
            <div className="divide-y divide-border/70 border border-border rounded-xl overflow-hidden">
                {shortcuts.map((item) => {
                    const isRecording = recordingId === item.id;
                    const keys = formatShortcutKeys(item.combo);
                    return (
                        <div
                            key={item.id}
                            className="flex items-center justify-between gap-4 px-3.5 py-2.5 bg-card/60 hover:bg-muted/40 transition-colors"
                        >
                            <div className="min-w-0">
                                <div className="text-sm font-medium text-foreground">{item.label}</div>
                                {item.group ? <div className="text-[11px] text-muted-foreground">{item.group}</div> : null}
                            </div>
                            <div className="flex items-center gap-2 shrink-0">
                                {onChangeCombo ? (
                                    <Button
                                        type="button"
                                        variant={isRecording ? 'primary' : 'ghost'}
                                        size="xs"
                                        onClick={() => setRecordingId(isRecording ? null : item.id)}
                                    >
                                        {isRecording ? 'Press keys...' : 'Record'}
                                    </Button>
                                ) : null}
                                <div className="flex items-center gap-1">
                                    {keys.map((k, idx) => (
                                        <kbd
                                            key={`${item.id}-${idx}`}
                                            className={cn(
                                                'vibe-kbd inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-md border border-border bg-muted text-[11px] font-mono font-semibold text-foreground shadow-2xs',
                                                isRecording && 'border-primary text-primary',
                                            )}
                                        >
                                            {k}
                                        </kbd>
                                    ))}
                                </div>
                            </div>
                        </div>
                    );
                })}
            </div>
        </Modal>
    );
}
