<?php

namespace App\Support\ReactDocs;

final class FormComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        $axumValidationCode = <<<'RUST'
use axum::{http::StatusCode, response::IntoResponse, Json};
use serde_json::json;

pub async fn validation_error_response() -> impl IntoResponse {
    (
        StatusCode::UNPROCESSABLE_ENTITY,
        Json(json!({
            "errors": {
                "email": "The work email must belong to an approved workspace domain.",
                "company": ["Organization domain is required for SSO."],
                "items[0][url]": "Provide a valid HTTPS webhook endpoint."
            }
        })),
    )
}
RUST;

        return [
            'route' => 'docs.react.form',
            'groupKey' => 'forms',
            'secondaryBadge' => '<VibeForm>',
            'installSlug' => 'vibe-form',
            'heroPreview' => [
                'demo' => 'form-demo',
                'code' => <<<'TSX'
import { useForm } from '@inertiajs/react';
import { Button, Card, CardContent, CardFooter, Checkbox, Input, Select, Textarea, VibeForm, normalizeInertiaError } from 'vibeui';

export function ProfileSettingsForm({ initial }) {
  const { data, setData, post, processing, isDirty, errors, clearErrors } = useForm(initial);

  return (
    <VibeForm errors={errors} processing={processing} isDirty={isDirty} preventUnsaved clearErrors={clearErrors} onSubmit={() => post('/settings')}>
      <Card>
        <CardContent className="space-y-4">
          <Input name="email" type="email" label="Work Email" required value={data.email} onChange={(e) => setData('email', e.target.value)} error={normalizeInertiaError(errors, 'email')} />
          <Select name="role" label="Member Role" value={data.role} onValueChange={(v) => setData('role', String(v))} options={[{ value: 'owner', label: 'Owner' }, { value: 'maintainer', label: 'Maintainer' }]} />
          <Textarea name="notes" label="Notes" autoResize value={data.notes} onChange={(e) => setData('notes', e.target.value)} />
          <Checkbox name="agree" label="Agree to schema contracts" checked={data.agree} onCheckedChange={(v) => setData('agree', Boolean(v))} />
        </CardContent>
        <CardFooter className="justify-end">
          <Button type="submit" variant="primary" loading={processing}>Save Settings</Button>
        </CardFooter>
      </Card>
    </VibeForm>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.form.usage.desc',
                'code' => <<<'TSX'
import { Button, Input, VibeForm } from 'vibeui';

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
                    'id' => 'session-storage',
                    'titleKey' => 'components.form.sections.session_storage.title',
                    'descKey' => 'components.form.sections.session_storage.desc',
                    'demo' => 'form-session-storage',
                    'code' => <<<'TSX'
import { Button, FormActions, Input, VibeForm } from 'vibeui';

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
                    'demo' => 'form-local-storage',
                    'callout' => [
                        'variant' => 'warning',
                        'titleKey' => 'components.form.sections.local_storage.security_title',
                        'bodyKey' => 'components.form.sections.local_storage.security_body',
                    ],
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Input, Textarea, useVibeFormDraft } from 'vibeui';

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
                    'demo' => 'form-sections',
                    'code' => <<<'TSX'
import { Button, Checkbox, FormActions, FormSection, Input, VibeForm, useFieldError } from 'vibeui';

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
                            'language' => 'rust',
                            'titleKey' => 'components.form.sections.sections_context.rust_title',
                            'code' => $axumValidationCode,
                        ],
                    ],
                ],
                [
                    'id' => 'card-modal',
                    'titleKey' => 'components.form.sections.card_modal.title',
                    'descKey' => 'components.form.sections.card_modal.desc',
                    'demo' => 'form-card-modal',
                    'code' => <<<'TSX'
import { Button, Input, Modal, ModalFooter, VibeForm } from 'vibeui';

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
                    'demo' => 'form-notifications-confirm',
                    'code' => <<<'TSX'
import { Button, FormActions, Input, VibeForm } from 'vibeui';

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
