<?php

namespace App\Support\ReactDocs;

class FormComponentsDocs
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'input' => [
                'route' => 'docs.react.input.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Input>',
                'installSlug' => 'input',
                'heroPreview' => [
                    'demo' => 'input-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Input } from 'vibeui';

export function InputOverview() {
  const [url, setUrl] = useState('api.teknovate.id');
  const [secret, setSecret] = useState('axum-vibe-2026');

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Input
        label="Endpoint URL"
        prefix="https://"
        suffix=".json"
        value={url}
        onChange={(e) => setUrl(e.currentTarget.value)}
        description="Live bound Inertia / React input with prefix and suffix addons."
      />
      <Input
        type="password"
        label="Deployment Secret"
        viewable
        info="Never committed to client git history"
        value={secret}
        onChange={(e) => setSecret(e.currentTarget.value)}
      />
      <Input label="Validation State" defaultValue="invalid" error="Subdomain already reserved." />
      <Input label="Read-only Token" value="tok_live_readonly" disabled />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input.usage.desc',
                    'code' => <<<'TSX'
import { Input } from 'vibeui';

export function Example() {
  return <Input label="Workspace Name" placeholder="acme-cloud" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input.sections.variants.title',
                        'descKey' => 'components.input.sections.variants.desc',
                        'demo' => 'input-variants',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Input variant="default" label="Default" placeholder="Type here..." />
      <Input variant="primary" label="Primary" placeholder="Type here..." />
      <Input variant="outline" label="Outline" placeholder="Type here..." />
      <Input variant="filled" label="Filled" placeholder="Type here..." />
      <Input variant="flush" label="Flush" placeholder="Type here..." />
      <Input variant="ghost" label="Ghost" placeholder="Type here..." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input.sections.sizes.title',
                        'descKey' => 'components.input.sections.sizes.desc',
                        'demo' => 'input-sizes',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Input size="xs" label="Extra Small" placeholder="h-7 text-xs" />
      <Input size="sm" label="Small" placeholder="h-8 text-xs" />
      <Input size="md" label="Medium (Default)" placeholder="h-9 text-sm" />
      <Input size="lg" label="Large" placeholder="h-10 text-sm" />
      <Input size="xl" label="Extra Large" placeholder="h-11 text-base" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'addons',
                        'titleKey' => 'components.input.sections.addons.title',
                        'descKey' => 'components.input.sections.addons.desc',
                        'demo' => 'input-addons',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputAddons() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Input label="Leading Icon" leadingIcon={<SearchIcon />} placeholder="Search invoices..." />
      <Input label="Trailing Icon" trailingIcon={<MailIcon />} placeholder="you@teknovate.id" />
      <Input label="Domain Affix" prefix="https://" suffix=".vibeui.dev" defaultValue="acme" />
      <Input type="password" label="Viewable Password" viewable defaultValue="rust-inertia-2026" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'pill',
                        'titleKey' => 'components.input.sections.pill.title',
                        'descKey' => 'components.input.sections.pill.desc',
                        'demo' => 'input-pill',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputPill() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Input className="rounded-full" variant="default" label="Default Pill" placeholder="Search..." />
      <Input className="rounded-full" variant="filled" label="Filled Pill" placeholder="Rounded filter..." />
      <Input className="rounded-full" variant="outline" label="Outline Pill" prefix="@" defaultValue="teknovate" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'helpers',
                        'titleKey' => 'components.input.sections.helpers.title',
                        'descKey' => 'components.input.sections.helpers.desc',
                        'demo' => 'input-helpers',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputHelpers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Input label="Workspace Slug" required description="Used in public API paths." placeholder="acme-cloud" />
      <Input label="Webhook Callback" info="Optional HMAC-SHA256 header" description="Must respond with HTTP 2xx." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'validation',
                        'titleKey' => 'components.input.sections.validation.title',
                        'descKey' => 'components.input.sections.validation.desc',
                        'demo' => 'input-validation',
                        'code' => <<<'TSX'
import { Input } from 'vibeui';

export function InputValidation() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Input variant="default" label="Default Error" defaultValue="root" error="Reserved username." />
      <Input variant="filled" label="Filled Error" defaultValue="http://bad" error="HTTPS is required." />
      <Input variant="flush" label="Boolean Invalid" defaultValue="invalid" error />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.input.sections.states.title',
                        'descKey' => 'components.input.sections.states.desc',
                        'demo' => 'input-states',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Input } from 'vibeui';

export function InputStates() {
  const [mirror, setMirror] = useState('Vibe UI React');
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Input label="Disabled Field" defaultValue="locked-tenant" disabled />
      <Input label="Read-Only Field" value="prod_eu_central_01" readOnly />
      <Input label="Controlled" value={mirror} onChange={(e) => setMirror(e.currentTarget.value)} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'inertia',
                        'titleKey' => 'components.input.sections.inertia.title',
                        'descKey' => 'components.input.sections.inertia.desc',
                        'demo' => 'input-inertia',
                        'code' => <<<'TSX'
import { useForm } from '@inertiajs/react';
import { Input, normalizeInertiaError } from 'vibeui';

export function InertiaEmailInput() {
  const { data, setData, errors } = useForm({ email: 'team@teknovate.id' });

  return (
    <Input
      name="email"
      type="email"
      label="Work Email"
      value={data.email}
      onChange={(e) => setData('email', e.currentTarget.value)}
      error={normalizeInertiaError(errors, 'email')}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input.sections.form_test.title',
                        'descKey' => 'components.input.sections.form_test.desc',
                        'demo' => 'input-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Input, VibeForm, useVibeToast } from 'vibeui';

export function AccountForm() {
  const toast = useVibeToast();
  const [name, setName] = useState('Fahril Dev');
  const [email, setEmail] = useState('fahril@teknovate.id');

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Account saved'); }}>
      <Input name="name" label="Full Name" required value={name} onChange={(e) => setName(e.currentTarget.value)} />
      <Input name="email" type="email" label="Email" value={email} onChange={(e) => setEmail(e.currentTarget.value)} />
      <FormActions>
        <Button type="submit" variant="primary">Save Account</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input.props.id'],
                    ['name', 'string', '—', 'components.input.props.name'],
                    ['type', 'string', "'text'", 'components.input.props.type'],
                    ['value', 'string | number | readonly string[]', '—', 'components.input.props.value'],
                    ['defaultValue', 'string | number | readonly string[]', '—', 'components.input.props.defaultValue'],
                    ['placeholder', 'string', '—', 'components.input.props.placeholder'],
                    ['label', 'ReactNode', '—', 'components.input.props.label'],
                    ['required', 'boolean', 'false', 'components.input.props.required'],
                    ['description', 'ReactNode', '—', 'components.input.props.description'],
                    ['info', 'ReactNode', '—', 'components.input.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input.props.error'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'components.input.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input.props.size'],
                    ['leadingIcon', 'ReactNode', '—', 'components.input.props.leadingIcon'],
                    ['trailingIcon', 'ReactNode', '—', 'components.input.props.trailingIcon'],
                    ['prefix', 'ReactNode', '—', 'components.input.props.prefix'],
                    ['suffix', 'ReactNode', '—', 'components.input.props.suffix'],
                    ['viewable', 'boolean', 'false', 'components.input.props.viewable'],
                    ['disabled', 'boolean', 'false', 'components.input.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.input.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'field-primitives',
                        'titleKey' => 'components.input.propGroups.field.title',
                        'descKey' => 'components.input.propGroups.field.desc',
                        'headersKey' => 'components.input.propGroups.field.headers',
                        'items' => [
                            ['FieldLabel', '{ htmlFor, label, required, description, descriptionId }', 'components.input.propGroups.field.items.FieldLabel'],
                            ['FieldMessage', '{ id, error, info, marginClassName }', 'components.input.propGroups.field.items.FieldMessage'],
                            ['buildDescribedBy', '(id, { error, description, info }) => string | undefined', 'components.input.propGroups.field.items.buildDescribedBy'],
                        ],
                    ],
                ],
            ],

            'input-otp' => [
                'route' => 'docs.react.input.otp',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputOtp>',
                'installSlug' => 'input-otp',
                'heroPreview' => [
                    'demo' => 'input-otp-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputOtp } from 'vibeui';

export function OtpOverview() {
  const [code, setCode] = useState('482910');

  return (
    <div className="space-y-4">
      <InputOtp
        label="6-Digit Verification Code"
        length={6}
        separator="–"
        separatorAt={3}
        useWebOtp
        value={code}
        onValueChange={setCode}
        onComplete={(full) => console.log('OTP submitted:', full)}
      />
      <InputOtp label="Masked PIN" length={4} mask defaultValue="1945" />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-otp.usage.desc',
                    'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function Example() {
  return <InputOtp label="Verification Code" length={6} onComplete={(code) => console.log(code)} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-otp.sections.variants.title',
                        'descKey' => 'components.input-otp.sections.variants.desc',
                        'demo' => 'input-otp-variants',
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputOtp variant="default" label="Default" length={4} defaultValue="1234" />
      <InputOtp variant="primary" label="Primary" length={4} defaultValue="1234" />
      <InputOtp variant="outline" label="Outline" length={4} defaultValue="1234" />
      <InputOtp variant="filled" label="Filled" length={4} defaultValue="1234" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-otp.sections.sizes.title',
                        'descKey' => 'components.input-otp.sections.sizes.desc',
                        'demo' => 'input-otp-sizes',
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpSizes() {
  return (
    <div className="space-y-3">
      <InputOtp size="xs" label="xs" length={4} />
      <InputOtp size="sm" label="sm" length={4} />
      <InputOtp size="md" label="md" length={4} />
      <InputOtp size="lg" label="lg" length={4} />
      <InputOtp size="xl" label="xl" length={4} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.input-otp.sections.modes.title',
                        'descKey' => 'components.input-otp.sections.modes.desc',
                        'demo' => 'input-otp-modes',
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpModes() {
  return (
    <div className="space-y-4">
      <InputOtp
        label="Alphanumeric License Token"
        length={6}
        alphanumeric
        separator="-"
        separatorAt={3}
        defaultValue="VB92KX"
        onComplete={(code) => console.log('Complete:', code)}
      />
      <InputOtp label="Masked Security PIN" length={4} mask defaultValue="2026" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.input-otp.sections.states.title',
                        'descKey' => 'components.input-otp.sections.states.desc',
                        'demo' => 'input-otp-states',
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpStates() {
  return (
    <div className="space-y-4">
      <InputOtp label="Invalid Code" length={4} defaultValue="12" error="OTP code expired." />
      <InputOtp label="Disabled Slots" length={4} defaultValue="9090" disabled />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-otp.sections.form_test.title',
                        'descKey' => 'components.input-otp.sections.form_test.desc',
                        'demo' => 'input-otp-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputOtp, VibeForm, useVibeToast } from 'vibeui';

export function OtpChallengeForm() {
  const toast = useVibeToast();
  const [otp, setOtp] = useState('482910');

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Verified ${otp}`); }}>
      <InputOtp name="otp" label="Authenticator Code" length={6} separator="–" separatorAt={3} value={otp} onValueChange={setOtp} />
      <FormActions>
        <Button type="submit" variant="primary">Verify Code</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-otp.props.id'],
                    ['name', 'string', '—', 'components.input-otp.props.name'],
                    ['label', 'ReactNode', '—', 'components.input-otp.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-otp.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-otp.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-otp.props.error'],
                    ['length', 'number', '6', 'components.input-otp.props.length'],
                    ['value', 'string', '—', 'components.input-otp.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-otp.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.input-otp.props.onValueChange'],
                    ['onComplete', '(value: string) => void', '—', 'components.input-otp.props.onComplete'],
                    ['mask', 'boolean', 'false', 'components.input-otp.props.mask'],
                    ['alphanumeric', 'boolean', 'false', 'components.input-otp.props.alphanumeric'],
                    ['separator', 'ReactNode', "'—'", 'components.input-otp.props.separator'],
                    ['separatorAt', 'number', 'length / 2 (if even >= 6)', 'components.input-otp.props.separatorAt'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled'", "'primary'", 'components.input-otp.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-otp.props.size'],
                    ['useWebOtp', 'boolean', 'false', 'components.input-otp.props.useWebOtp'],
                    ['autoFocus', 'boolean', 'false', 'components.input-otp.props.autoFocus'],
                    ['disabled', 'boolean', 'false', 'components.input-otp.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-otp.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-otp.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-otp.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-otp.props.className'],
                ],
            ],

            'input-currency' => [
                'route' => 'docs.react.input.currency',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputCurrency>',
                'installSlug' => 'input-currency',
                'heroPreview' => [
                    'demo' => 'input-currency-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputCurrency } from 'vibeui';

export function CurrencyOverview() {
  const [numeric, setNumeric] = useState<number | null>(1500000);

  return (
    <InputCurrency
      label="Contract Total (IDR)"
      prefix="Rp"
      thousandSeparator="."
      decimalSeparator=","
      value={numeric}
      onValueChange={(_raw, parsed) => setNumeric(parsed)}
      description={`Numeric state: ${numeric ?? 'null'}`}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-currency.usage.desc',
                    'code' => <<<'TSX'
import { InputCurrency } from 'vibeui';

export function Example() {
  return <InputCurrency name="budget" label="Monthly Budget" defaultValue={2500000} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-currency.sections.variants.title',
                        'descKey' => 'components.input-currency.sections.variants.desc',
                        'demo' => 'input-currency-variants',
                        'code' => <<<'TSX'
import { InputCurrency } from 'vibeui';

export function CurrencyVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputCurrency variant="default" label="Default" defaultValue={50000} />
      <InputCurrency variant="primary" label="Primary" defaultValue={50000} />
      <InputCurrency variant="outline" label="Outline" defaultValue={50000} />
      <InputCurrency variant="filled" label="Filled" defaultValue={50000} />
      <InputCurrency variant="flush" label="Flush" defaultValue={50000} />
      <InputCurrency variant="ghost" label="Ghost" defaultValue={50000} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-currency.sections.sizes.title',
                        'descKey' => 'components.input-currency.sections.sizes.desc',
                        'demo' => 'input-currency-sizes',
                        'code' => <<<'TSX'
import { InputCurrency } from 'vibeui';

export function CurrencySizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputCurrency size="xs" label="xs" defaultValue={25000} />
      <InputCurrency size="md" label="md" defaultValue={25000} />
      <InputCurrency size="xl" label="xl" defaultValue={25000} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'formats',
                        'titleKey' => 'components.input-currency.sections.formats.title',
                        'descKey' => 'components.input-currency.sections.formats.desc',
                        'demo' => 'input-currency-formats',
                        'code' => <<<'TSX'
import { InputCurrency } from 'vibeui';

export function CurrencyFormats() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputCurrency label="IDR Rupiah" prefix="Rp" thousandSeparator="." decimalSeparator="," precision={0} defaultValue={2500000} />
      <InputCurrency label="US Dollar" prefix="$" thousandSeparator="," decimalSeparator="." precision={2} defaultValue={1499.95} />
      <InputCurrency label="Euro Net" prefix="€" thousandSeparator="." decimalSeparator="," precision={2} allowNegative defaultValue={-420.5} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'callback',
                        'titleKey' => 'components.input-currency.sections.callback.title',
                        'descKey' => 'components.input-currency.sections.callback.desc',
                        'demo' => 'input-currency-callback',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputCurrency } from 'vibeui';

export function CurrencyCallbackInspector() {
  const [raw, setRaw] = useState('1500000.50');
  const [numeric, setNumeric] = useState<number | null>(1500000.5);

  return (
    <InputCurrency
      label="Settlement Amount"
      prefix="$"
      thousandSeparator=","
      decimalSeparator="."
      precision={2}
      defaultValue={1500000.5}
      onValueChange={(nextRaw, nextNum) => { setRaw(nextRaw); setNumeric(nextNum); }}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-currency.sections.form_test.title',
                        'descKey' => 'components.input-currency.sections.form_test.desc',
                        'demo' => 'input-currency-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputCurrency, VibeForm, useVibeToast } from 'vibeui';

export function InvoiceForm() {
  const toast = useVibeToast();
  const [total, setTotal] = useState<number | null>(4500000);

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Total: ${total}`); }}>
      <InputCurrency name="budget" label="Monthly Cap" prefix="Rp" defaultValue={4500000} onValueChange={(_r, num) => setTotal(num)} />
      <FormActions>
        <Button type="submit" variant="primary">Create Invoice</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['name', 'string', '—', 'components.input-currency.props.name'],
                    ['prefix', 'ReactNode', "'Rp'", 'components.input-currency.props.prefix'],
                    ['thousandSeparator', 'string', "'.'", 'components.input-currency.props.thousandSeparator'],
                    ['decimalSeparator', 'string', "','", 'components.input-currency.props.decimalSeparator'],
                    ['precision', 'number', '0', 'components.input-currency.props.precision'],
                    ['allowNegative', 'boolean', 'false', 'components.input-currency.props.allowNegative'],
                    ['value', 'string | number | null', '—', 'components.input-currency.props.value'],
                    ['defaultValue', 'string | number | null', "''", 'components.input-currency.props.defaultValue'],
                    ['onValueChange', '(raw: string, numeric: number | null) => void', '—', 'components.input-currency.props.onValueChange'],
                    ['placeholder', 'string', "'0'", 'components.input-currency.props.placeholder'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'components.input-currency.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-currency.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-currency.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-currency.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-currency.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-currency.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-currency.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-currency.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-currency.props.required'],
                ],
                'propGroups' => [
                    [
                        'id' => 'number-utilities',
                        'titleKey' => 'components.input-currency.propGroups.utilities.title',
                        'descKey' => 'components.input-currency.propGroups.utilities.desc',
                        'headersKey' => 'components.input-currency.propGroups.utilities.headers',
                        'items' => [
                            ['parseNumericString', '(rawInput, opts) => { raw: string; numeric: number | null }', 'components.input-currency.propGroups.utilities.items.parseNumericString'],
                            ['formatNumericDisplay', '(val, opts) => string', 'components.input-currency.propGroups.utilities.items.formatNumericDisplay'],
                        ],
                    ],
                ],
            ],

            'input-number' => [
                'route' => 'docs.react.input.number',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputNumber>',
                'installSlug' => 'input-number',
                'heroPreview' => [
                    'demo' => 'input-number-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputNumber } from 'vibeui';

export function NumberOverview() {
  const [workers, setWorkers] = useState<number | null>(8);
  return (
    <InputNumber
      label="Worker Concurrency"
      min={1}
      max={64}
      stepper
      clamp
      suffix="threads"
      value={workers}
      onValueChange={setWorkers}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-number.usage.desc',
                    'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function Example() {
  return <InputNumber label="Replicas" min={1} max={16} stepper defaultValue={3} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-number.sections.variants.title',
                        'descKey' => 'components.input-number.sections.variants.desc',
                        'demo' => 'input-number-variants',
                        'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function NumberVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputNumber variant="default" label="Default" defaultValue={10} stepper />
      <InputNumber variant="primary" label="Primary" defaultValue={10} stepper />
      <InputNumber variant="filled" label="Filled" defaultValue={10} stepper />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-number.sections.sizes.title',
                        'descKey' => 'components.input-number.sections.sizes.desc',
                        'demo' => 'input-number-sizes',
                        'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function NumberSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputNumber size="xs" label="xs" defaultValue={5} stepper />
      <InputNumber size="md" label="md" defaultValue={5} stepper />
      <InputNumber size="xl" label="xl" defaultValue={5} stepper />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'precision',
                        'titleKey' => 'components.input-number.sections.precision.title',
                        'descKey' => 'components.input-number.sections.precision.desc',
                        'demo' => 'input-number-precision',
                        'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function NumberPrecision() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputNumber label="Decimal Rate" precision={2} decimalSeparator="." thousandSeparator="," step={0.25} suffix="%" defaultValue={12.5} stepper />
      <InputNumber label="Negative Offset" allowNegative min={-100} max={100} defaultValue={-15} stepper />
      <InputNumber label="Package Weight" suffix="kg" precision={1} decimalSeparator="." defaultValue={24.5} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'bounds',
                        'titleKey' => 'components.input-number.sections.bounds.title',
                        'descKey' => 'components.input-number.sections.bounds.desc',
                        'demo' => 'input-number-bounds',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputNumber } from 'vibeui';

export function NumberBounds() {
  const [val, setVal] = useState<number | null>(25);
  return <InputNumber label="Pool Threads" min={2} max={64} step={2} clamp stepper keyboard value={val} onValueChange={setVal} />;
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-number.sections.form_test.title',
                        'descKey' => 'components.input-number.sections.form_test.desc',
                        'demo' => 'input-number-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputNumber, VibeForm, useVibeToast } from 'vibeui';

export function ScalingForm() {
  const toast = useVibeToast();
  const [replicas, setReplicas] = useState<number | null>(3);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Scaled to ${replicas}`); }}>
      <InputNumber name="replicas" label="Replicas" min={1} max={16} stepper clamp value={replicas} onValueChange={setReplicas} />
      <FormActions>
        <Button type="submit" variant="primary">Apply Scaling</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['name', 'string', '—', 'components.input-number.props.name'],
                    ['value', 'number | string | null', '—', 'components.input-number.props.value'],
                    ['defaultValue', 'number | string | null', "''", 'components.input-number.props.defaultValue'],
                    ['onValueChange', '(value: number | null) => void', '—', 'components.input-number.props.onValueChange'],
                    ['min', 'number', '—', 'components.input-number.props.min'],
                    ['max', 'number', '—', 'components.input-number.props.max'],
                    ['step', 'number', '1', 'components.input-number.props.step'],
                    ['clamp', 'boolean', 'false', 'components.input-number.props.clamp'],
                    ['stepper', 'boolean', 'false', 'components.input-number.props.stepper'],
                    ['keyboard', 'boolean', 'true', 'components.input-number.props.keyboard'],
                    ['precision', 'number', '0', 'components.input-number.props.precision'],
                    ['allowNegative', 'boolean', 'false', 'components.input-number.props.allowNegative'],
                    ['thousandSeparator', 'string', "'.'", 'components.input-number.props.thousandSeparator'],
                    ['decimalSeparator', 'string', "','", 'components.input-number.props.decimalSeparator'],
                    ['prefix', 'ReactNode', '—', 'components.input-number.props.prefix'],
                    ['suffix', 'ReactNode', '—', 'components.input-number.props.suffix'],
                    ['placeholder', 'string', "'0'", 'components.input-number.props.placeholder'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'components.input-number.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-number.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-number.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-number.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-number.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-number.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-number.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-number.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-number.props.required'],
                ],
            ],

            'input-phone' => [
                'route' => 'docs.react.input.phone',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputPhone>',
                'installSlug' => 'input-phone',
                'heroPreview' => [
                    'demo' => 'input-phone-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputPhone } from 'vibeui';

export function PhoneOverview() {
  const [digits, setDigits] = useState('81234567890');
  return <InputPhone label="WhatsApp / Mobile" country="ID" defaultValue={digits} onValueChange={(_fmt, raw) => setDigits(raw)} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-phone.usage.desc',
                    'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function Example() {
  return <InputPhone name="phone" label="Phone Number" country="ID" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-phone.sections.variants.title',
                        'descKey' => 'components.input-phone.sections.variants.desc',
                        'demo' => 'input-phone-variants',
                        'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function PhoneVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputPhone variant="default" label="Default" defaultValue="8123456789" />
      <InputPhone variant="filled" label="Filled" defaultValue="8123456789" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-phone.sections.sizes.title',
                        'descKey' => 'components.input-phone.sections.sizes.desc',
                        'demo' => 'input-phone-sizes',
                        'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function PhoneSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputPhone size="xs" label="xs" />
      <InputPhone size="md" label="md" />
      <InputPhone size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'countries',
                        'titleKey' => 'components.input-phone.sections.countries.title',
                        'descKey' => 'components.input-phone.sections.countries.desc',
                        'demo' => 'input-phone-countries',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputPhone } from 'vibeui';

export function ControlledCountryPhone() {
  const [country, setCountry] = useState('SG');
  return <InputPhone label="Regional Contact" country={country} onCountryChange={setCountry} defaultValue="81234567" />;
}
TSX,
                    ],
                    [
                        'id' => 'clean-mode',
                        'titleKey' => 'components.input-phone.sections.clean.title',
                        'descKey' => 'components.input-phone.sections.clean.desc',
                        'demo' => 'input-phone-clean',
                        'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function PhoneCleanOutput() {
  return (
    <InputPhone
      label="Phone Output Inspection"
      clean
      defaultValue="81234567890"
      onValueChange={(formatted, rawDigits) => console.log({ formatted, rawDigits })}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-phone.sections.form_test.title',
                        'descKey' => 'components.input-phone.sections.form_test.desc',
                        'demo' => 'input-phone-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputPhone, VibeForm, useVibeToast } from 'vibeui';

export function ContactPhoneForm() {
  const toast = useVibeToast();
  const [phone, setPhone] = useState('');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Phone: ${phone}`); }}>
      <InputPhone name="phone" label="Mobile Number" country="ID" onValueChange={(_f, raw) => setPhone(raw)} />
      <FormActions>
        <Button type="submit" variant="primary">Send SMS Code</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-phone.props.id'],
                    ['name', 'string', '—', 'components.input-phone.props.name'],
                    ['country', 'string', "'ID'", 'components.input-phone.props.country'],
                    ['onCountryChange', '(countryCode: string) => void', '—', 'components.input-phone.props.onCountryChange'],
                    ['value', 'string', '—', 'components.input-phone.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-phone.props.defaultValue'],
                    ['onValueChange', '(formatted: string, rawDigits: string) => void', '—', 'components.input-phone.props.onValueChange'],
                    ['clean', 'boolean', 'false', 'components.input-phone.props.clean'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-phone.props.size'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.input-phone.props.variant'],
                    ['label', 'ReactNode', '—', 'components.input-phone.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-phone.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-phone.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-phone.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-phone.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-phone.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-phone.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-phone.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-phone.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'country-presets',
                        'titleKey' => 'components.input-phone.propGroups.presets.title',
                        'descKey' => 'components.input-phone.propGroups.presets.desc',
                        'headersKey' => 'components.input-phone.propGroups.presets.headers',
                        'items' => [
                            ['ID (Indonesia)', '+62', '###-####-####'],
                            ['US (United States)', '+1', '(###) ###-####'],
                            ['SG (Singapore)', '+65', '#### ####'],
                            ['MY (Malaysia)', '+60', '##-### ####'],
                            ['GB (United Kingdom)', '+44', '#### ######'],
                            ['JP (Japan)', '+81', '##-####-####'],
                        ],
                    ],
                ],
            ],

            'input-quantity' => [
                'route' => 'docs.react.input.quantity',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputQuantity>',
                'installSlug' => 'input-quantity',
                'heroPreview' => [
                    'demo' => 'input-quantity-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputQuantity } from 'vibeui';

export function QuantityOverview() {
  const [qty, setQty] = useState(3);
  return <InputQuantity label="Seat Licenses" layout="split" unit="seats" min={1} max={20} value={qty} onValueChange={setQty} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-quantity.usage.desc',
                    'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function Example() {
  return <InputQuantity label="Quantity" min={1} max={50} defaultValue={2} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'layouts',
                        'titleKey' => 'components.input-quantity.sections.layouts.title',
                        'descKey' => 'components.input-quantity.sections.layouts.desc',
                        'previews' => [
                            [
                                'title' => 'layout="split"',
                                'demo' => 'input-quantity-layout-split',
                                'code' => '<InputQuantity layout="split" unit="units" defaultValue={3} />',
                            ],
                            [
                                'title' => 'layout="grouped"',
                                'demo' => 'input-quantity-layout-grouped',
                                'code' => '<InputQuantity layout="grouped" unit="units" defaultValue={3} />',
                            ],
                            [
                                'title' => 'layout="stacked"',
                                'demo' => 'input-quantity-layout-stacked',
                                'code' => '<InputQuantity layout="stacked" unit="units" defaultValue={3} />',
                            ],
                        ],
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-quantity.sections.variants.title',
                        'descKey' => 'components.input-quantity.sections.variants.desc',
                        'demo' => 'input-quantity-variants',
                        'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function QuantityVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputQuantity variant="default" label="Default" defaultValue={2} />
      <InputQuantity variant="primary" label="Primary" defaultValue={2} />
      <InputQuantity variant="filled" label="Filled" defaultValue={2} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-quantity.sections.sizes.title',
                        'descKey' => 'components.input-quantity.sections.sizes.desc',
                        'demo' => 'input-quantity-sizes',
                        'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function QuantitySizes() {
  return (
    <div className="space-y-3 max-w-sm">
      <InputQuantity size="xs" label="xs" defaultValue={4} />
      <InputQuantity size="md" label="md" defaultValue={4} />
      <InputQuantity size="xl" label="xl" defaultValue={4} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'bounds',
                        'titleKey' => 'components.input-quantity.sections.bounds.title',
                        'descKey' => 'components.input-quantity.sections.bounds.desc',
                        'demo' => 'input-quantity-bounds',
                        'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function QuantityBounds() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <InputQuantity label="Step by 5" min={0} max={50} step={5} allowZero defaultValue={0} />
      <InputQuantity label="Error State" error="Stock exhausted." defaultValue={12} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-quantity.sections.form_test.title',
                        'descKey' => 'components.input-quantity.sections.form_test.desc',
                        'demo' => 'input-quantity-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputQuantity, VibeForm, useVibeToast } from 'vibeui';

export function CartOrderForm() {
  const toast = useVibeToast();
  const [qty, setQty] = useState(4);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Cart qty: ${qty}`); }}>
      <InputQuantity name="qty" label="Seat Licenses" min={1} max={100} unit="seats" value={qty} onValueChange={setQty} />
      <FormActions>
        <Button type="submit" variant="primary">Update Cart</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-quantity.props.id'],
                    ['name', 'string', '—', 'components.input-quantity.props.name'],
                    ['layout', "'split' | 'grouped' | 'stacked'", "'split'", 'components.input-quantity.props.layout'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'ghost'", "'default'", 'components.input-quantity.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-quantity.props.size'],
                    ['value', 'number', '—', 'components.input-quantity.props.value'],
                    ['defaultValue', 'number', '1', 'components.input-quantity.props.defaultValue'],
                    ['onValueChange', '(value: number) => void', '—', 'components.input-quantity.props.onValueChange'],
                    ['min', 'number', '0', 'components.input-quantity.props.min'],
                    ['max', 'number', '—', 'components.input-quantity.props.max'],
                    ['step', 'number', '1', 'components.input-quantity.props.step'],
                    ['allowZero', 'boolean', 'true', 'components.input-quantity.props.allowZero'],
                    ['unit', 'string', '—', 'components.input-quantity.props.unit'],
                    ['label', 'ReactNode', '—', 'components.input-quantity.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-quantity.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-quantity.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-quantity.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-quantity.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-quantity.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.input-quantity.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-quantity.props.className'],
                ],
            ],

            'input-generate' => [
                'route' => 'docs.react.input.generate',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputGenerate>',
                'installSlug' => 'input-generate',
                'heroPreview' => [
                    'demo' => 'input-generate-overview',
                    'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateOverview() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputGenerate label="API Token" prefix="sk_live_" length={16} chunk={4} separator="-" copyable />
      <InputGenerate label="UUID v4" generator="uuid" copyable />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-generate.usage.desc',
                    'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function Example() {
  return <InputGenerate label="API Key" prefix="sk_live_" length={16} copyable />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-generate.sections.variants.title',
                        'descKey' => 'components.input-generate.sections.variants.desc',
                        'demo' => 'input-generate-variants',
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputGenerate variant="default" label="Default" defaultValue="vibe-a1b2" />
      <InputGenerate variant="filled" label="Filled" defaultValue="vibe-c3d4" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-generate.sections.sizes.title',
                        'descKey' => 'components.input-generate.sections.sizes.desc',
                        'demo' => 'input-generate-sizes',
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputGenerate size="xs" label="xs" defaultValue="xs-key" />
      <InputGenerate size="md" label="md" defaultValue="md-key" />
      <InputGenerate size="xl" label="xl" defaultValue="xl-key" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.input-generate.sections.modes.title',
                        'descKey' => 'components.input-generate.sections.modes.desc',
                        'demo' => 'input-generate-modes',
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateModes() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputGenerate label="UUID v4" generator="uuid" />
      <InputGenerate label="License Pattern" generator="pattern" pattern="VIBE-@#@#-####" uppercase />
      <InputGenerate label="Hex Token" generator="random" charset="hex" length={16} chunk={4} separator="-" />
      <InputGenerate label="URL Slug" generator="slug" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'affixes',
                        'titleKey' => 'components.input-generate.sections.affixes.title',
                        'descKey' => 'components.input-generate.sections.affixes.desc',
                        'demo' => 'input-generate-affixes',
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateAffixes() {
  return (
    <InputGenerate
      label="Secret Signing Key"
      prefix="whsec_"
      suffix=".live"
      length={16}
      copyable
      onGenerate={(next) => console.log('New key:', next)}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-generate.sections.form_test.title',
                        'descKey' => 'components.input-generate.sections.form_test.desc',
                        'demo' => 'input-generate-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputGenerate, VibeForm, useVibeToast } from 'vibeui';

export function ProvisionSecretForm() {
  const toast = useVibeToast();
  const [token, setToken] = useState('sk_test_4f91b8e2');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Key persisted'); }}>
      <InputGenerate name="token" label="Client Key" prefix="sk_live_" length={16} value={token} onValueChange={setToken} />
      <FormActions>
        <Button type="submit" variant="primary">Save Key</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-generate.props.id'],
                    ['name', 'string', '—', 'components.input-generate.props.name'],
                    ['generator', "'random' | 'uuid' | 'pattern' | 'slug' | 'none'", "'random'", 'components.input-generate.props.generator'],
                    ['length', 'number', '10', 'components.input-generate.props.length'],
                    ['charset', "'alphanumeric' | 'numeric' | 'alphabetic' | 'uppercase' | 'lowercase' | 'hex' | string", "'uppercase'", 'components.input-generate.props.charset'],
                    ['pattern', 'string', '—', 'components.input-generate.props.pattern'],
                    ['prefix', 'string', '—', 'components.input-generate.props.prefix'],
                    ['suffix', 'string', '—', 'components.input-generate.props.suffix'],
                    ['chunk', 'number', '—', 'components.input-generate.props.chunk'],
                    ['separator', 'string', "'-'", 'components.input-generate.props.separator'],
                    ['uppercase', 'boolean', 'true', 'components.input-generate.props.uppercase'],
                    ['copyable', 'boolean', 'true', 'components.input-generate.props.copyable'],
                    ['value', 'string', '—', 'components.input-generate.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-generate.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.input-generate.props.onValueChange'],
                    ['onGenerate', '(value: string) => void', '—', 'components.input-generate.props.onGenerate'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-generate.props.size'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.input-generate.props.variant'],
                    ['label', 'ReactNode', '—', 'components.input-generate.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-generate.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-generate.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-generate.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-generate.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-generate.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.input-generate.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-generate.props.className'],
                ],
            ],

            'input-multiple' => [
                'route' => 'docs.react.input.multiple',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputMultiple>',
                'installSlug' => 'input-multiple',
                'heroPreview' => [
                    'demo' => 'input-multiple-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputMultiple } from 'vibeui';

export function MultipleOverview() {
  const [tags, setTags] = useState(['rust', 'axum', 'react']);
  return <InputMultiple label="Repository Topics" value={tags} onValueChange={setTags} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-multiple.usage.desc',
                    'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function Example() {
  return <InputMultiple label="Tags" defaultValue={['laravel', 'react']} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-multiple.sections.variants.title',
                        'descKey' => 'components.input-multiple.sections.variants.desc',
                        'demo' => 'input-multiple-variants',
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputMultiple variant="default" label="Default" defaultValue={['alpha']} />
      <InputMultiple variant="filled" label="Filled" defaultValue={['beta']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-multiple.sections.sizes.title',
                        'descKey' => 'components.input-multiple.sections.sizes.desc',
                        'demo' => 'input-multiple-sizes',
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputMultiple size="xs" label="xs" defaultValue={['v1']} />
      <InputMultiple size="md" label="md" defaultValue={['v2']} />
      <InputMultiple size="xl" label="xl" defaultValue={['v3']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'delimiters',
                        'titleKey' => 'components.input-multiple.sections.delimiters.title',
                        'descKey' => 'components.input-multiple.sections.delimiters.desc',
                        'demo' => 'input-multiple-delimiters',
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleDelimiters() {
  return (
    <InputMultiple
      label="Custom Delimiters"
      delimiters={['Enter', ',', ';']}
      separator=";"
      defaultValue={['alpha@vibe.test', 'beta@vibe.test']}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'limits',
                        'titleKey' => 'components.input-multiple.sections.limits.title',
                        'descKey' => 'components.input-multiple.sections.limits.desc',
                        'demo' => 'input-multiple-limits',
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleLimits() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputMultiple label="Max 3 Tags" maxItems={3} allowDuplicates={false} defaultValue={['rust', 'react', 'vibeui']} />
      <InputMultiple label="Invalid Tags" error="Remove wildcard * origin." defaultValue={['https://*']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-multiple.sections.form_test.title',
                        'descKey' => 'components.input-multiple.sections.form_test.desc',
                        'demo' => 'input-multiple-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputMultiple, VibeForm, useVibeToast } from 'vibeui';

export function CorsOriginsForm() {
  const toast = useVibeToast();
  const [origins, setOrigins] = useState(['https://vibeui.dev']);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Saved CORS list'); }}>
      <InputMultiple name="origins" label="Allowed Origins" value={origins} onValueChange={setOrigins} />
      <FormActions>
        <Button type="submit" variant="primary">Save Origins</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-multiple.props.id'],
                    ['name', 'string', '—', 'components.input-multiple.props.name'],
                    ['value', 'string[]', '—', 'components.input-multiple.props.value'],
                    ['defaultValue', 'string[]', '[]', 'components.input-multiple.props.defaultValue'],
                    ['onValueChange', '(tags: string[]) => void', '—', 'components.input-multiple.props.onValueChange'],
                    ['delimiters', 'string[]', "[',', 'Enter', ';']", 'components.input-multiple.props.delimiters'],
                    ['separator', 'string', "','", 'components.input-multiple.props.separator'],
                    ['maxItems', 'number', '—', 'components.input-multiple.props.maxItems'],
                    ['allowDuplicates', 'boolean', 'false', 'components.input-multiple.props.allowDuplicates'],
                    ['placeholder', 'string', "'Type & press Enter...'", 'components.input-multiple.props.placeholder'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.input-multiple.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-multiple.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-multiple.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-multiple.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-multiple.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-multiple.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-multiple.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-multiple.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.input-multiple.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-multiple.props.className'],
                ],
            ],

            'input-file' => [
                'route' => 'docs.react.input.file',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputFile>',
                'installSlug' => 'input-file',
                'heroPreview' => [
                    'demo' => 'input-file-overview',
                    'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function FileOverview() {
  return (
    <InputFile
      variant="dropzone"
      label="Upload Release Assets"
      accept="image/*,.pdf"
      multiple
      maxFiles={4}
      preview
      onFilesChange={(files) => console.log(files)}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-file.usage.desc',
                    'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function Example() {
  return <InputFile name="avatar" label="Profile Photo" variant="avatar" accept="image/*" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-file.sections.variants.title',
                        'descKey' => 'components.input-file.sections.variants.desc',
                        'previews' => [
                            [
                                'title' => 'variant="default"',
                                'demo' => 'input-file-variant-default',
                                'code' => '<InputFile variant="default" label="Default File Input" />',
                            ],
                            [
                                'title' => 'variant="dropzone"',
                                'demo' => 'input-file-variant-dropzone',
                                'code' => '<InputFile variant="dropzone" label="Dropzone Card" />',
                            ],
                            [
                                'title' => 'variant="avatar"',
                                'demo' => 'input-file-variant-avatar',
                                'code' => '<InputFile variant="avatar" accept="image/*" label="Avatar Upload" />',
                            ],
                            [
                                'title' => 'variant="logo"',
                                'demo' => 'input-file-variant-logo',
                                'code' => '<InputFile variant="logo" aspectRatio="horizontal" accept="image/*" label="Brand Logo" />',
                            ],
                        ],
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-file.sections.sizes.title',
                        'descKey' => 'components.input-file.sections.sizes.desc',
                        'demo' => 'input-file-sizes',
                        'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function FileSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputFile size="xs" label="xs" />
      <InputFile size="md" label="md" />
      <InputFile size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'multi-existing',
                        'titleKey' => 'components.input-file.sections.multi.title',
                        'descKey' => 'components.input-file.sections.multi.desc',
                        'demo' => 'input-file-multi',
                        'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function FileMultiAndEdit() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputFile variant="logo" aspectRatio="video" label="Cover Poster" existingUrl="/images/poster.jpg" />
      <InputFile variant="dropzone" label="Attachments (max 2MB)" multiple maxFiles={3} maxSize={2} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-file.sections.form_test.title',
                        'descKey' => 'components.input-file.sections.form_test.desc',
                        'demo' => 'input-file-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputFile, VibeForm, useVibeToast } from 'vibeui';

export function UploadForm() {
  const toast = useVibeToast();
  const [files, setFiles] = useState<File[]>([]);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.info(`${files.length} file(s) ready`); }}>
      <InputFile name="assets" variant="dropzone" multiple onFilesChange={setFiles} label="Upload Files" />
      <FormActions>
        <Button type="submit" variant="primary">Queue Upload</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.input-file.props.id'],
                    ['name', 'string', '—', 'components.input-file.props.name'],
                    ['variant', "'default' | 'dropzone' | 'avatar' | 'logo'", "'default'", 'components.input-file.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-file.props.size'],
                    ['aspectRatio', "'auto' | 'horizontal' | 'square' | 'video'", "'auto'", 'components.input-file.props.aspectRatio'],
                    ['accept', 'string', '—', 'components.input-file.props.accept'],
                    ['multiple', 'boolean', 'false', 'components.input-file.props.multiple'],
                    ['maxFiles', 'number', '—', 'components.input-file.props.maxFiles'],
                    ['maxSize', 'number', '—', 'components.input-file.props.maxSize'],
                    ['preview', 'boolean', 'true', 'components.input-file.props.preview'],
                    ['browseText', 'string', "'Choose file'", 'components.input-file.props.browseText'],
                    ['dropText', 'string', "'Drop files here or click to browse'", 'components.input-file.props.dropText'],
                    ['existingUrl', 'string', '—', 'components.input-file.props.existingUrl'],
                    ['onFilesChange', '(files: File[]) => void', '—', 'components.input-file.props.onFilesChange'],
                    ['label', 'ReactNode', '—', 'components.input-file.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-file.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-file.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-file.props.error'],
                    ['disabled', 'boolean', 'false', 'components.input-file.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-file.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-file.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-file.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-file.props.className'],
                ],
            ],

            'textarea' => [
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
  const [notes, setNotes] = useState('Zero runtime dependencies on PHP.');
  return (
    <Textarea
      label="Release Changelog"
      autoResize
      showCount
      maxLength={240}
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
                    ['required', 'boolean', 'false', 'components.textarea.props.required'],
                    ['disabled', 'boolean', 'false', 'components.textarea.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.textarea.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.textarea.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.textarea.props.className'],
                ],
            ],

            'select' => [
                'route' => 'docs.react.select.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Select>',
                'installSlug' => 'select',
                'heroPreview' => [
                    'demo' => 'select-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Select } from 'vibeui';

export function SelectOverview() {
  const [region, setRegion] = useState<string | string[]>('sin');
  return (
    <Select
      label="Edge Region"
      searchable
      clearable
      options={[
        { value: 'sin', label: 'Singapore (SIN)' },
        { value: 'iad', label: 'US East (IAD)' },
      ]}
      value={region}
      onValueChange={setRegion}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.select.usage.desc',
                    'code' => <<<'TSX'
import { Select } from 'vibeui';

export function Example() {
  return (
    <Select
      label="Role"
      options={[
        { value: 'admin', label: 'Administrator' },
        { value: 'member', label: 'Member' },
      ]}
    />
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.select.sections.variants.title',
                        'descKey' => 'components.select.sections.variants.desc',
                        'demo' => 'select-variants',
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

const options = [{ value: 'a', label: 'Option A' }, { value: 'b', label: 'Option B' }];

export function SelectVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <Select variant="default" label="Default" defaultValue="a" options={options} />
      <Select variant="primary" label="Primary" defaultValue="a" options={options} />
      <Select variant="filled" label="Filled" defaultValue="a" options={options} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.select.sections.sizes.title',
                        'descKey' => 'components.select.sections.sizes.desc',
                        'demo' => 'select-sizes',
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

export function SelectSizes() {
  const opts = [{ value: '1', label: 'Choice 1' }];
  return (
    <div className="space-y-3 max-w-md">
      <Select size="xs" label="xs" defaultValue="1" options={opts} />
      <Select size="md" label="md" defaultValue="1" options={opts} />
      <Select size="xl" label="xl" defaultValue="1" options={opts} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'grouping',
                        'titleKey' => 'components.select.sections.grouping.title',
                        'descKey' => 'components.select.sections.grouping.desc',
                        'demo' => 'select-grouping',
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

export function SelectGrouping() {
  return (
    <Select
      label="Grouped & Rich Options"
      searchable
      emptyText="No matching runtime module."
      options={[
        { value: 'axum', label: 'Axum Web', description: 'Async Rust HTTP router', group: 'Backend' },
        { value: 'react', label: 'React 19', description: 'Inertia v3 SPA', group: 'Frontend' },
        { value: 'old', label: 'Deprecated', group: 'Frontend', disabled: true },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'multi-clear',
                        'titleKey' => 'components.select.sections.multi_clear.title',
                        'descKey' => 'components.select.sections.multi_clear.desc',
                        'demo' => 'select-multi-clear',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Select } from 'vibeui';

export function MultiSelectCap() {
  const [roles, setRoles] = useState<string | string[]>(['rust', 'react']);
  return <Select label="Up to 3 Skills" multiple clearable searchable max={3} value={roles} onValueChange={setRoles} options={[{ value: 'rust', label: 'Rust' }, { value: 'react', label: 'React' }, { value: 'ts', label: 'TypeScript' }]} />;
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.select.sections.states.title',
                        'descKey' => 'components.select.sections.states.desc',
                        'demo' => 'select-states',
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

export function SelectStates() {
  const opts = [{ value: 'react', label: 'React 19' }];
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Select label="Required Selector" required error="Pick a region." options={opts} />
      <Select label="Disabled Selector" disabled defaultValue="react" options={opts} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.select.sections.form_test.title',
                        'descKey' => 'components.select.sections.form_test.desc',
                        'demo' => 'select-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Select, VibeForm, useVibeToast } from 'vibeui';

export function StackSelectForm() {
  const toast = useVibeToast();
  const [stack, setStack] = useState<string | string[]>('react');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Saved runtime'); }}>
      <Select name="stack" label="Primary Framework" searchable clearable value={stack} onValueChange={setStack} options={[{ value: 'react', label: 'React 19' }]} />
      <FormActions>
        <Button type="submit" variant="primary">Save Runtime</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.select.props.id'],
                    ['name', 'string', '—', 'components.select.props.name'],
                    ['options', 'VibeSelectOption[]', 'required', 'components.select.props.options'],
                    ['value', 'string | string[]', '—', 'components.select.props.value'],
                    ['defaultValue', 'string | string[]', "'' / []", 'components.select.props.defaultValue'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'components.select.props.onValueChange'],
                    ['multiple', 'boolean', 'false', 'components.select.props.multiple'],
                    ['searchable', 'boolean', 'false', 'components.select.props.searchable'],
                    ['clearable', 'boolean', 'false', 'components.select.props.clearable'],
                    ['max', 'number', '—', 'components.select.props.max'],
                    ['placeholder', 'string', "'Select an option...'", 'components.select.props.placeholder'],
                    ['searchPlaceholder', 'string', "'Search...'", 'components.select.props.searchPlaceholder'],
                    ['emptyText', 'string', "'No matching options found.'", 'components.select.props.emptyText'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'components.select.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.select.props.size'],
                    ['label', 'ReactNode', '—', 'components.select.props.label'],
                    ['description', 'ReactNode', '—', 'components.select.props.description'],
                    ['info', 'ReactNode', '—', 'components.select.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.select.props.error'],
                    ['required', 'boolean', 'false', 'components.select.props.required'],
                    ['disabled', 'boolean', 'false', 'components.select.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.select.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.select.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'select-option-shape',
                        'titleKey' => 'components.select.propGroups.option.title',
                        'descKey' => 'components.select.propGroups.option.desc',
                        'headersKey' => 'components.select.propGroups.option.headers',
                        'items' => [
                            ['value', 'string', 'components.select.propGroups.option.items.value'],
                            ['label', 'string', 'components.select.propGroups.option.items.label'],
                            ['description', 'string?', 'components.select.propGroups.option.items.description'],
                            ['group', 'string?', 'components.select.propGroups.option.items.group'],
                            ['disabled', 'boolean?', 'components.select.propGroups.option.items.disabled'],
                        ],
                    ],
                ],
            ],

            'checkbox' => [
                'route' => 'docs.react.checkbox.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Checkbox>',
                'installSlug' => 'checkbox',
                'heroPreview' => [
                    'demo' => 'checkbox-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CheckboxOverview() {
  const [items, setItems] = useState(['api']);
  return (
    <CheckboxGroup legend="Capabilities" checkAll checkAllLabel="Select all modules" value={items} onValueChange={setItems}>
      <Checkbox value="api" label="Axum REST Endpoints" />
      <Checkbox value="ssr" label="React Server Rendering" />
      <Checkbox value="audit" label="Immutable Audit Policy" disabled defaultChecked />
    </CheckboxGroup>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.checkbox.usage.desc',
                    'code' => <<<'TSX'
import { Checkbox } from 'vibeui';

export function Example() {
  return <Checkbox label="Accept terms and service policy" defaultChecked />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.checkbox.sections.variants.title',
                        'descKey' => 'components.checkbox.sections.variants.desc',
                        'demo' => 'checkbox-variants',
                        'code' => <<<'TSX'
import { Checkbox } from 'vibeui';

export function CheckboxVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      <Checkbox variant="primary" label="Primary" defaultChecked />
      <Checkbox variant="success" label="Success" defaultChecked />
      <Checkbox variant="warning" label="Warning" defaultChecked />
      <Checkbox variant="danger" label="Danger" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.checkbox.sections.sizes.title',
                        'descKey' => 'components.checkbox.sections.sizes.desc',
                        'demo' => 'checkbox-sizes',
                        'code' => <<<'TSX'
import { Checkbox } from 'vibeui';

export function CheckboxSizes() {
  return (
    <div className="flex flex-wrap items-center gap-4">
      <Checkbox size="xs" label="xs" defaultChecked />
      <Checkbox size="md" label="md" defaultChecked />
      <Checkbox size="xl" label="xl" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'cards',
                        'titleKey' => 'components.checkbox.sections.cards.title',
                        'descKey' => 'components.checkbox.sections.cards.desc',
                        'demo' => 'checkbox-cards',
                        'code' => <<<'TSX'
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CheckboxCards() {
  return (
    <CheckboxGroup legend="Horizontal Channels" orientation="horizontal">
      <Checkbox card label="Auto TLS Certificates" description="Provision ZeroSSL on custom domains" defaultChecked />
      <Checkbox card hideIndicator label="Dedicated Worker" description="Minimal full-border highlight selection" />
    </CheckboxGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'group',
                        'titleKey' => 'components.checkbox.sections.group.title',
                        'descKey' => 'components.checkbox.sections.group.desc',
                        'demo' => 'checkbox-group',
                        'code' => <<<'TSX'
import { Checkbox, CheckboxGroup, CheckboxGroupAll } from 'vibeui';

export function CheckboxSelectAllGroup() {
  return (
    <div className="space-y-6">
      <CheckboxGroup label="Key Tech Stack" checkAll checkAllLabel="Select all skills" orientation="grid" columns={2} defaultValue={['laravel', 'tailwind']}>
        <Checkbox value="laravel" label="Laravel & PHP" />
        <Checkbox value="tailwind" label="Tailwind CSS v4" />
        <Checkbox value="react" label="React 19" />
        <Checkbox value="typescript" label="TypeScript" />
      </CheckboxGroup>

      <CheckboxGroup label="Custom Select All">
        <CheckboxGroupAll variant="success" label="Grant all optional scopes" />
        <Checkbox label="Read workspace data" defaultChecked />
        <Checkbox label="Immutable audit log" disabled defaultChecked />
      </CheckboxGroup>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'validation',
                        'titleKey' => 'components.checkbox.sections.validation.title',
                        'descKey' => 'components.checkbox.sections.validation.desc',
                        'demo' => 'checkbox-validation',
                        'code' => <<<'TSX'
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CheckboxValidation() {
  return (
    <CheckboxGroup legend="Compliance" error="Accept at least one compliance agreement.">
      <Checkbox label="GDPR Data Processing" info="EU tenants" />
      <Checkbox label="Locked Audit Archive" disabled defaultChecked />
    </CheckboxGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.checkbox.sections.form_test.title',
                        'descKey' => 'components.checkbox.sections.form_test.desc',
                        'demo' => 'checkbox-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Checkbox, CheckboxGroup, FormActions, VibeForm, useVibeToast } from 'vibeui';

export function ScopesForm() {
  const toast = useVibeToast();
  const [read, setRead] = useState(true);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Scopes saved'); }}>
      <CheckboxGroup legend="Token Scopes">
        <Checkbox label="Read Resources" checked={read} onCheckedChange={setRead} />
      </CheckboxGroup>
      <FormActions>
        <Button type="submit" variant="primary">Update Scopes</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label', 'ReactNode', '—', 'components.checkbox.props.label'],
                    ['description', 'ReactNode', '—', 'components.checkbox.props.description'],
                    ['info', 'ReactNode', '—', 'components.checkbox.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.checkbox.props.error'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.checkbox.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.checkbox.props.size'],
                    ['card', 'boolean', 'false', 'components.checkbox.props.card'],
                    ['hideIndicator', 'boolean', 'false', 'components.checkbox.props.hideIndicator'],
                    ['indeterminate', 'boolean', 'false', 'components.checkbox.props.indeterminate'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'components.checkbox.props.onCheckedChange'],
                    ['disabled', 'boolean', 'false', 'components.checkbox.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.checkbox.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.checkbox.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'checkbox-group',
                        'titleKey' => 'components.checkbox.propGroups.group.title',
                        'descKey' => 'components.checkbox.propGroups.group.desc',
                        'items' => [
                            ['label', 'ReactNode', '—', 'components.checkbox.propGroups.group.props.label'],
                            ['legend', 'ReactNode', '—', 'components.checkbox.propGroups.group.props.legend'],
                            ['description', 'ReactNode', '—', 'components.checkbox.propGroups.group.props.description'],
                            ['orientation', "'vertical' | 'horizontal' | 'grid'", "'vertical'", 'components.checkbox.propGroups.group.props.orientation'],
                            ['columns', '1 | 2 | 3 | 4', '2', 'components.checkbox.propGroups.group.props.columns'],
                            ['required', 'boolean', 'false', 'components.checkbox.propGroups.group.props.required'],
                            ['disabled', 'boolean', 'false', 'components.checkbox.propGroups.group.props.disabled'],
                            ['value', 'string[]', '—', 'components.checkbox.propGroups.group.props.value'],
                            ['defaultValue', 'string[]', '—', 'components.checkbox.propGroups.group.props.defaultValue'],
                            ['onValueChange', '(values: string[]) => void', '—', 'components.checkbox.propGroups.group.props.onValueChange'],
                            ['checkAll', 'boolean | string', 'false', 'components.checkbox.propGroups.group.props.checkAll'],
                            ['checkAllLabel', 'ReactNode', '—', 'components.checkbox.propGroups.group.props.checkAllLabel'],
                            ['checkAllDescription', 'ReactNode', '—', 'components.checkbox.propGroups.group.props.checkAllDescription'],
                            ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.checkbox.propGroups.group.props.variant'],
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.checkbox.propGroups.group.props.size'],
                            ['error', 'string | boolean | null', 'null', 'components.checkbox.propGroups.group.props.error'],
                        ],
                    ],
                    [
                        'id' => 'checkbox-group-all',
                        'titleKey' => 'components.checkbox.propGroups.all.title',
                        'descKey' => 'components.checkbox.propGroups.all.desc',
                        'items' => [
                            ['label', 'ReactNode', "'Select all'", 'components.checkbox.propGroups.all.props.label'],
                        ],
                    ],
                ],
            ],

            'radio' => [
                'route' => 'docs.react.radio.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Radio>',
                'installSlug' => 'radio',
                'heroPreview' => [
                    'demo' => 'radio-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Radio, RadioGroup } from 'vibeui';

export function RadioOverview() {
  const [env, setEnv] = useState('production');
  return (
    <RadioGroup legend="Target Environment" value={env} onValueChange={setEnv}>
      <Radio value="staging" label="Staging" />
      <Radio value="production" label="Production" />
    </RadioGroup>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.radio.usage.desc',
                    'code' => <<<'TSX'
import { Radio, RadioGroup } from 'vibeui';

export function Example() {
  return (
    <RadioGroup legend="Plan" defaultValue="pro">
      <Radio value="starter" label="Starter" />
      <Radio value="pro" label="Pro" />
    </RadioGroup>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.radio.sections.variants.title',
                        'descKey' => 'components.radio.sections.variants.desc',
                        'demo' => 'radio-variants',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from 'vibeui';

export function RadioVariants() {
  return (
    <RadioGroup legend="Color Accents" orientation="horizontal" defaultValue="primary">
      <Radio variant="primary" value="primary" label="Primary" />
      <Radio variant="success" value="success" label="Success" />
      <Radio variant="danger" value="danger" label="Danger" />
    </RadioGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.radio.sections.sizes.title',
                        'descKey' => 'components.radio.sections.sizes.desc',
                        'demo' => 'radio-sizes',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from 'vibeui';

export function RadioSizes() {
  return (
    <RadioGroup orientation="horizontal" defaultValue="md">
      <Radio size="xs" value="xs" label="xs" />
      <Radio size="md" value="md" label="md" />
      <Radio size="xl" value="xl" label="xl" />
    </RadioGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'cards',
                        'titleKey' => 'components.radio.sections.cards.title',
                        'descKey' => 'components.radio.sections.cards.desc',
                        'demo' => 'radio-cards',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from 'vibeui';

export function RadioCards() {
  return (
    <RadioGroup legend="Plan Cards" defaultValue="pro">
      <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <Radio card value="starter" label="Starter" description="Up to 3 team seats" />
        <Radio card hideIndicator value="pro" label="Pro Scale" description="Unlimited SSR" />
      </div>
    </RadioGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'validation',
                        'titleKey' => 'components.radio.sections.validation.title',
                        'descKey' => 'components.radio.sections.validation.desc',
                        'demo' => 'radio-validation',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from 'vibeui';

export function RadioValidation() {
  return (
    <RadioGroup legend="Region Placement" error="Select a primary database region.">
      <Radio value="sin" label="Singapore (ap-southeast-1)" />
      <Radio value="fra" label="Frankfurt (Maintenance)" disabled />
    </RadioGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.radio.sections.form_test.title',
                        'descKey' => 'components.radio.sections.form_test.desc',
                        'demo' => 'radio-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Radio, RadioGroup, VibeForm, useVibeToast } from 'vibeui';

export function PlanForm() {
  const toast = useVibeToast();
  const [tier, setTier] = useState('growth');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Plan: ${tier}`); }}>
      <RadioGroup value={tier} onValueChange={setTier} legend="Billing Tier">
        <Radio value="starter" label="Starter" />
        <Radio value="growth" label="Growth" />
      </RadioGroup>
      <FormActions>
        <Button type="submit" variant="primary">Confirm Plan</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label', 'ReactNode', '—', 'components.radio.props.label'],
                    ['description', 'ReactNode', '—', 'components.radio.props.description'],
                    ['info', 'ReactNode', '—', 'components.radio.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.radio.props.error'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.radio.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.radio.props.size'],
                    ['card', 'boolean', 'false', 'components.radio.props.card'],
                    ['hideIndicator', 'boolean', 'false', 'components.radio.props.hideIndicator'],
                    ['wrapperClassName', 'string', '—', 'components.radio.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.radio.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'radio-group',
                        'titleKey' => 'components.radio.propGroups.group.title',
                        'descKey' => 'components.radio.propGroups.group.desc',
                        'items' => [
                            ['name', 'string', 'auto-generated', 'components.radio.propGroups.group.props.name'],
                            ['value', 'string', '—', 'components.radio.propGroups.group.props.value'],
                            ['defaultValue', 'string', '—', 'components.radio.propGroups.group.props.defaultValue'],
                            ['onValueChange', '(value: string) => void', '—', 'components.radio.propGroups.group.props.onValueChange'],
                            ['legend', 'ReactNode', '—', 'components.radio.propGroups.group.props.legend'],
                            ['orientation', "'vertical' | 'horizontal'", "'vertical'", 'components.radio.propGroups.group.props.orientation'],
                            ['error', 'string | boolean | null', 'null', 'components.radio.propGroups.group.props.error'],
                            ['disabled', 'boolean', 'false', 'components.radio.propGroups.group.props.disabled'],
                        ],
                    ],
                ],
            ],

            'switch' => [
                'route' => 'docs.react.switch.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Switch>',
                'installSlug' => 'switch',
                'heroPreview' => [
                    'demo' => 'switch-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Switch } from 'vibeui';

export function SwitchOverview() {
  const [mfa, setMfa] = useState(true);
  return <Switch label="Enforce WebAuthn" description="Require security keys for admin actions." checked={mfa} onCheckedChange={setMfa} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.switch.usage.desc',
                    'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function Example() {
  return <Switch label="Email notifications" defaultChecked />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.switch.sections.variants.title',
                        'descKey' => 'components.switch.sections.variants.desc',
                        'demo' => 'switch-variants',
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      <Switch variant="primary" label="Primary" defaultChecked />
      <Switch variant="success" label="Success" defaultChecked />
      <Switch variant="warning" label="Warning" defaultChecked />
      <Switch variant="danger" label="Danger" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.switch.sections.sizes.title',
                        'descKey' => 'components.switch.sections.sizes.desc',
                        'demo' => 'switch-sizes',
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchSizes() {
  return (
    <div className="space-y-3">
      <Switch size="xs" label="xs" defaultChecked />
      <Switch size="md" label="md" defaultChecked />
      <Switch size="xl" label="xl" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'placements',
                        'titleKey' => 'components.switch.sections.placement.title',
                        'descKey' => 'components.switch.sections.placement.desc',
                        'demo' => 'switch-placement',
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchPlacement() {
  return (
    <div className="space-y-4 max-w-md">
      <Switch label="Right Label" labelPlacement="right" defaultChecked />
      <Switch label="Left Label" labelPlacement="left" defaultChecked />
      <Switch label="Justified Row" labelPlacement="justify" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'thumb-states',
                        'titleKey' => 'components.switch.sections.thumb.title',
                        'descKey' => 'components.switch.sections.thumb.desc',
                        'demo' => 'switch-thumb-states',
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchThumbStates() {
  return (
    <div className="space-y-4">
      <Switch label="Custom Thumb Badge" thumbContent={<span className="text-[8px] font-bold">ON</span>} defaultChecked />
      <Switch label="Compliance Error" error="Must enable hardware 2FA." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'group',
                        'titleKey' => 'components.switch.sections.group.title',
                        'descKey' => 'components.switch.sections.group.desc',
                        'demo' => 'switch-group',
                        'code' => <<<'TSX'
import { Card, Switch, SwitchGroup, SwitchGroupAll } from 'vibeui';

export function SwitchGroupExample() {
  return (
    <div className="space-y-6">
      <SwitchGroup label="Notification Channels" checkAll checkAllLabel="Enable all channels" orientation="grid" columns={2} defaultValue={['email', 'push']}>
        <Switch value="email" label="Email" />
        <Switch value="push" label="Push" />
        <Switch value="sms" label="SMS Alerts" />
        <Switch value="webhook" label="Webhooks" />
      </SwitchGroup>

      <Card>
        <SwitchGroup>
          <SwitchGroupAll variant="success" labelPlacement="justify" label="Enable all security guards" />
          <Switch labelPlacement="justify" label="Daily Session Audits" defaultChecked />
          <Switch labelPlacement="justify" label="API Token Creation" />
        </SwitchGroup>
      </Card>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.switch.sections.form_test.title',
                        'descKey' => 'components.switch.sections.form_test.desc',
                        'demo' => 'switch-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Switch, VibeForm, useVibeToast } from 'vibeui';

export function FlagsForm() {
  const toast = useVibeToast();
  const [audit, setAudit] = useState(true);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Flags saved'); }}>
      <Switch name="audit" label="Enable Audit Stream" labelPlacement="justify" checked={audit} onCheckedChange={setAudit} />
      <FormActions>
        <Button type="submit" variant="primary">Save Flags</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['label', 'ReactNode', '—', 'components.switch.props.label'],
                    ['description', 'ReactNode', '—', 'components.switch.props.description'],
                    ['error', 'string | boolean | null', 'null', 'components.switch.props.error'],
                    ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'components.switch.props.labelPlacement'],
                    ['thumbContent', 'ReactNode', '—', 'components.switch.props.thumbContent'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.switch.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.switch.props.size'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'components.switch.props.onCheckedChange'],
                    ['disabled', 'boolean', 'false', 'components.switch.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.switch.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.switch.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'switch-group',
                        'titleKey' => 'components.switch.propGroups.group.title',
                        'descKey' => 'components.switch.propGroups.group.desc',
                        'items' => [
                            ['label', 'ReactNode', '—', 'components.switch.propGroups.group.props.label'],
                            ['legend', 'ReactNode', '—', 'components.switch.propGroups.group.props.legend'],
                            ['description', 'ReactNode', '—', 'components.switch.propGroups.group.props.description'],
                            ['orientation', "'vertical' | 'horizontal' | 'grid'", "'vertical'", 'components.switch.propGroups.group.props.orientation'],
                            ['columns', '1 | 2 | 3 | 4', '2', 'components.switch.propGroups.group.props.columns'],
                            ['required', 'boolean', 'false', 'components.switch.propGroups.group.props.required'],
                            ['disabled', 'boolean', 'false', 'components.switch.propGroups.group.props.disabled'],
                            ['value', 'string[]', '—', 'components.switch.propGroups.group.props.value'],
                            ['defaultValue', 'string[]', '—', 'components.switch.propGroups.group.props.defaultValue'],
                            ['onValueChange', '(values: string[]) => void', '—', 'components.switch.propGroups.group.props.onValueChange'],
                            ['checkAll', 'boolean | string', 'false', 'components.switch.propGroups.group.props.checkAll'],
                            ['checkAllLabel', 'ReactNode', '—', 'components.switch.propGroups.group.props.checkAllLabel'],
                            ['checkAllDescription', 'ReactNode', '—', 'components.switch.propGroups.group.props.checkAllDescription'],
                            ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.switch.propGroups.group.props.variant'],
                            ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.switch.propGroups.group.props.size'],
                            ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'components.switch.propGroups.group.props.labelPlacement'],
                            ['error', 'string | boolean | null', 'null', 'components.switch.propGroups.group.props.error'],
                        ],
                    ],
                    [
                        'id' => 'switch-group-all',
                        'titleKey' => 'components.switch.propGroups.all.title',
                        'descKey' => 'components.switch.propGroups.all.desc',
                        'items' => [
                            ['label', 'ReactNode', "'Select all'", 'components.switch.propGroups.all.props.label'],
                        ],
                    ],
                ],
            ],

            'range' => [
                'route' => 'docs.react.range.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Range>',
                'installSlug' => 'range',
                'heroPreview' => [
                    'demo' => 'range-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Range } from 'vibeui';

export function RangeOverview() {
  const [priceWindow, setPriceWindow] = useState<number | [number, number]>([250, 750]);
  return <Range label="Price Window" min={0} max={1000} step={50} valuePrefix="$" value={priceWindow} onValueChange={setPriceWindow} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.range.usage.desc',
                    'code' => <<<'TSX'
import { Range } from 'vibeui';

export function Example() {
  return <Range label="Volume" min={0} max={100} defaultValue={65} valueSuffix="%" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.range.sections.variants.title',
                        'descKey' => 'components.range.sections.variants.desc',
                        'demo' => 'range-variants',
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeVariants() {
  return (
    <div className="space-y-4 max-w-md">
      <Range variant="primary" label="Primary" defaultValue={65} />
      <Range variant="success" label="Success" defaultValue={80} />
      <Range variant="warning" label="Warning" defaultValue={45} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.range.sections.sizes.title',
                        'descKey' => 'components.range.sections.sizes.desc',
                        'demo' => 'range-sizes',
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeSizes() {
  return (
    <div className="space-y-4 max-w-md">
      <Range size="xs" label="xs" defaultValue={40} />
      <Range size="md" label="md" defaultValue={60} />
      <Range size="xl" label="xl" defaultValue={80} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'marks-affixes',
                        'titleKey' => 'components.range.sections.marks.title',
                        'descKey' => 'components.range.sections.marks.desc',
                        'demo' => 'range-marks-affixes',
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeMarks() {
  return (
    <Range
      label="CPU Throttle Limit"
      min={0}
      max={100}
      step={25}
      valueSuffix="%"
      marks={['0%', '25%', '50%', '75%', '100%']}
      defaultValue={50}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.range.sections.states.title',
                        'descKey' => 'components.range.sections.states.desc',
                        'demo' => 'range-states',
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeStates() {
  return (
    <div className="space-y-4 max-w-md">
      <Range label="Invalid Quota Range" defaultValue={95} error="Allocation cannot exceed 90%." />
      <Range label="Locked Quota" defaultValue={50} disabled />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.range.sections.form_test.title',
                        'descKey' => 'components.range.sections.form_test.desc',
                        'demo' => 'range-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Range, VibeForm, useVibeToast } from 'vibeui';

export function ThresholdForm() {
  const toast = useVibeToast();
  const [range, setRange] = useState<number | [number, number]>([25, 75]);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Thresholds applied'); }}>
      <Range name="concurrency" label="Target Utilization" valueSuffix="%" value={range} onValueChange={setRange} />
      <FormActions>
        <Button type="submit" variant="primary">Apply Filter</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.range.props.id'],
                    ['name', 'string', '—', 'components.range.props.name'],
                    ['min', 'number', '0', 'components.range.props.min'],
                    ['max', 'number', '100', 'components.range.props.max'],
                    ['step', 'number', '1', 'components.range.props.step'],
                    ['value', 'number | [number, number]', '—', 'components.range.props.value'],
                    ['defaultValue', 'number | [number, number]', '50', 'components.range.props.defaultValue'],
                    ['onValueChange', '(value: number | [number, number]) => void', '—', 'components.range.props.onValueChange'],
                    ['showValue', 'boolean', 'true', 'components.range.props.showValue'],
                    ['valuePrefix', 'string', "''", 'components.range.props.valuePrefix'],
                    ['valueSuffix', 'string', "''", 'components.range.props.valueSuffix'],
                    ['marks', 'boolean | string[]', 'false', 'components.range.props.marks'],
                    ['checkpoints', 'number[]', '—', 'components.range.props.checkpoints'],
                    ['strict', 'boolean', 'false', 'components.range.props.strict'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.range.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.range.props.size'],
                    ['label', 'ReactNode', '—', 'components.range.props.label'],
                    ['description', 'ReactNode', '—', 'components.range.props.description'],
                    ['info', 'ReactNode', '—', 'components.range.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.range.props.error'],
                    ['disabled', 'boolean', 'false', 'components.range.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.range.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.range.props.className'],
                ],
            ],

            'date-time' => [
                'route' => 'docs.react.date-time.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<DateTime>',
                'installSlug' => 'date-time',
                'heroPreview' => [
                    'demo' => 'date-time-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { DateTime } from 'vibeui';

export function DateTimeOverview() {
  const [date, setDate] = useState<string | string[]>('2026-12-09');
  return <DateTime label="Release Date" type="single" presets clearable value={date} onValueChange={setDate} />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.date-time.usage.desc',
                    'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function Example() {
  return <DateTime name="publish_at" label="Publish Date" presets />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.date-time.sections.modes.title',
                        'descKey' => 'components.date-time.sections.modes.desc',
                        'previews' => [
                            ['title' => 'type="single"', 'demo' => 'date-time-mode-single', 'code' => '<DateTime type="single" label="Single Date" defaultValue="2026-12-09" />'],
                            ['title' => 'type="datetime"', 'demo' => 'date-time-mode-datetime', 'code' => '<DateTime type="datetime" time24 label="Date & Time" defaultValue="2026-12-09 14:30" />'],
                            ['title' => 'type="range"', 'demo' => 'date-time-mode-range', 'code' => '<DateTime type="range" label="Date Range" defaultValue={["2026-12-05", "2026-12-12"]} />'],
                            ['title' => 'type="multiple"', 'demo' => 'date-time-mode-multiple', 'code' => '<DateTime type="multiple" label="Multiple Dates" defaultValue={["2026-12-09", "2026-12-15"]} />'],
                            ['title' => 'type="time"', 'demo' => 'date-time-mode-time', 'code' => '<DateTime type="time" time24 label="Time Only" defaultValue="09:45" />'],
                            ['title' => 'type="month"', 'demo' => 'date-time-mode-month', 'code' => '<DateTime type="month" label="Month Selector" defaultValue="2026-12" />'],
                        ],
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.date-time.sections.variants.title',
                        'descKey' => 'components.date-time.sections.variants.desc',
                        'demo' => 'date-time-variants',
                        'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function DateTimeVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <DateTime variant="default" label="Default" defaultValue="2026-12-09" />
      <DateTime variant="primary" label="Primary" defaultValue="2026-12-09" />
      <DateTime variant="filled" label="Filled" defaultValue="2026-12-09" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.date-time.sections.sizes.title',
                        'descKey' => 'components.date-time.sections.sizes.desc',
                        'demo' => 'date-time-sizes',
                        'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function DateTimeSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <DateTime size="xs" label="xs" defaultValue="2026-12-09" />
      <DateTime size="md" label="md" defaultValue="2026-12-09" />
      <DateTime size="xl" label="xl" defaultValue="2026-12-09" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'features',
                        'titleKey' => 'components.date-time.sections.features.title',
                        'descKey' => 'components.date-time.sections.features.desc',
                        'demo' => 'date-time-features',
                        'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function DateTimeFeatures() {
  return (
    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <DateTime label="Quick Presets" presets clearable minDate="2026-01-01" maxDate="2026-12-31" defaultValue="2026-12-09" />
      <DateTime label="Inline Calendar" inline defaultValue="2026-12-15" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.date-time.sections.form_test.title',
                        'descKey' => 'components.date-time.sections.form_test.desc',
                        'demo' => 'date-time-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, DateTime, FormActions, VibeForm, useVibeToast } from 'vibeui';

export function ScheduleForm() {
  const toast = useVibeToast();
  const [at, setAt] = useState<string | string[]>('2026-12-20 09:00');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Scheduled'); }}>
      <DateTime name="deploy_at" label="Target Release Time" type="datetime" time24 clearable value={at} onValueChange={setAt} />
      <FormActions>
        <Button type="submit" variant="primary">Schedule Window</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.date-time.props.id'],
                    ['name', 'string', '—', 'components.date-time.props.name'],
                    ['type', "'single' | 'datetime' | 'range' | 'datetime-range' | 'multiple' | 'time' | 'time-range' | 'month'", "'single'", 'components.date-time.props.type'],
                    ['value', 'string | string[]', '—', 'components.date-time.props.value'],
                    ['defaultValue', 'string | string[]', "''", 'components.date-time.props.defaultValue'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'components.date-time.props.onValueChange'],
                    ['placeholder', 'string', '—', 'components.date-time.props.placeholder'],
                    ['minDate', 'string', '—', 'components.date-time.props.minDate'],
                    ['maxDate', 'string', '—', 'components.date-time.props.maxDate'],
                    ['clearable', 'boolean', 'true', 'components.date-time.props.clearable'],
                    ['presets', 'boolean', 'false', 'components.date-time.props.presets'],
                    ['inline', 'boolean', 'false', 'components.date-time.props.inline'],
                    ['time24', 'boolean', 'true', 'components.date-time.props.time24'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.date-time.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.date-time.props.size'],
                    ['label', 'ReactNode', '—', 'components.date-time.props.label'],
                    ['description', 'ReactNode', '—', 'components.date-time.props.description'],
                    ['info', 'ReactNode', '—', 'components.date-time.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.date-time.props.error'],
                    ['disabled', 'boolean', 'false', 'components.date-time.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.date-time.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.date-time.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.date-time.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.date-time.props.className'],
                ],
            ],

            'editable' => [
                'route' => 'docs.react.editable.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Editable>',
                'installSlug' => 'editable',
                'heroPreview' => [
                    'demo' => 'editable-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Editable } from 'vibeui';

export function EditableOverview() {
  const [title, setTitle] = useState('Click to Edit Text');
  return <Editable label="Heading" value={title} onValueChange={setTitle} actions />;
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.editable.usage.desc',
                    'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function Example() {
  return <Editable label="Title" defaultValue="Click to rename" actions />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.editable.sections.variants.title',
                        'descKey' => 'components.editable.sections.variants.desc',
                        'demo' => 'editable-variants',
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <Editable variant="ghost" label="ghost" defaultValue="Ghost display" />
      <Editable variant="outline" label="outline" defaultValue="Outline border" />
      <Editable variant="underline" label="underline" defaultValue="Dashed underline" />
      <Editable variant="flush" label="flush" defaultValue="Flush inline" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.editable.sections.sizes.title',
                        'descKey' => 'components.editable.sections.sizes.desc',
                        'demo' => 'editable-sizes',
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Editable size="xs" variant="outline" label="xs" defaultValue="Extra small" />
      <Editable size="md" variant="outline" label="md" defaultValue="Medium" />
      <Editable size="xl" variant="outline" label="xl" defaultValue="Extra large" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'types',
                        'titleKey' => 'components.editable.sections.types.title',
                        'descKey' => 'components.editable.sections.types.desc',
                        'demo' => 'editable-types',
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableTypes() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Editable label="Email" type="email" defaultValue="ops@teknovate.id" />
      <Editable label="Number" type="number" defaultValue="42" />
      <Editable label="Date" type="date" defaultValue="2026-12-09" />
      <Editable label="Select" type="select" defaultValue="active" options={[{ value: 'active', label: 'Active' }, { value: 'paused', label: 'Paused' }]} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'triggers',
                        'titleKey' => 'components.editable.sections.triggers.title',
                        'descKey' => 'components.editable.sections.triggers.desc',
                        'demo' => 'editable-triggers',
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableTriggers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
      <Editable label="Single Click" trigger="click" defaultValue="Click once" />
      <Editable label="Double Click" trigger="dblclick" variant="outline" defaultValue="Double click" />
      <Editable label="Async Save" trigger="button" actions onSave={async (v) => await saveApi(v)} defaultValue="Promise save" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'contextual',
                        'titleKey' => 'components.editable.sections.contextual.title',
                        'descKey' => 'components.editable.sections.contextual.desc',
                        'demo' => 'editable-contextual',
                        'code' => <<<'TSX'
import { Card, CardContent, CardHeader, CardTitle, Editable } from 'vibeui';

export function TaskInlineCard() {
  return (
    <Card>
      <CardHeader>
        <CardTitle><Editable variant="underline" size="lg" defaultValue="Migrate Axum Auth" /></CardTitle>
      </CardHeader>
      <CardContent>
        <Editable label="Due Date" type="date" defaultValue="2026-12-18" />
      </CardContent>
    </Card>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['id', 'string', 'React.useId()', 'components.editable.props.id'],
                    ['name', 'string', '—', 'components.editable.props.name'],
                    ['value', 'string', '—', 'components.editable.props.value'],
                    ['defaultValue', 'string', "''", 'components.editable.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.editable.props.onValueChange'],
                    ['onSave', '(value: string) => void | Promise<void>', '—', 'components.editable.props.onSave'],
                    ['type', "'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'datetime' | 'time' | 'textarea' | 'select'", "'text'", 'components.editable.props.type'],
                    ['options', 'EditableOption[]', '[]', 'components.editable.props.options'],
                    ['variant', "'ghost' | 'outline' | 'underline' | 'flush'", "'ghost'", 'components.editable.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.editable.props.size'],
                    ['trigger', "'click' | 'dblclick' | 'button'", "'click'", 'components.editable.props.trigger'],
                    ['actions', 'boolean', 'false', 'components.editable.props.actions'],
                    ['native', 'boolean', 'false', 'components.editable.props.native'],
                    ['block', 'boolean', 'false', 'components.editable.props.block'],
                    ['searchable', 'boolean', 'false', 'components.editable.props.searchable'],
                    ['clearable', 'boolean', 'false', 'components.editable.props.clearable'],
                    ['saveOnBlur', 'boolean', 'true', 'components.editable.props.saveOnBlur'],
                    ['submitOnEnter', 'boolean', 'true', 'components.editable.props.submitOnEnter'],
                    ['placeholder', 'string', "'Enter value...'", 'components.editable.props.placeholder'],
                    ['emptyText', 'string', "'Click to edit'", 'components.editable.props.emptyText'],
                    ['label', 'ReactNode', '—', 'components.editable.props.label'],
                    ['description', 'ReactNode', '—', 'components.editable.props.description'],
                    ['error', 'string | boolean | null', 'null', 'components.editable.props.error'],
                    ['disabled', 'boolean', 'false', 'components.editable.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.editable.props.readOnly'],
                    ['wrapperClassName', 'string', '—', 'components.editable.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.editable.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'editable-option',
                        'titleKey' => 'components.editable.propGroups.option.title',
                        'descKey' => 'components.editable.propGroups.option.desc',
                        'headersKey' => 'components.editable.propGroups.option.headers',
                        'items' => [
                            ['value', 'string', 'components.editable.propGroups.option.items.value'],
                            ['label', 'string', 'components.editable.propGroups.option.items.label'],
                        ],
                    ],
                ],
            ],

            'dynamic-form' => [
                'route' => 'docs.react.dynamic-form.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<DynamicForm>',
                'installSlug' => 'dynamic-form',
                'heroPreview' => [
                    'demo' => 'dynamic-form-overview',
                    'code' => <<<'TSX'
import { DynamicForm } from 'vibeui';

export function DynamicOverview() {
  return (
    <DynamicForm
      label="Environment Variables"
      fields={[{ name: 'key', label: 'Key' }, { name: 'value', label: 'Value' }]}
      defaultItems={[{ id: '1', key: 'APP_ENV', value: 'production' }]}
      allowReorder
      allowDuplicate
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.dynamic-form.usage.desc',
                    'code' => <<<'TSX'
import { DynamicForm } from 'vibeui';

export function Example() {
  return (
    <DynamicForm
      label="Environment Variables"
      fields={[{ name: 'key', label: 'Key' }, { name: 'value', label: 'Value' }]}
    />
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.dynamic-form.sections.variants.title',
                        'descKey' => 'components.dynamic-form.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="card"', 'demo' => 'dynamic-form-variant-card', 'code' => '<DynamicForm variant="card" fields={[{ name: \'key\', label: \'Key\' }, { name: \'value\', label: \'Value\' }]} defaultItems={[{ id: \'1\', key: \'APP_ENV\', value: \'production\' }]} />'],
                            ['title' => 'variant="bordered"', 'demo' => 'dynamic-form-variant-bordered', 'code' => '<DynamicForm variant="bordered" fields={[{ name: \'key\', label: \'Key\' }, { name: \'value\', label: \'Value\' }]} defaultItems={[{ id: \'1\', key: \'APP_ENV\', value: \'production\' }]} />'],
                            ['title' => 'variant="table"', 'demo' => 'dynamic-form-variant-table', 'code' => '<DynamicForm variant="table" fields={[{ name: \'key\', label: \'Key\' }, { name: \'value\', label: \'Value\' }]} defaultItems={[{ id: \'1\', key: \'APP_ENV\', value: \'production\' }]} />'],
                            ['title' => 'variant="ghost"', 'demo' => 'dynamic-form-variant-ghost', 'code' => '<DynamicForm variant="ghost" fields={[{ name: \'key\', label: \'Key\' }, { name: \'value\', label: \'Value\' }]} defaultItems={[{ id: \'1\', key: \'APP_ENV\', value: \'production\' }]} />'],
                        ],
                    ],
                    [
                        'id' => 'custom-render',
                        'titleKey' => 'components.dynamic-form.sections.custom_render.title',
                        'descKey' => 'components.dynamic-form.sections.custom_render.desc',
                        'demo' => 'dynamic-form-custom-render',
                        'code' => <<<'TSX'
import { DynamicForm, Input, Select } from 'vibeui';

export function CustomRepeater() {
  return (
    <DynamicForm
      label="Route Policies"
      defaultItems={[{ id: 'r1', method: 'POST', path: '/api/hooks' }]}
      renderItem={(item, idx, updateItem) => (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <Select label={`Rule #${idx + 1}`} value={String(item.method)} onValueChange={(v) => updateItem({ method: String(v) })} options={[{ value: 'GET', label: 'GET' }, { value: 'POST', label: 'POST' }]} />
          <div className="sm:col-span-2">
            <Input label="Path" value={String(item.path)} onChange={(e) => updateItem({ path: e.currentTarget.value })} />
          </div>
        </div>
      )}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'controls',
                        'titleKey' => 'components.dynamic-form.sections.controls.title',
                        'descKey' => 'components.dynamic-form.sections.controls.desc',
                        'demo' => 'dynamic-form-controls',
                        'code' => <<<'TSX'
import { DynamicForm } from 'vibeui';

export function RepeaterBounds() {
  return (
    <DynamicForm
      label="Emergency Contacts"
      min={0}
      max={3}
      collapsible
      addText="Add Contact"
      emptyTitle="No Contacts Yet"
      fields={[{ name: 'email', label: 'Email', type: 'email' }]}
      defaultItems={[]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.dynamic-form.sections.form_test.title',
                        'descKey' => 'components.dynamic-form.sections.form_test.desc',
                        'demo' => 'dynamic-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, DynamicForm, FormActions, VibeForm, useVibeToast, type DynamicFormItem } from 'vibeui';

export function HeadersForm() {
  const toast = useVibeToast();
  const [items, setItems] = useState<DynamicFormItem[]>([{ id: '1', header: 'Authorization', value: 'Bearer token_live' }]);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Deployed'); }}>
      <DynamicForm items={items} onItemsChange={setItems} fields={[{ name: 'header', label: 'Header' }, { name: 'value', label: 'Value' }]} />
      <FormActions>
        <Button type="submit" variant="primary">Deploy Webhook</Button>
      </FormActions>
    </VibeForm>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['name', 'string', '—', 'components.dynamic-form.props.name'],
                    ['items', 'DynamicFormItem[]', '—', 'components.dynamic-form.props.items'],
                    ['defaultItems', 'DynamicFormItem[]', '[{ id }]', 'components.dynamic-form.props.defaultItems'],
                    ['onItemsChange', '(items: DynamicFormItem[]) => void', '—', 'components.dynamic-form.props.onItemsChange'],
                    ['fields', 'DynamicFormFieldSchema[]', 'Key/Value schema', 'components.dynamic-form.props.fields'],
                    ['renderItem', '(item, index, updateItem) => ReactNode', '—', 'components.dynamic-form.props.renderItem'],
                    ['createItem', '() => DynamicFormItem', 'auto id factory', 'components.dynamic-form.props.createItem'],
                    ['min', 'number', '0', 'components.dynamic-form.props.min'],
                    ['max', 'number', '—', 'components.dynamic-form.props.max'],
                    ['allowReorder', 'boolean', 'true', 'components.dynamic-form.props.allowReorder'],
                    ['allowDuplicate', 'boolean', 'true', 'components.dynamic-form.props.allowDuplicate'],
                    ['collapsible', 'boolean', 'false', 'components.dynamic-form.props.collapsible'],
                    ['variant', "'card' | 'bordered' | 'table' | 'ghost'", "'card'", 'components.dynamic-form.props.variant'],
                    ['addText', 'string', "'Add row'", 'components.dynamic-form.props.addText'],
                    ['emptyTitle', 'string', "'No entries yet'", 'components.dynamic-form.props.emptyTitle'],
                    ['emptyDescription', 'string', "'Add a new item to start building this collection.'", 'components.dynamic-form.props.emptyDescription'],
                    ['label', 'ReactNode', '—', 'components.dynamic-form.props.label'],
                    ['description', 'ReactNode', '—', 'components.dynamic-form.props.description'],
                    ['error', 'string | boolean | null', 'null', 'components.dynamic-form.props.error'],
                    ['className', 'string', '—', 'components.dynamic-form.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'dynamic-schema',
                        'titleKey' => 'components.dynamic-form.propGroups.schema.title',
                        'descKey' => 'components.dynamic-form.propGroups.schema.desc',
                        'headersKey' => 'components.dynamic-form.propGroups.schema.headers',
                        'items' => [
                            ['DynamicFormFieldSchema.name', 'string', 'components.dynamic-form.propGroups.schema.items.schema_name'],
                            ['DynamicFormFieldSchema.label', 'string', 'components.dynamic-form.propGroups.schema.items.schema_label'],
                            ['DynamicFormFieldSchema.type', "'text' | 'email' | 'number' | 'url'", 'components.dynamic-form.propGroups.schema.items.schema_type'],
                            ['DynamicFormItem.id', 'string', 'components.dynamic-form.propGroups.schema.items.item_id'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
