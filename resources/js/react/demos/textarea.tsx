import * as React from 'react';
import {
    Badge,
    Button,
    FormActions,
    Textarea,
    TextareaPrompt,
    VibeForm,
    useVibeToast,
} from '../index';
import { INPUT_SIZES, INPUT_VARIANTS } from './inputs';

export function TextareaOverviewDemo() {
    const [bio, setBio] = React.useState('Building reactive Inertia v3 interfaces powered by Rust + Axum.');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Textarea
                label="Release Notes (Auto-Resize)"
                autoResize
                showCount
                maxLength={180}
                value={bio}
                onChange={(e) => setBio(e.currentTarget.value)}
                description="Uses CSS field-sizing: content with scrollHeight fallback."
            />
            <Textarea
                label="Error Feedback"
                rows={3}
                defaultValue="Too short"
                error="Summary must contain at least 20 characters."
            />
        </div>
    );
}

export function TextareaVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <Textarea key={v} variant={v} rows={2} label={`variant="${v}"`} placeholder={`${v} textarea...`} />
            ))}
        </div>
    );
}

export function TextareaSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <Textarea key={sz} size={sz} rows={2} label={`size="${sz}"`} placeholder={`Textarea size ${sz}`} />
            ))}
        </div>
    );
}

export function TextareaAutoResizeCounterDemo() {
    const [summary, setSummary] = React.useState('Line 1: Progressive field-sizing keeps multi-line content legible.\nLine 2: Type additional lines below.');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Textarea
                label="Auto-Growing Field"
                autoResize
                rows={2}
                value={summary}
                onChange={(e) => setSummary(e.currentTarget.value)}
                description="Grows automatically as content wraps or newlines are added."
            />
            <Textarea
                label="Live Character Quota"
                showCount
                maxLength={160}
                rows={3}
                defaultValue="Concise changelog entry displayed publicly on release notes."
                description="Tracks character count live beside label."
            />
        </div>
    );
}

export function TextareaHelpersDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Textarea label="Required Summary" required info="Visible on public changelog" placeholder="Write summary..." />
            <Textarea label="Validation Error" defaultValue="Too short" error="Minimum 20 characters required." />
            <Textarea label="Read-only Policy" readOnly defaultValue="Read-only legal disclaimer text." />
            <Textarea label="Disabled Textarea" disabled placeholder="Disabled state" />
        </div>
    );
}

export function TextareaPromptComposerDemo() {
    const toast = useVibeToast();
    const [prompt, setPrompt] = React.useState('');
    const [attached, setAttached] = React.useState<File[]>([]);
    const [lastSubmitted, setLastSubmitted] = React.useState<string | null>(null);

    return (
        <div className="w-full max-w-2xl space-y-3">
            <TextareaPrompt
                label="Ask AI Assistant"
                placeholder="Ask anything, paste a screenshot (Ctrl/Cmd+V), or drag files here..."
                info="Click attached image thumbnails to zoom inside Top-Layer lightbox, or press Shift+Enter for newline."
                value={prompt}
                onValueChange={setPrompt}
                files={attached}
                onFilesChange={setAttached}
                lightbox
                clearOnSubmit
                showCount
                maxLength={1000}
                onSubmitPrompt={({ value, files }) => {
                    const summary = `Dispatched (${value.length} chars, ${files.length} file(s))`;
                    setLastSubmitted(summary);
                    toast.success(summary);
                }}
            />
            {lastSubmitted ? (
                <Badge variant="success" size="xs">{lastSubmitted}</Badge>
            ) : null}
        </div>
    );
}

export function TextareaPromptConstraintsDemo() {
    const toast = useVibeToast();
    const [streaming, setStreaming] = React.useState(false);

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs text-muted-foreground">
                    Enforces <code className="font-mono">accept=&quot;image/*,.pdf&quot;</code>, <code className="font-mono">maxFiles=&#123;3&#125;</code>, <code className="font-mono">maxSize=&quot;2MB&quot;</code> &amp; streaming Stop mode.
                </span>
                <Button size="xs" variant="secondary" onClick={() => setStreaming((s) => !s)}>
                    {streaming ? 'Idle State' : 'Simulate Streaming'}
                </Button>
            </div>
            <TextareaPrompt
                label="Restricted Multimodal Prompt"
                variant="outline"
                accept="image/*,.pdf"
                maxFiles={3}
                maxSize="2MB"
                filesName="attachments"
                previewPosition="bottom"
                loading={streaming}
                stopLabel="Stop Generation"
                onStop={() => {
                    setStreaming(false);
                    toast.info('Generation stopped by user.');
                }}
                onSubmitPrompt={({ value }) => {
                    if (!value.trim()) return;
                    setStreaming(true);
                }}
            />
        </div>
    );
}

export function TextareaFormTestDemo() {
    const toast = useVibeToast();
    const [notes, setNotes] = React.useState('Investigating latency spike on us-east edge worker.');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <VibeForm
            onSubmit={(e) => {
                e.preventDefault();
                setPayload(JSON.stringify({ notes, length: notes.length }, null, 2));
                toast.success('Incident notes captured.');
            }}
            className="w-full max-w-lg space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <Textarea
                name="notes"
                label="Incident Description"
                autoResize
                showCount
                maxLength={240}
                value={notes}
                onChange={(e) => setNotes(e.currentTarget.value)}
            />
            {payload ? (
                <pre className="rounded-lg border border-border bg-muted/40 p-3 text-xs font-mono overflow-x-auto">{payload}</pre>
            ) : null}
            <FormActions>
                <Button type="submit" variant="primary" size="sm">Submit Incident</Button>
            </FormActions>
        </VibeForm>
    );
}
