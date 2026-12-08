@php
    $formCode = <<<'TSX'
import { useForm } from '@inertiajs/react';
import {
  Button, Card, CardContent, CardFooter, CardHeader, CardTitle,
  Checkbox, FormActions, Input, Select, Textarea, VibeForm,
  normalizeInertiaError,
} from 'vibeui';

export function ProfileForm() {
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
      <Card>
        <CardHeader>
          <CardTitle>Rust Backend Integration</CardTitle>
        </CardHeader>
        <CardContent className="space-y-4">
          <Input
            name="email"
            type="email"
            label="Work Email"
            value={data.email}
            onChange={(e) => setData('email', e.currentTarget.value)}
            error={normalizeInertiaError(errors, 'email')}
          />
          <Textarea
            name="notes"
            label="Notes"
            autoResize
            value={data.notes}
            onChange={(e) => setData('notes', e.currentTarget.value)}
            error={normalizeInertiaError(errors, 'notes')}
          />
          <Checkbox
            name="agree"
            label="Receive updates"
            checked={data.agree}
            onCheckedChange={(checked) => setData('agree', checked)}
          />
        </CardContent>
        <CardFooter>
          <FormActions className="w-full pt-0">
            <Button type="submit" loading={processing ? 'Saving...' : false}>
              Save Settings
            </Button>
          </FormActions>
        </CardFooter>
      </Card>
    </VibeForm>
  );
}
TSX;

    $props = [
        ['errors', 'InertiaErrorsMap', '{}', 'Key-value error bag compatible with `@inertiajs/react` `useForm().errors`.'],
        ['processing', 'boolean', 'false', 'Blocks duplicate submits during flight and sets `aria-busy="true"`.'],
        ['normalizeInertiaError', '(errors, field) => string | undefined', '—', 'Safely resolves string or string-array Inertia validation errors.'],
        ['useFieldError', '(field: string) => string | undefined', '—', 'Reads an individual field error from `VibeForm` React context.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.form.title')"
    :description="__('docs/react.pages.form.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.form'), 'url' => route('docs.react.form')],
    ]"
    currentRoute="docs.react.form"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.forms')"
        :title="__('docs/react.pages.form.title')"
        :description="__('docs/react.pages.form.description')"
    />

    <x-docs.ui.section
        id="form-demo"
        :title="__('docs/react.pages.form.demo_title')"
        :description="__('docs/react.pages.form.demo_desc')"
    >
        <x-docs.ui.react-preview demo="form-demo" :code="$formCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="form-props" :title="__('docs/react.pages.form.props_title')" divider>
        <x-docs.ui.props-table :items="$props" />
    </x-docs.ui.section>
</x-docs.ui.page>
