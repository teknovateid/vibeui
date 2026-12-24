<?php

namespace App\Support\ReactDocs;

final class FormComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        $apiValidationCode = <<<'TS'
// HTTP 422 Unprocessable Entity JSON payload returned by any REST / Inertia backend
export const validationErrorResponse = {
  status: 422,
  body: {
    errors: {
      email: 'The work email must belong to an approved workspace domain.',
      company: ['Organization domain is required for SSO.'],
      'items[0][url]': 'Provide a valid HTTPS webhook endpoint.',
    },
  },
};
TS;

        return [
            'route' => 'docs.react.form',
            'groupKey' => 'forms',
            'secondaryBadge' => '<VibeForm>',
            'installSlug' => 'vibe-form',
            'heroPreview' => [
                'titleKey' => 'components.form.hero_preview_title',
                'demo' => 'form-demo',
                'code' => <<<'TSX'
import { Button, FormActions, Input, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function AjaxProfileForm() {
  const toast = useVibeToast();
  return (
    <VibeForm
      ajax
      action="/docs/react/form"
      method="POST"
      status="toast"
      delay={0}
      className="space-y-4 max-w-md mx-auto"
      onSuccess={(data) => toast.success(data?.message ?? 'Saved on server!')}
    >
      <Input name="hero_name" label="Full Name" placeholder="Alex Morgan" required />
      <Input type="email" name="hero_email" label="Work Email" placeholder="alex@company.com" required />
      <FormActions>
        <Button type="submit" variant="primary">Save & Inspect Server Data</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.form.usage.desc',
                'code' => <<<'TSX'
import { Button, Input, VibeForm } from '@teknovate/vibeui';

export function Example({ errors, processing, onSubmit }) {
  return (
    <VibeForm errors={errors} processing={processing} onSubmit={onSubmit} className="space-y-4">
      <Input name="title" label="Project Title" required />
      <Button type="submit" variant="primary" loading={processing}>Save</Button>
    </VibeForm>
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'basic-usage',
                    'titleKey' => 'components.form.sections.basic_usage.title',
                    'descKey' => 'components.form.sections.basic_usage.desc',
                    'previewTitleKey' => 'components.form.sections.basic_usage.preview_title',
                    'demo' => 'form-basic-usage',
                    'code' => <<<'TSX'
import { Button, FormActions, Input, Textarea, VibeForm } from '@teknovate/vibeui';

export function SimpleContactForm() {
  return (
    <VibeForm ajax action="/docs/react/form" method="POST" status="toast" className="space-y-4">
      <Input name="full_name" label="Full Name" placeholder="Alex Morgan" required />
      <Input name="email" type="email" label="Work Email" placeholder="alex@company.com" required />
      <Textarea name="message" label="Message" placeholder="Write your inquiry..." />
      <FormActions>
        <Button type="reset" variant="secondary">Reset</Button>
        <Button type="submit" variant="primary">Send Message</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                ],
                [
                    'id' => 'all-components',
                    'titleKey' => 'components.form.sections.all_components.title',
                    'descKey' => 'components.form.sections.all_components.desc',
                    'previews' => [
                        [
                            'id' => 'all-inputs',
                            'titleKey' => 'components.form.sections.all_components.inputs_preview',
                            'center' => false,
                            'demo' => 'form-all-inputs',
                            'code' => <<<'TSX'
import {
  Button,
  FormActions,
  Input,
  InputCurrency,
  InputGenerate,
  InputMultiple,
  InputNumber,
  InputOtp,
  InputPhone,
  InputQuantity,
  Textarea,
  TextareaPrompt,
  VibeForm,
} from '@teknovate/vibeui';

export function AllInputsForm() {
  return (
    <VibeForm ajax action="/docs/react/form" method="POST" status="toast" onSuccess={(data) => console.log(data)}>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <Input name="full_name" label="Full Name" defaultValue="Alex Morgan" required />
        <InputPhone name="phone" label="Phone Number" defaultValue="+62 812-3456-7890" />
        <InputCurrency name="budget" label="Project Budget" prefix="Rp" defaultValue={12500000} />
        <InputNumber name="seats" label="Team Seats" defaultValue={15} min={1} max={500} />
        <InputQuantity name="quantity" label="License Quantity" defaultValue={3} min={1} max={99} />
        <InputGenerate name="access_code" label="Access Code" generator="random" defaultValue="VIBE-2026" />
        <InputOtp name="verification_otp" label="Verification OTP" length={6} defaultValue="482910" />
        <InputMultiple name="tags" label="Tech Stack Tags" postFormat="array" defaultValue={['React', 'TypeScript']} />
        <Textarea name="summary" label="Project Summary" rows={2} />
        <TextareaPrompt name="ai_prompt" label="AI Prompt Composer" rows={2} />
      </div>
      <FormActions>
        <Button type="reset" variant="secondary">Reset</Button>
        <Button type="submit" variant="primary">Submit & Inspect Server Data</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                        ],
                        [
                            'id' => 'all-selection',
                            'titleKey' => 'components.form.sections.all_components.selection_preview',
                            'center' => false,
                            'demo' => 'form-all-selection',
                            'code' => <<<'TSX'
import {
  Button,
  Checkbox,
  CheckboxGroup,
  DateTime,
  FormActions,
  Radio,
  RadioGroup,
  Range,
  Select,
  SelectRemote,
  Switch,
  VibeForm,
} from '@teknovate/vibeui';

export function SelectionScheduleForm() {
  return (
    <VibeForm ajax action="/docs/react/form" method="POST" status="toast" onSuccess={(data) => console.log(data)}>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <Select name="department" label="Department" defaultValue="engineering" options={[
          { value: 'engineering', label: 'Engineering' },
          { value: 'design', label: 'Product Design' },
        ]} />
        <Select name="skills" label="Skills" multiple defaultValue={['react', 'laravel']} options={[
          { value: 'react', label: 'React' },
          { value: 'laravel', label: 'Laravel' },
        ]} />
        <SelectRemote name="assignee_id" label="Assignee" api="/docs/react/select/api" defaultValue="13" initialLabel="Alanna Schimmel" clearable />
        <DateTime name="launch_date" label="Launch Date" defaultValue="2026-12-20" clearable />
        <DateTime type="range" startName="sprint_start" endName="sprint_end" label="Sprint Window" defaultValue={['2026-12-16', '2026-12-23']} />
        <CheckboxGroup label="Channels" orientation="horizontal">
          <Checkbox name="channels[]" value="email" label="Email" defaultChecked />
          <Checkbox name="channels[]" value="slack" label="Slack" defaultChecked />
        </CheckboxGroup>
        <RadioGroup name="priority" label="Priority" defaultValue="high" orientation="horizontal">
          <Radio value="low" label="Low" />
          <Radio value="high" label="High" />
        </RadioGroup>
        <Switch name="publish_now" value="1" label="Publish Immediately" defaultChecked />
        <Range name="confidence_score" label="Confidence Score" min={0} max={100} step={5} defaultValue={80} showValue valueSuffix="%" />
      </div>
      <FormActions>
        <Button type="submit" variant="primary">Submit & Inspect Server Data</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                        ],
                        [
                            'id' => 'all-rich-media',
                            'titleKey' => 'components.form.sections.all_components.rich_media_preview',
                            'center' => false,
                            'demo' => 'form-all-rich-media',
                            'code' => <<<'TSX'
import { Button, DynamicForm, Editor, Filepond, FormActions, InputFile, VibeForm } from '@teknovate/vibeui';

export function RichMediaRepeaterForm() {
  return (
    <VibeForm ajax encType="multipart/form-data" action="/docs/react/form" method="POST" status="toast" onSuccess={(data) => console.log(data)}>
      <InputFile name="cover_image" label="Cover Image" accept="image/*" />
      <Filepond name="attachments" label="Attachments" multiple maxFiles={3} maxFileSize="5MB" />
      <Editor name="article_html" label="Rich Content" height={200} defaultValue="<p>Formatted HTML content</p>" />
      <DynamicForm
        name="milestones"
        label="Project Milestones"
        variant="card"
        min={1}
        max={4}
        fields={[
          { name: 'title', label: 'Milestone', placeholder: 'Phase 1 Launch' },
          { name: 'owner', label: 'Owner', placeholder: 'Alex Morgan' },
        ]}
        defaultItems={[{ id: 'm-1', title: 'Core Release', owner: 'Alex Morgan' }]}
      />
      <FormActions>
        <Button type="submit" variant="primary">Submit & Inspect Server Data</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                        ],
                    ],
                ],
                [
                    'id' => 'session-storage',
                    'titleKey' => 'components.form.sections.session_storage.title',
                    'descKey' => 'components.form.sections.session_storage.desc',
                    'previewTitleKey' => 'components.form.sections.session_storage.preview_title',
                    'demo' => 'form-session-storage',
                    'code' => <<<'TSX'
import { Button, FormActions, Input, VibeForm } from '@teknovate/vibeui';

export function CheckoutDraftForm() {
  return (
    <VibeForm id="checkout-session-form" saveToStorage storageType="session" action="/orders" method="POST" className="space-y-4">
      <Input name="recipient" label="Recipient Name" />
      <Input name="city" label="Shipping City" />
      <FormActions>
        <Button type="submit" variant="primary">Complete Order</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                ],
                [
                    'id' => 'local-storage',
                    'titleKey' => 'components.form.sections.local_storage.title',
                    'descKey' => 'components.form.sections.local_storage.desc',
                    'previewTitleKey' => 'components.form.sections.local_storage.preview_title',
                    'demo' => 'form-local-storage',
                    'callout' => [
                        'variant' => 'warning',
                        'titleKey' => 'components.form.sections.local_storage.security_title',
                        'bodyKey' => 'components.form.sections.local_storage.security_body',
                    ],
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Input, Textarea, useVibeFormDraft } from '@teknovate/vibeui';

export function ArticleDraftForm() {
  const [draft, setDraft] = useState({ title: '', body: '' });
  const { clearDraft } = useVibeFormDraft({
    id: 'article-local-draft',
    storageType: 'local',
    expireHours: 48,
    values: draft,
    onRestore: (saved) => setDraft((prev) => ({ ...prev, ...saved })),
  });

  return (
    <form className="space-y-4">
      <Input name="draft_title" label="Article Headline" value={draft.title} onChange={(e) => setDraft((d) => ({ ...d, title: e.target.value }))} />
      <Textarea name="draft_body" label="Body Copy" value={draft.body} onChange={(e) => setDraft((d) => ({ ...d, body: e.target.value }))} />
      <FormActions>
        <Button type="button" variant="secondary" onClick={clearDraft}>Clear Draft</Button>
      </FormActions>
    </form>
  );
}
TSX,
                ],
                [
                    'id' => 'sections-context',
                    'titleKey' => 'components.form.sections.sections_context.title',
                    'descKey' => 'components.form.sections.sections_context.desc',
                    'previewTitleKey' => 'components.form.sections.sections_context.preview_title',
                    'demo' => 'form-sections',
                    'code' => <<<'TSX'
import { Button, Checkbox, FormActions, FormSection, Input, VibeForm, useFieldError } from '@teknovate/vibeui';

function DeepCompanyInput() {
  const error = useFieldError('company');
  return <Input name="company" label="Organization Name" error={error} />;
}

export function SettingsLayout({ errors, onSubmit }) {
  return (
    <VibeForm errors={errors} onSubmit={onSubmit}>
      <FormSection title="Tenant Identity" description="Two-column layout on desktop.">
        <DeepCompanyInput />
      </FormSection>
      <FormSection title="Notifications" description="Subscribe to workspace alerts.">
        <Checkbox label="Receive security advisories" defaultChecked />
      </FormSection>
      <FormActions>
        <Button type="submit" variant="primary">Save Workspace</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    'highlights' => [
                        [
                            'language' => 'ts',
                            'titleKey' => 'components.form.sections.sections_context.api_422_title',
                            'code' => $apiValidationCode,
                        ],
                    ],
                ],
                [
                    'id' => 'card-modal',
                    'titleKey' => 'components.form.sections.card_modal.title',
                    'descKey' => 'components.form.sections.card_modal.desc',
                    'previewTitleKey' => 'components.form.sections.card_modal.preview_title',
                    'demo' => 'form-card-modal',
                    'code' => <<<'TSX'
import { Button, Input, Modal, ModalFooter, VibeForm } from '@teknovate/vibeui';

export function ModalCreateForm({ open, onOpenChange }) {
  return (
    <Modal open={open} onOpenChange={onOpenChange} title="Create Workspace">
      <VibeForm className="space-y-4" onSubmit={(e) => { e.preventDefault(); onOpenChange(false); }}>
        <Input name="workspace" label="Workspace Name" required />
        <ModalFooter className="px-0 pb-0">
          <Button type="button" variant="secondary" onClick={() => onOpenChange(false)}>Cancel</Button>
          <Button type="submit" variant="primary">Create</Button>
        </ModalFooter>
      </VibeForm>
    </Modal>
  );
}
TSX,
                ],
                [
                    'id' => 'notifications-confirm',
                    'titleKey' => 'components.form.sections.notifications_confirm.title',
                    'descKey' => 'components.form.sections.notifications_confirm.desc',
                    'previewTitleKey' => 'components.form.sections.notifications_confirm.preview_title',
                    'demo' => 'form-notifications-confirm',
                    'code' => <<<'TSX'
import { Button, FormActions, Input, VibeForm } from '@teknovate/vibeui';

export function AjaxConfirmedPolicyForm() {
  return (
    <VibeForm
      ajax
      action="/api/edge-policy"
      method="POST"
      status="toast"
      confirmSubmit={{
        title: 'Deploy Configuration?',
        message: 'Updated rate-limit rules take effect immediately.',
        confirmText: 'Deploy Now',
      }}
      statusMessages={{ success: 'Edge policy updated!' }}
      onSuccess={(data) => console.log('Saved:', data)}
    >
      <Input name="rate_limit" label="Max Requests / Min" defaultValue="1200" />
      <FormActions>
        <Button type="submit" variant="primary">Apply Policy</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                ],
            ],
            'props' => [
                ['id', 'string', '—', 'components.form.props.id'],
                ['errors', 'InertiaErrorsMap', '{}', 'components.form.props.errors'],
                ['processing', 'boolean', 'false', 'components.form.props.processing'],
                ['isDirty', 'boolean', 'undefined', 'components.form.props.isDirty'],
                ['preventUnsaved', 'boolean', 'false', 'components.form.props.preventUnsaved'],
                ['autoSubmit', 'boolean', 'true', 'components.form.props.autoSubmit'],
                ['saveToStorage', 'boolean', 'false', 'components.form.props.saveToStorage'],
                ['storageType', "'session' | 'local'", "'session'", 'components.form.props.storageType'],
                ['expireHours', 'number', '24', 'components.form.props.expireHours'],
                ['ajax', 'boolean', 'false', 'components.form.props.ajax'],
                ['headers', 'HeadersInit', '—', 'components.form.props.headers'],
                ['params', 'Record<string, string | number | boolean | null | undefined>', '—', 'components.form.props.params'],
                ['credentials', 'RequestCredentials', '—', 'components.form.props.credentials'],
                ['beforeRequest', '(ctx) => RequestInit | void | boolean', '—', 'components.form.props.beforeRequest'],
                ['requestInit', 'RequestInit', '—', 'components.form.props.requestInit'],
                ['status', "false | true | 'toast' | 'alert'", 'false', 'components.form.props.status'],
                ['statusMessages', '{ success?, error?, validationError? }', '—', 'components.form.props.statusMessages'],
                ['confirmSubmit', 'boolean | FormConfirmConfig', 'false', 'components.form.props.confirmSubmit'],
                ['delay', 'number', '—', 'components.form.props.delay'],
                ['redirectTo', 'string', '—', 'components.form.props.redirectTo'],
                ['clearErrors', '() => void', '—', 'components.form.props.clearErrors'],
                ['onSuccess', '(data, response) => void', '—', 'components.form.props.onSuccess'],
                ['onError', '(error) => void', '—', 'components.form.props.onError'],
                ['onSubmit', '(event: FormEvent<HTMLFormElement>) => void', '—', 'components.form.props.onSubmit'],
                ['className', 'string', '—', 'components.form.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'form-layout-primitives',
                    'titleKey' => 'components.form.propGroups.layout.title',
                    'descKey' => 'components.form.propGroups.layout.desc',
                    'headersKey' => 'components.form.propGroups.layout.headers',
                    'items' => [
                        ['FormSection', 'title, description, children, className', 'components.form.propGroups.layout.items.FormSection'],
                        ['FormActions', 'children, className', 'components.form.propGroups.layout.items.FormActions'],
                        ['FieldLabel', 'htmlFor, label, required, description, descriptionId', 'components.form.propGroups.layout.items.FieldLabel'],
                        ['FieldMessage', 'id, error, info, marginClassName', 'components.form.propGroups.layout.items.FieldMessage'],
                        ['buildDescribedBy', '(id, { error, description, info }) => string | undefined', 'components.form.propGroups.layout.items.buildDescribedBy'],
                    ],
                ],
                [
                    'id' => 'form-hooks-helpers',
                    'titleKey' => 'components.form.propGroups.hooks.title',
                    'descKey' => 'components.form.propGroups.hooks.desc',
                    'headersKey' => 'components.form.propGroups.hooks.headers',
                    'items' => [
                        ['useVibeFormDraft', '(options: UseVibeFormDraftOptions) => { clearDraft }', 'components.form.propGroups.hooks.items.useVibeFormDraft'],
                        ['useFormErrors', '() => InertiaErrorsMap', 'components.form.propGroups.hooks.items.useFormErrors'],
                        ['useFormStatus', '() => { processing: boolean; dirty: boolean }', 'components.form.propGroups.hooks.items.useFormStatus'],
                        ['useFieldError', '(field: string) => string | undefined', 'components.form.propGroups.hooks.items.useFieldError'],
                        ['normalizeInertiaError', '(errors, field) => string | undefined', 'components.form.propGroups.hooks.items.normalizeInertiaError'],
                    ],
                ],
            ],
        ];
    }
}
