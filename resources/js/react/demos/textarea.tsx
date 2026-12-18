import * as React from 'react';
import {
    Badge,
    Button,
    FormActions,
    Select,
    Textarea,
    TextareaPrompt,
    VibeForm,
    useVibeToast,
} from '../index';
import { INPUT_SIZES } from './inputs';

export function TextareaOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <Textarea
                name="hero_summary"
                label="Project Summary"
                placeholder="Describe goals, milestones, and deliverables..."
                info="Expands smoothly as content grows."
                autoResize
                showCount
                maxLength={240}
                rows={3}
            />
        </div>
    );
}

export function TextareaBasicUsageDemo() {
    return (
        <div className="w-full max-w-md">
            <Textarea
                name="bio"
                label="Short Biography"
                placeholder="Tell us a bit about your background and interests..."
                rows={3}
            />
        </div>
    );
}

export function TextareaAutoResizeDemo() {
    return (
        <div className="w-full max-w-md">
            <Textarea
                name="notes"
                label="Additional Notes"
                placeholder="Type your message here, the box height will expand automatically..."
                autoResize
                rows={2}
            />
        </div>
    );
}

export function TextareaCounterDemo() {
    return (
        <div className="w-full max-w-md">
            <Textarea
                name="tweet"
                label="Short Message"
                placeholder="Write a short description (up to 150 characters)..."
                maxLength={150}
                showCount
                rows={3}
            />
        </div>
    );
}

