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
                'demo' => 'textarea-overview',
                'code' => <<<'TSX'
import { useState } from 'react';
import { Textarea } from 'vibeui';

export function TextareaOverview() {
  const [notes, setNotes] = useState('Building reactive Inertia v3 interfaces powered by Rust + Axum.');
  return (
    <Textarea
      label="Release Notes"
      autoResize
      showCount
      maxLength={180}
      value={notes}
      onChange={(e) => setNotes(e.currentTarget.value)}
    />
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.textarea.usage.desc',
                'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function Example() {
  return <Textarea label="Notes" placeholder="Describe the change..." autoResize />;
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'variants',
                    'titleKey' => 'components.textarea.sections.variants.title',
                    'descKey' => 'components.textarea.sections.variants.desc',
                    'demo' => 'textarea-variants',
                    'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function TextareaVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <Textarea variant="default" label="Default" placeholder="Enter release notes" />
      <Textarea variant="primary" label="Primary" placeholder="Enter release notes" />
      <Textarea variant="filled" label="Filled" placeholder="Enter release notes" />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'sizes',
                    'titleKey' => 'components.textarea.sections.sizes.title',
                    'descKey' => 'components.textarea.sections.sizes.desc',
                    'demo' => 'textarea-sizes',
                    'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function TextareaSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Textarea size="xs" label="xs" />
      <Textarea size="md" label="md" />
      <Textarea size="xl" label="xl" />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'autoresize-counter',
                    'titleKey' => 'components.textarea.sections.autoresize_counter.title',
                    'descKey' => 'components.textarea.sections.autoresize_counter.desc',
                    'demo' => 'textarea-autoresize-counter',
                    'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function AutoResizeAndCounter() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Textarea label="Auto-Growing Field" autoResize rows={2} />
      <Textarea label="Live Character Quota" showCount maxLength={160} rows={3} />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'helpers',
                    'titleKey' => 'components.textarea.sections.helpers.title',
                    'descKey' => 'components.textarea.sections.helpers.desc',
                    'demo' => 'textarea-helpers',
                    'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function TextareaHelpers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Textarea label="Required Summary" required info="Visible on public changelog" />
      <Textarea label="Validation Error" defaultValue="Short" error="Minimum 20 characters required." />
      <Textarea label="Read-only Policy" readOnly defaultValue="Read-only legal disclaimer text." />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-composer',
                    'titleKey' => 'components.textarea.sections.prompt_composer.title',
                    'descKey' => 'components.textarea.sections.prompt_composer.desc',
                    'demo' => 'textarea-prompt-composer',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { TextareaPrompt } from 'vibeui';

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
      showCount
      maxLength={1000}
      onSubmitPrompt={async ({ value, files }) => {
        await api.sendPrompt({ value, files });
      }}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'prompt-constraints',
                    'titleKey' => 'components.textarea.sections.prompt_constraints.title',
                    'descKey' => 'components.textarea.sections.prompt_constraints.desc',
                    'demo' => 'textarea-prompt-constraints',
                    'code' => <<<'TSX'
import { TextareaPrompt } from 'vibeui';

export function StreamingConstrainedPrompt({ streaming, onStop }) {
  return (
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
      onStop={onStop}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'form-test',
                    'titleKey' => 'components.textarea.sections.form_test.title',
                    'descKey' => 'components.textarea.sections.form_test.desc',
                    'demo' => 'textarea-form-test',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Textarea, VibeForm, useVibeToast } from 'vibeui';

export function IncidentForm() {
  const toast = useVibeToast();
  const [notes, setNotes] = useState('');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Incident filed'); }}>
      <Textarea name="notes" label="Incident Description" autoResize showCount maxLength={240} value={notes} onChange={(e) => setNotes(e.currentTarget.value)} />
      <FormActions>
        <Button type="submit" variant="primary">Submit Incident</Button>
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
                ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'components.textarea.props.variant'],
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
                        ['onSubmitPrompt', '(payload: { value: string; files: File[] }) => void | Promise<void>', '—', 'components.textarea.propGroups.prompt.items.onSubmitPrompt'],
                        ['onStop', '() => void', '—', 'components.textarea.propGroups.prompt.items.onStop'],
                        ['size', "'sm' | 'md' | 'lg'", "'md'", 'components.textarea.propGroups.prompt.items.size'],
                        ['variant', "'default' | 'primary' | 'outline' | 'filled'", "'primary'", 'components.textarea.propGroups.prompt.items.variant'],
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
                        ['preview', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.preview'],
                        ['previewPosition', "'top' | 'bottom'", "'top'", 'components.textarea.propGroups.prompt.items.previewPosition'],
                        ['lightbox', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.lightbox'],
                        ['showAttachButton', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showAttachButton'],
                        ['attachLabel', 'string', "'Attach'", 'components.textarea.propGroups.prompt.items.attachLabel'],
                        ['showPasteHint', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showPasteHint'],
                        ['enterToSubmit', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.enterToSubmit'],
                        ['showSubmitButton', 'boolean', 'true', 'components.textarea.propGroups.prompt.items.showSubmitButton'],
                        ['submitLabel', 'string', "'Send'", 'components.textarea.propGroups.prompt.items.submitLabel'],
                        ['stopLabel', 'string', "'Stop'", 'components.textarea.propGroups.prompt.items.stopLabel'],
                        ['loading', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.loading'],
                        ['clearOnSubmit', 'boolean', 'false', 'components.textarea.propGroups.prompt.items.clearOnSubmit'],
                    ],
                ],
            ],
        ];
    }
}
