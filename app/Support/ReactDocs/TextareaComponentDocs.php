<?php

namespace App\Support\ReactDocs;

final class TextareaComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.textarea.index',
            'groupKey' => 'forms',
            'secondaryBadge' => '<Textarea>',
            'installSlug' => 'textarea',
            'heroPreview' => [
                'titleKey' => 'components.textarea.hero_preview_title',
                'demo' => 'textarea-overview',
                'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function TextareaOverview() {
  return (
    <div className="w-full max-w-md">
      <Textarea
        name="summary"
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
TSX,
            ],
            'usage' => [
                'descKey' => 'components.textarea.usage.desc',
                'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function Example() {
  return <Textarea name="bio" label="Biography" rows={3} />;
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'basic-usage',
                    'titleKey' => 'components.textarea.sections.basic_usage.title',
                    'descKey' => 'components.textarea.sections.basic_usage.desc',
                    'previewTitleKey' => 'components.textarea.sections.basic_usage.preview_title',
                    'demo' => 'textarea-basic',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function BasicTextarea() {
  return <Textarea name="bio" label="Short Biography" placeholder="Tell us a bit about your background and interests..." rows={3} />;
}
TSX,
                ],
                [
                    'id' => 'autoresize',
                    'titleKey' => 'components.textarea.sections.autoresize.title',
                    'descKey' => 'components.textarea.sections.autoresize.desc',
                    'previewTitleKey' => 'components.textarea.sections.autoresize.preview_title',
                    'demo' => 'textarea-autoresize',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function AutoResizeTextarea() {
  return <Textarea name="notes" label="Additional Notes" placeholder="Type your message here, the box height will expand automatically..." autoResize rows={2} />;
}
TSX,
                ],
                [
                    'id' => 'counter',
                    'titleKey' => 'components.textarea.sections.counter.title',
                    'descKey' => 'components.textarea.sections.counter.desc',
                    'previewTitleKey' => 'components.textarea.sections.counter.preview_title',
                    'demo' => 'textarea-counter',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function CharacterCounterTextarea() {
  return <Textarea name="tweet" label="Short Message" placeholder="Write a short description (up to 150 characters)..." maxLength={150} showCount rows={3} />;
}
TSX,
                ],
                [
                    'id' => 'variants',
                    'titleKey' => 'components.textarea.sections.variants.title',
                    'descKey' => 'components.textarea.sections.variants.desc',
                    'previewTitleKey' => 'components.textarea.sections.variants.preview_title',
                    'demo' => 'textarea-variants',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function TextareaVariants() {
  return (
    <div className="space-y-3.5 max-w-md">
      <Textarea variant="primary" label='variant="primary"' />
      <Textarea variant="outline" label='variant="outline"' />
      <Textarea variant="filled" label='variant="filled"' />
      <Textarea variant="flush" label='variant="flush"' />
      <Textarea variant="ghost" label='variant="ghost"' />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'sizes',
                    'titleKey' => 'components.textarea.sections.sizes.title',
                    'descKey' => 'components.textarea.sections.sizes.desc',
                    'previewTitleKey' => 'components.textarea.sections.sizes.preview_title',
                    'demo' => 'textarea-sizes',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function TextareaSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Textarea size="xs" label='size="xs"' />
      <Textarea size="sm" label='size="sm"' />
      <Textarea size="md" label='size="md"' />
      <Textarea size="lg" label='size="lg"' />
      <Textarea size="xl" label='size="xl"' />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'helpers',
                    'titleKey' => 'components.textarea.sections.helpers.title',
                    'descKey' => 'components.textarea.sections.helpers.desc',
                    'previewTitleKey' => 'components.textarea.sections.helpers.preview_title',
                    'demo' => 'textarea-helpers',
                    'code' => <<<'TSX'
import { Textarea } from '@teknovate/vibeui';

export function TextareaHelpers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Textarea label="Required Summary" required info="Visible on public changelog" />
      <Textarea label="Validation Error" defaultValue="Short" error="Minimum 20 characters required." />
      <Textarea label="Read-only Policy" readOnly defaultValue="Read-only legal disclaimer text." />
      <Textarea label="Disabled Textarea" disabled />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-composer',
                    'titleKey' => 'components.textarea.sections.prompt_composer.title',
                    'descKey' => 'components.textarea.sections.prompt_composer.desc',
                    'previewTitleKey' => 'components.textarea.sections.prompt_composer.preview_title',
                    'demo' => 'textarea-prompt-composer',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { TextareaPrompt } from '@teknovate/vibeui';

export function AiChatComposer() {
  const [prompt, setPrompt] = useState('');
  const [files, setFiles] = useState<File[]>([]);

  return (
    <TextareaPrompt
      label="Ask AI Assistant"
      value={prompt}
      onValueChange={setPrompt}
      files={files}
      onFilesChange={setFiles}
      lightbox
      clearOnSubmit
      onSubmitPrompt={async ({ value, files }) => {
        console.log('Submitted:', { value, files });
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-toolbar',
                    'titleKey' => 'components.textarea.sections.prompt_toolbar.title',
                    'descKey' => 'components.textarea.sections.prompt_toolbar.desc',
                    'previewTitleKey' => 'components.textarea.sections.prompt_toolbar.preview_title',
                    'demo' => 'textarea-prompt-toolbar',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Badge, Select, TextareaPrompt } from '@teknovate/vibeui';

export function ComposerToolbarDemo() {
  const [model, setModel] = useState('gpt-4.1');

  return (
    <TextareaPrompt
      previewPosition="bottom"
      showCount
      maxLength={500}
      header={
        <>
          <span>Context: Vibe UI Docs</span>
          <Badge variant="secondary" size="xs">previewPosition="bottom"</Badge>
        </>
      }
      toolbarStart={
        <Select
          size="xs"
          variant="filled"
          wrapperClassName="w-38!"
          value={model}
          onValueChange={(v) => setModel(String(v))}
          options={[
            { value: 'gpt-4.1', label: 'GPT-4.1' },
            { value: 'claude-4', label: 'Claude 4' },
            { value: 'gemini-2.5', label: 'Gemini 2.5 Pro' },
          ]}
        />
      }
    />
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-constraints',
                    'titleKey' => 'components.textarea.sections.prompt_constraints.title',
                    'descKey' => 'components.textarea.sections.prompt_constraints.desc',
                    'previewTitleKey' => 'components.textarea.sections.prompt_constraints.preview_title',
                    'demo' => 'textarea-prompt-constraints',
                    'code' => <<<'TSX'
import { TextareaPrompt } from '@teknovate/vibeui';

export function StreamingConstrainedPrompt({ streaming, onStop }) {
  return (
    <TextareaPrompt
      label="Restricted Prompt Input"
      variant="outline"
      accept="image/*,.pdf"
      maxFiles={3}
      maxSize="2MB"
      filesName="attachments"
      previewPosition="bottom"
      loading={streaming}
      stopLabel="Stop Generation"
      onStop={onStop}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-mentions',
                    'titleKey' => 'components.textarea.sections.prompt_mentions.title',
                    'descKey' => 'components.textarea.sections.prompt_mentions.desc',
                    'previewTitleKey' => 'components.textarea.sections.prompt_mentions.preview_title',
                    'demo' => 'textarea-prompt-mentions',
                    'code' => <<<'TSX'
<TextareaPrompt
  loadingMode="spinner"
  mentionTriggers={['@', '/', '#']}
  suggestions={['Cek stok Matcha Latte', 'Ringkasan omzet minggu ini']}
  mentions={[
    {
      id: 'matcha',
      label: 'Matcha Latte',
      subtitle: 'Signature Drinks',
      category: 'Menu',
      trigger: '@',
      children: [
        { id: 'matcha-oat', label: 'Oat Milk (Large)', subtitle: 'Rp 36.000' },
        { id: 'matcha-regular', label: 'Regular Ice', subtitle: 'Rp 32.000' },
      ],
    },
    { id: 'croissant', label: 'Butter Croissant', subtitle: 'Artisan Bakery', category: 'Menu', trigger: '@' },
    { id: 'stock', label: 'stock-report', subtitle: 'Check low stock items', category: 'Command', trigger: '/' },
    { id: 'vip', label: 'meja-vip', subtitle: 'VIP floor tables', category: 'Tag', trigger: '#' },
  ]}
  onSubmitPrompt={({ value, files, mentions }) => console.log({ value, files, mentions })}
/>
TSX,
                ],
                [
                    'id' => 'form-test',
                    'titleKey' => 'components.textarea.sections.form_test.title',
                    'descKey' => 'components.textarea.sections.form_test.desc',
                    'previewTitleKey' => 'components.textarea.sections.form_test.preview_title',
                    'demo' => 'textarea-form-test',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Textarea, TextareaPrompt, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function FeedbackPromptForm() {
  const toast = useVibeToast();
  const [summary, setSummary] = useState('');
  const [notes, setNotes] = useState('');

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Submitted feedback'); }}>
      <Textarea name="feedback_summary" label="Feedback Summary" rows={2} required value={summary} onChange={(e) => setSummary(e.currentTarget.value)} />
      <Textarea name="detailed_notes" label="Detailed Notes" autoResize showCount maxLength={300} value={notes} onChange={(e) => setNotes(e.currentTarget.value)} />
      <TextareaPrompt name="ai_prompt" filesName="attachments" label="Prompt &amp; Attachments" enterToSubmit={false} showSubmitButton={false} />
      <FormActions>
        <Button type="submit" variant="primary" className="w-full">Submit Form &amp; Inspect Payload</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                ],
            ],
            'props' => [
                ['id', 'string', 'React.useId()', 'components.textarea.props.id'],
                ['name', 'string', '—', 'components.textarea.props.name'],
                ['autoResize', 'boolean', 'false', 'components.textarea.props.autoResize'],
                ['showCount', 'boolean', 'false', 'components.textarea.props.showCount'],
                ['maxLength', 'number', '—', 'components.textarea.props.maxLength'],
                ['rows', 'number', '3', 'components.textarea.props.rows'],
                ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.textarea.props.variant'],
                ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.textarea.props.size'],
                ['label', 'ReactNode', '—', 'components.textarea.props.label'],
                ['description', 'ReactNode', '—', 'components.textarea.props.description'],
                ['info', 'ReactNode', '—', 'components.textarea.props.info'],
                ['error', 'string | boolean | null', 'null', 'components.textarea.props.error'],
                ['errorName', 'string', '—', 'components.textarea.props.errorName'],
                ['required', 'boolean', 'false', 'components.textarea.props.required'],
                ['disabled', 'boolean', 'false', 'components.textarea.props.disabled'],
                ['readOnly', 'boolean', 'false', 'components.textarea.props.readOnly'],
                ['wrapperClassName', 'string', '—', 'components.textarea.props.wrapperClassName'],
                ['className', 'string', '—', 'components.textarea.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'textarea-prompt-props',
                    'titleKey' => 'components.textarea.propGroups.prompt.title',
                    'descKey' => 'components.textarea.propGroups.prompt.desc',
                    'items' => [
                        ['id', 'string', 'React.useId()', 'components.textarea.propGroups.prompt.items.id'],
                        ['name', 'string', '—', 'components.textarea.propGroups.prompt.items.name'],
                        ['label', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.label'],
                        ['description', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.description'],
                        ['info', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.info'],
                        ['error', 'string | boolean | null', 'null', 'components.textarea.propGroups.prompt.items.error'],
                        ['errorName', 'string', '—', 'components.textarea.propGroups.prompt.items.errorName'],
                        ['value', 'string', '—', 'components.textarea.propGroups.prompt.items.value'],
                        ['defaultValue', 'string', "''", 'components.textarea.propGroups.prompt.items.defaultValue'],
                        ['onValueChange', '(value: string) => void', '—', 'components.textarea.propGroups.prompt.items.onValueChange'],
                        ['files', 'File[]', '—', 'components.textarea.propGroups.prompt.items.files'],
                        ['onFilesChange', '(files: File[]) => void', '—', 'components.textarea.propGroups.prompt.items.onFilesChange'],
                        ['filesName', 'string', '—', 'components.textarea.propGroups.prompt.items.filesName'],
                        ['header', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.header'],
                        ['toolbarStart', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.toolbarStart'],
                        ['toolbarEnd', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.toolbarEnd'],
                        ['submitButton', 'ReactNode', '—', 'components.textarea.propGroups.prompt.items.submitButton'],
                        ['onSubmitPrompt', '(payload: { value: string; files: File[]; mentions: TextareaPromptMentionItem[] }) => void | Promise<void>', '—', 'components.textarea.propGroups.prompt.items.onSubmitPrompt'],
                        ['onStop', '() => void', '—', 'components.textarea.propGroups.prompt.items.onStop'],
                        ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.textarea.propGroups.prompt.items.size'],
                        ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'transparent' | 'glass' | 'minimal'", "'primary'", 'components.textarea.propGroups.prompt.items.variant'],
                        ['loadingMode', "'stop' | 'spinner'", "'stop'", 'components.textarea.propGroups.prompt.items.loadingMode'],
                        ['hasContext', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.hasContext'],
                        ['canSubmitWhenEmpty', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.canSubmitWhenEmpty'],
                        ['suggestions', 'Array<string | TextareaPromptSuggestion> | ReactNode', '—', 'components.textarea.propGroups.prompt.items.suggestions'],
                        ['mentions', 'boolean | TextareaPromptMentionItem[]', 'false', 'components.textarea.propGroups.prompt.items.mentions'],
                        ['mentionTriggers', 'string[]', "['@']", 'components.textarea.propGroups.prompt.items.mentionTriggers'],
                        ['rows', 'number', '2', 'components.textarea.propGroups.prompt.items.rows'],
                        ['maxHeight', 'string', "'12rem'", 'components.textarea.propGroups.prompt.items.maxHeight'],
                        ['showCount', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.showCount'],
                        ['maxLength', 'number', '—', 'components.textarea.propGroups.prompt.items.maxLength'],
                        ['accept', 'string', '—', 'components.textarea.propGroups.prompt.items.accept'],
                        ['multiple', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.multiple'],
                        ['maxFiles', 'number', '10', 'components.textarea.propGroups.prompt.items.maxFiles'],
                        ['maxSize', 'number | string', "'10MB'", 'components.textarea.propGroups.prompt.items.maxSize'],
                        ['allowPaste', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.allowPaste'],
                        ['allowDrop', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.allowDrop'],
                        ['dropLabel', 'string', "'Drop files here'", 'components.textarea.propGroups.prompt.items.dropLabel'],
                        ['preview', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.preview'],
                        ['previewPosition', "'top' | 'bottom'", "'top'", 'components.textarea.propGroups.prompt.items.previewPosition'],
                        ['lightbox', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.lightbox'],
                        ['showAttachButton', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showAttachButton'],
                        ['attachLabel', 'string', '—', 'components.textarea.propGroups.prompt.items.attachLabel'],
                        ['showPasteHint', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showPasteHint'],
                        ['enterToSubmit', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.enterToSubmit'],
                        ['showSubmitButton', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showSubmitButton'],
                        ['submitLabel', 'string', '—', 'components.textarea.propGroups.prompt.items.submitLabel'],
                        ['stopLabel', 'string', '—', 'components.textarea.propGroups.prompt.items.stopLabel'],
                        ['loading', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.loading'],
                        ['clearOnSubmit', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.clearOnSubmit'],
                        ['locale', "'en' | 'id'", 'auto', 'components.textarea.propGroups.prompt.items.locale'],
                        ['textareaClassName', 'string', '—', 'components.textarea.propGroups.prompt.items.textareaClassName'],
                    ],
                ],
            ],
        ];
    }
}