export function TextareaVariantsDemo() {
    return (
        <div className="w-full max-w-md space-y-3.5">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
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
                info="Click an image thumbnail to open the lightbox preview, or press Shift+Enter for a new line."
                value={prompt}
                onValueChange={setPrompt}
                files={attached}
                onFilesChange={setAttached}
                lightbox
                clearOnSubmit
                onSubmitPrompt={({ value, files }) => {
                    const summary = `Message (${value.length} chars) with ${files.length} attached file(s).`;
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

export function TextareaPromptToolbarDemo() {
    const toast = useVibeToast();
    const [model, setModel] = React.useState('gpt-4.1');

    return (
        <div className="w-full max-w-2xl">
            <TextareaPrompt
                name="custom_prompt"
                previewPosition="bottom"
                showCount
                maxLength={500}
                placeholder="Write a prompt with custom model toolbar..."
                header={
                    <>
                        <span className="font-medium text-muted-foreground">Context: Vibe UI Docs</span>
                        <Badge variant="secondary" size="xs" className="font-mono">
                            previewPosition=&quot;bottom&quot;
                        </Badge>
                    </>
                }
                toolbarStart={
                    <Select
                        name="demo_ai_model"
                        size="xs"
                        variant="filled"
                        wrapperClassName="w-38!"
                        value={model}
                        onValueChange={(v) => setModel(String(v ?? 'gpt-4.1'))}
                        options={[
                            { value: 'gpt-4.1', label: 'GPT-4.1' },
                            { value: 'claude-4', label: 'Claude 4' },
                            { value: 'gemini-2.5', label: 'Gemini 2.5 Pro' },
                        ]}
                    />
                }
                onSubmitPrompt={({ value, files }) => {
                    toast.success(`[${model}] Message (${value.length} chars, ${files.length} files)`);
                }}
            />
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
                <Button variant="secondary" onClick={() => setStreaming((s) => !s)}>
                    {streaming ? 'Idle State' : 'Simulate Streaming'}
                </Button>
            </div>
            <TextareaPrompt
                label="Restricted Prompt Input"
                placeholder="Only image/* or .pdf files up to 2MB (max 3 files)..."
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

export function TextareaPromptMentionsDemo() {
    const toast = useVibeToast();
    const [prompt, setPrompt] = React.useState('');

    return (
        <div className="w-full max-w-2xl">
            <TextareaPrompt
                name="demo_react_mentions_prompt"
                label="Prompt with @Mentions, /Commands & #Tags"
                placeholder="Ketik @ menu, / command, atau # tag (gunakan ↑↓, Enter, Esc)..."
                loadingMode="spinner"
                mentionTriggers={['@', '/', '#']}
                suggestions={['Cek stok Matcha Latte', 'Ringkasan omzet minggu ini', 'Cari menu terlaris']}
                mentions={[
                    {
                        id: 'matcha',
                        label: 'Uji Matcha Latte',
                        subtitle: 'Signature Drinks',
                        category: 'Produk',
                        trigger: '@',
                        children: [
                            { id: 'matcha-oat', label: 'Oat Milk (Large)', subtitle: 'Rp 36.000' },
                            { id: 'matcha-regular', label: 'Regular Ice', subtitle: 'Rp 32.000' },
                        ],
                    },
                    { id: 'croissant', label: 'Butter Croissant', subtitle: 'Artisan Bakery', category: 'Produk', trigger: '@' },
                    { id: 'cmd-stock', label: 'stock-report', subtitle: 'Cek stok menipis', category: 'Command', trigger: '/' },
                    { id: 'tag-vip', label: 'meja-vip', subtitle: 'Pesanan VIP', category: 'Tag', trigger: '#' },
                ]}
                value={prompt}
                onValueChange={setPrompt}
                clearOnSubmit
                onSubmitPrompt={({ value, files, mentions }) => {
                    toast.success(`Sent "${value}" with ${mentions.length} tag(s) & ${files.length} file(s)`);
                }}
            />
        </div>
    );
}

export function TextareaFormTestDemo() {
    const toast = useVibeToast();
    const [summary, setSummary] = React.useState('');
    const [notes, setNotes] = React.useState('');
    const [prompt, setPrompt] = React.useState('');
    const [files, setFiles] = React.useState<File[]>([]);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <VibeForm
            onSubmit={(e) => {
                e.preventDefault();
                setPayload(
                    JSON.stringify(
                        {
                            feedback_summary: summary,
                            detailed_notes: notes,
                            ai_prompt: prompt,
                            attachments: files.map((f) => f.name),
                        },
                        null,
                        2,
                    ),
                );
                toast.success('Feedback and prompt attachments captured.');
            }}
            className="w-full max-w-lg mx-auto space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div>
                <p className="text-sm sm:text-base font-semibold text-foreground">User Feedback &amp; AI Prompt Multipart Form</p>
                <p className="text-xs text-muted-foreground mt-0.5">
                    Paste an image or attach files in the prompt box below and submit to inspect the multipart payload.
                </p>
            </div>
            <Textarea
                name="feedback_summary"
                label="Feedback Summary"
                placeholder="Write a summary of your experience here..."
                rows={2}
                required
                value={summary}
                onChange={(e) => setSummary(e.currentTarget.value)}
            />
            <Textarea
                name="detailed_notes"
                label="Detailed Notes (Auto-Resize & Counter)"
                placeholder="Type longer notes, textarea height will adjust automatically..."
                autoResize
                showCount
                maxLength={300}
                rows={3}
                value={notes}
                onChange={(e) => setNotes(e.currentTarget.value)}
            />
            <TextareaPrompt
                name="ai_prompt"
                filesName="attachments"
                label="Prompt & Clipboard File Attachments"
                placeholder="Write a prompt and paste a screenshot (Ctrl/Cmd+V) or attach files..."
                enterToSubmit={false}
                showSubmitButton={false}
                value={prompt}
                onValueChange={setPrompt}
                files={files}
                onFilesChange={setFiles}
            />
            {payload ? (
                <pre className="rounded-lg border border-border bg-muted/40 p-3 text-xs font-mono overflow-x-auto">{payload}</pre>
            ) : null}
            <FormActions>
                <Button type="submit" variant="primary" className="w-full">
                    Submit Form &amp; Inspect Payload
                </Button>
            </FormActions>
        </VibeForm>
    );
}
