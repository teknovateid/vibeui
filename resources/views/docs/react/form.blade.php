@php
    $formCode = <<<'TSX'
import { useForm } from '@inertiajs/react';
import {
  Button, Checkbox, FormActions, Input, Select, Textarea, VibeForm, normalizeInertiaError,
} from 'vibeui';

export function SettingsForm() {
  const { data, setData, post, processing, errors } = useForm({
    email: 'team@teknovate.id',
    role: 'maintainer',
    notes: '',
    agree: true,
  });

  return (
    <VibeForm
      errors={errors}
      processing={processing}
      onSubmit={(e) => {
        e.preventDefault();
        post('/settings');
      }}
    >
      <Input
        name="email"
        type="email"
        label="Work Email"
        required
        value={data.email}
        onChange={(e) => setData('email', e.currentTarget.value)}
        error={normalizeInertiaError(errors, 'email')}
      />
      <Select
        name="role"
        label="Member Role"
        value={data.role}
        onValueChange={(v) => setData('role', String(v))}
        options={[
          { value: 'owner', label: 'Owner' },
          { value: 'maintainer', label: 'Maintainer' },
        ]}
      />
      <Textarea
        name="notes"
        label="Notes"
        autoResize
        showCount
        value={data.notes}
        onChange={(e) => setData('notes', e.currentTarget.value)}
        error={normalizeInertiaError(errors, 'notes')}
      />
      <Checkbox
        name="agree"
        label="Send weekly changelog digests"
        checked={data.agree}
        onCheckedChange={(checked) => setData('agree', checked)}
        error={normalizeInertiaError(errors, 'agree')}
      />
      <FormActions>
        <Button type="submit" loading={processing}>Save Settings</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX;

    $sectionsCode = <<<'TSX'
import { Button, Checkbox, FormActions, FormSection, Input, VibeForm, useFieldError } from 'vibeui';

function CompanyField() {
  const error = useFieldError('company');
  return <Input name="company" label="Organization" error={error} />;
}

export function ProfileSections() {
  return (
    <VibeForm errors={{ company: ['Organization domain is required.'] }} onSubmit={(e) => e.preventDefault()}>
      <FormSection title="Tenant Identity" description="Two-column responsive layout.">
        <CompanyField />
      </FormSection>
      <FormSection title="Notifications">
        <Checkbox label="Receive security advisories" defaultChecked />
      </FormSection>
      <FormActions>
        <Button type="submit">Save Changes</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX;

    $rustValidationCode = <<<'RUST'
// Example Laravel for Rust (Axum) handler returning Inertia 422 validation errors
Json(json!({
    "errors": {
        "email": ["The work email has already been registered."]
    }
}))
RUST;

    $propsRows = [
        ['VibeForm.errors', 'Record<string, string | string[] | undefined>', '{}', 'Provided directly from Inertia useForm().errors or custom API validation state.'],
        ['VibeForm.processing', 'boolean', 'false', 'Blocks duplicate submits, marks aria-busy="true", and integrates with loading buttons.'],
        ['VibeForm.onSubmit', '(event: FormEvent) => void', '—', 'Custom submission handler; guarded automatically when processing is true.'],
        ['FormSection.title / description', 'ReactNode', '—', 'Two-column responsive fieldset header paired with right-side inputs.'],
        ['FormActions', 'HTMLAttributes<HTMLDivElement>', '—', 'Right-aligned flex row with wrapping gap spacing for Cancel / Submit actions.'],
        ['normalizeInertiaError', '(errors, field) => string | undefined', '—', 'Normalizes scalar strings and string[] validation arrays safely.'],
        ['useFormErrors / useFieldError', 'Hooks', '—', 'Consume errors anywhere inside nested VibeForm subtrees without prop drilling.'],
    ];

    $fieldRows = [
        ['FieldLabel', 'htmlFor, label, required, description, descriptionId', 'Shared accessible label + asterisk + helper typography rendered by all form inputs.'],
        ['FieldMessage', 'id, error, info, marginClassName', 'Unified error alert / secondary info text node linked via aria-describedby.'],
        ['buildDescribedBy', '(descriptionId, messageId, custom?) => string | undefined', 'Builds space-delimited ARIA describedby attribute cleanly when helpers exist.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.form.title')"
    :description="__('docs/react.pages.form.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.form'), 'url' => route('docs.react.form')],
    ]"
    currentRoute="docs.react.form"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="<VibeForm>"
        :group="__('docs/react.groups.forms')"
        :title="__('docs/react.pages.form.title')"
        :description="__('docs/react.pages.form.description')"
    />

    <x-docs.ui.section id="inertia-flow" :title="__('docs/react.pages.form.demo_title')" :description="__('docs/react.pages.form.demo_desc')">
        <x-docs.ui.react-preview demo="form-demo" :code="$formCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="sections-context" :title="__('docs/react.pages.form.sections_title')" :description="__('docs/react.pages.form.sections_desc')" divider>
        <div class="space-y-6">
            <x-docs.ui.react-preview demo="form-sections" :code="$sectionsCode" />
            <vibe:highlight language="rust" title="Axum Validation Error Shape" :code="$rustValidationCode" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="compatible-controls" :title="__('docs/react.pages.form.controls_title')" :description="__('docs/react.pages.form.controls_desc')" divider>
        @php
            $formControls = collect(\App\Support\DocsCatalog::grouped('react')['forms'] ?? [])
                ->reject(fn ($item) => $item['route'] === 'docs.react.form')
                ->values();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($formControls as $control)
                <a
                    href="{{ route($control['route']) }}"
                    wire:navigate
                    class="flex items-center justify-between gap-2 rounded-xl border border-border bg-card px-3.5 py-2.5 text-sm hover:border-primary/50 hover:bg-muted/30 transition-colors"
                >
                    <span class="font-medium text-foreground">{{ __($control['label_key']) }}</span>
                    <vibe:badge variant="outline" class="rounded-full font-mono">{{ $control['tag'] }}</vibe:badge>
                </a>
            @endforeach
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="form-props" :title="__('docs/react.pages.form.props_title')" divider>
        <x-docs.ui.props-table :items="$propsRows" />
    </x-docs.ui.section>

    <x-docs.ui.section id="field-helpers" :title="__('docs/react.pages.form.field_helpers_title')" divider>
        <x-docs.ui.props-table :headers="['Primitive', 'Signature / Props', 'Purpose']" :items="$fieldRows" />
    </x-docs.ui.section>
</x-docs.ui.page>
