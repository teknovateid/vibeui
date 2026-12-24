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
                    'titleKey' => 'components.input.hero_preview_title',
                    'demo' => 'input-overview',
                    'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputOverview() {
  return (
    <div className="w-full max-w-sm">
      <Input
        name="email"
        type="email"
        label="Email Address"
        placeholder="name@company.com"
        info="We will never share your email with third parties."
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input.usage.desc',
                    'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function Example() {
  return <Input name="email" type="email" label="Email" placeholder="name@example.com" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.input.sections.basic_usage.title',
                        'descKey' => 'components.input.sections.basic_usage.desc',
                        'previewTitleKey' => 'components.input.sections.basic_usage.preview_title',
                        'demo' => 'input-basic-usage',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function BasicInput() {
  return <Input name="full_name" label="Full Name" placeholder="John Doe" />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input.sections.variants.title',
                        'descKey' => 'components.input.sections.variants.desc',
                        'previewTitleKey' => 'components.input.sections.variants.preview_title',
                        'demo' => 'input-variants',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputVariants() {
  return (
    <div className="w-full max-w-sm space-y-4">
      <Input variant="primary" label="Primary (Default)" placeholder="Standard primary focus..." />
      <Input variant="outline" label="Outline" placeholder="Clean neutral outline..." />
      <Input variant="filled" label="Filled" placeholder="Subtle shaded background..." />
      <Input variant="flush" label="Flush" placeholder="Underline flush input..." />
      <Input variant="ghost" label="Ghost" placeholder="Hover for subtle field tint..." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input.sections.sizes.title',
                        'descKey' => 'components.input.sections.sizes.desc',
                        'previewTitleKey' => 'components.input.sections.sizes.preview_title',
                        'demo' => 'input-sizes',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputSizes() {
  return (
    <div className="space-y-4 max-w-sm">
      <Input size="xs" label="Extra Small (xs)" placeholder="h-7 text-xs" />
      <Input size="sm" label="Small (sm)" placeholder="h-8 text-xs" />
      <Input size="md" label="Medium (md - Default)" placeholder="h-9 text-sm" />
      <Input size="lg" label="Large (lg)" placeholder="h-10 text-sm" />
      <Input size="xl" label="Extra Large (xl)" placeholder="h-11 text-base" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'addons',
                        'titleKey' => 'components.input.sections.addons.title',
                        'descKey' => 'components.input.sections.addons.desc',
                        'previewTitleKey' => 'components.input.sections.addons.preview_title',
                        'demo' => 'input-addons',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputAddons() {
  return (
    <div className="w-full max-w-sm space-y-4">
      <Input label="Search" leadingIcon={<SearchIcon />} placeholder="Search documents..." />
      <Input type="email" label="Email" trailingIcon={<MailIcon />} placeholder="name@email.com" />
      <Input label="Website URL" placeholder="example" prefix="https://" suffix=".com" />
      <Input label="Monthly Price" type="number" placeholder="99" prefix="$" suffix="/month" />
      <Input type="password" label="Account Password" viewable defaultValue="secret-token-2026" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'pill',
                        'titleKey' => 'components.input.sections.pill.title',
                        'descKey' => 'components.input.sections.pill.desc',
                        'previewTitleKey' => 'components.input.sections.pill.preview_title',
                        'demo' => 'input-pill',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputPill() {
  return (
    <div className="w-full max-w-sm space-y-4">
      <Input className="rounded-full" label="Search" leadingIcon={<SearchIcon />} placeholder="Search articles..." />
      <Input className="rounded-full" variant="filled" label="Filled Pill" placeholder="Rounded filled..." />
      <Input className="rounded-full" variant="outline" label="Outline Pill" placeholder="Rounded outline..." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'helpers',
                        'titleKey' => 'components.input.sections.helpers.title',
                        'descKey' => 'components.input.sections.helpers.desc',
                        'previewTitleKey' => 'components.input.sections.helpers.preview_title',
                        'demo' => 'input-helpers',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputHelpers() {
  return (
    <Input
      name="work_email"
      type="email"
      label="Work Email"
      description="Please use your active company email address."
      info="Used only for account notifications."
      placeholder="work@company.com"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'validation',
                        'titleKey' => 'components.input.sections.validation.title',
                        'descKey' => 'components.input.sections.validation.desc',
                        'previewTitleKey' => 'components.input.sections.validation.preview_title',
                        'demo' => 'input-validation',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputValidation() {
  return (
    <div className="w-full max-w-sm space-y-4">
      <Input name="password" type="password" label="Password" defaultValue="12345" error="Input validation failed. Please review your entry." />
      <Input name="phone" label="Phone Number" error="Input validation failed. Please review your entry." placeholder="+1 (555) 000-0000" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.input.sections.states.title',
                        'descKey' => 'components.input.sections.states.desc',
                        'previewTitleKey' => 'components.input.sections.states.preview_title',
                        'demo' => 'input-states',
                        'code' => <<<'TSX'
import { Input } from '@teknovate/vibeui';

export function InputStates() {
  return (
    <div className="w-full max-w-sm space-y-4">
      <Input label="Disabled Account ID" defaultValue="USR-994821" disabled />
      <Input label="Readonly Reference Code" defaultValue="VIBE-REF-2025" readOnly />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'inertia',
                        'titleKey' => 'components.input.sections.inertia.title',
                        'descKey' => 'components.input.sections.inertia.desc',
                        'previewTitleKey' => 'components.input.sections.inertia.preview_title',
                        'demo' => 'input-inertia',
                        'code' => <<<'TSX'
import { useForm } from '@inertiajs/react';
import { Input, normalizeInertiaError } from '@teknovate/vibeui';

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
                        'previewTitleKey' => 'components.input.sections.form_test.preview_title',
                        'demo' => 'input-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, Card, CardContent, CardFooter, CardHeader, Input, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function AccountRegistrationForm() {
  const toast = useVibeToast();
  const [username, setUsername] = useState('johndoe');
  const [email, setEmail] = useState('john@example.com');

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Account saved'); }} className="max-w-lg mx-auto">
      <Card>
        <CardHeader><h4 className="font-semibold">Account Registration Form</h4></CardHeader>
        <CardContent className="space-y-4">
          <Input name="username" label="Username" required value={username} onChange={(e) => setUsername(e.currentTarget.value)} />
          <Input name="email" type="email" label="Email Address" required value={email} onChange={(e) => setEmail(e.currentTarget.value)} />
          <Input name="phone" label="Phone Number" prefix="+62" defaultValue="812-9876-5432" />
          <Input name="budget" label="Monthly Budget" prefix="Rp" suffix=",00" defaultValue="25.000.000" />
        </CardContent>
        <CardFooter>
          <Button type="submit" variant="primary" className="w-full">Submit Account Data</Button>
        </CardFooter>
      </Card>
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
                    ['errorName', 'string', '—', 'components.input.props.errorName'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input.props.variant'],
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
                    'titleKey' => 'components.input-otp.hero_preview_title',
                    'demo' => 'input-otp-overview',
                    'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function OtpOverview() {
  return (
    <InputOtp
      name="otp"
      label="Security Verification Code"
      length={6}
      separator="-"
      useWebOtp
      info='Tip: Copy "829103" and paste directly into the first box.'
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-otp.usage.desc',
                    'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function Example() {
  return <InputOtp name="otp" label="Verification Code" length={6} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-otp.sections.sizes.title',
                        'descKey' => 'components.input-otp.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-otp.sections.sizes.preview_title',
                        'demo' => 'input-otp-sizes',
                        'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function OtpSizes() {
  return (
    <div className="space-y-4">
      <InputOtp size="xs" label='size="xs"' length={4} />
      <InputOtp size="sm" label='size="sm"' length={4} />
      <InputOtp size="md" label='size="md" (Default)' length={4} />
      <InputOtp size="lg" label='size="lg"' length={4} />
      <InputOtp size="xl" label='size="xl"' length={4} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-otp.sections.variants.title',
                        'descKey' => 'components.input-otp.sections.variants.desc',
                        'previewTitleKey' => 'components.input-otp.sections.variants.preview_title',
                        'demo' => 'input-otp-variants',
                        'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function OtpVariants() {
  return (
    <div className="space-y-4">
      <InputOtp variant="primary" label="Primary (Default)" length={4} />
      <InputOtp variant="outline" label="Outline" length={4} />
      <InputOtp variant="filled" label="Filled" length={4} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'mask',
                        'titleKey' => 'components.input-otp.sections.mask.title',
                        'descKey' => 'components.input-otp.sections.mask.desc',
                        'previewTitleKey' => 'components.input-otp.sections.mask.preview_title',
                        'demo' => 'input-otp-mask',
                        'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function MaskedSecurityPin() {
  return (
    <InputOtp
      name="security_pin"
      label="Enter Transaction PIN (6 Digits)"
      length={6}
      mask
      info="Typed digits are automatically hidden for screen privacy."
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.input-otp.sections.modes.title',
                        'descKey' => 'components.input-otp.sections.modes.desc',
                        'previewTitleKey' => 'components.input-otp.sections.modes.preview_title',
                        'demo' => 'input-otp-modes',
                        'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

export function PairingCodeOtp() {
  return (
    <InputOtp
      name="pairing_code"
      label="Pairing Code"
      length={8}
      alphanumeric
      autoSubmit
      separator="-"
      onComplete={(code) => console.log('Pairing complete:', code)}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.input-otp.sections.states.title',
                        'descKey' => 'components.input-otp.sections.states.desc',
                        'previewTitleKey' => 'components.input-otp.sections.states.preview_title',
                        'demo' => 'input-otp-states',
                        'code' => <<<'TSX'
import { InputOtp } from '@teknovate/vibeui';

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
                        'previewTitleKey' => 'components.input-otp.sections.form_test.preview_title',
                        'demo' => 'input-otp-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputOtp, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function OtpChallengeForm() {
  const toast = useVibeToast();
  const [otp, setOtp] = useState('');
  const [pin, setPin] = useState('');

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Verified ${otp}`); }}>
      <InputOtp name="verification_code" label="Verification Code" length={6} separator="-" value={otp} onValueChange={setOtp} />
      <InputOtp name="security_pin" label="4-Digit PIN" length={4} mask value={pin} onValueChange={setPin} />
      <FormActions>
        <Button type="submit" variant="primary">Verify &amp; Inspect Payload</Button>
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
                    ['errorName', 'string', '—', 'components.input-otp.props.errorName'],
                    ['length', 'number', '6', 'components.input-otp.props.length'],
                    ['value', 'string', '—', 'components.input-otp.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-otp.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.input-otp.props.onValueChange'],
                    ['onComplete', '(value: string) => void', '—', 'components.input-otp.props.onComplete'],
                    ['mask', 'boolean', 'false', 'components.input-otp.props.mask'],
                    ['alphanumeric', 'boolean', 'false', 'components.input-otp.props.alphanumeric'],
                    ['separator', 'ReactNode', 'null', 'components.input-otp.props.separator'],
                    ['separatorAt', 'number', 'length / 2 (if even >= 4)', 'components.input-otp.props.separatorAt'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'default'", "'primary'", 'components.input-otp.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-otp.props.size'],
                    ['useWebOtp', 'boolean', 'false', 'components.input-otp.props.useWebOtp'],
                    ['autoSubmit', 'boolean', 'false', 'components.input-otp.props.autoSubmit'],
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
                    'titleKey' => 'components.input-currency.hero_preview_title',
                    'demo' => 'input-currency-overview',
                    'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyOverview() {
  return (
    <div className="w-full max-w-sm">
      <InputCurrency
        name="price"
        label="Product Selling Price"
        prefix="Rp"
        defaultValue="1500000"
        placeholder="0"
        info="Submitted server value: 1500000 (clean numeric)"
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-currency.usage.desc',
                    'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function Example() {
  return <InputCurrency name="price" prefix="Rp" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-currency.sections.sizes.title',
                        'descKey' => 'components.input-currency.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-currency.sections.sizes.preview_title',
                        'demo' => 'input-currency-sizes',
                        'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencySizes() {
  return (
    <div className="w-full max-w-sm space-y-3">
      <InputCurrency size="xs" defaultValue={15000} />
      <InputCurrency size="sm" defaultValue={25000} />
      <InputCurrency size="md" defaultValue={50000} />
      <InputCurrency size="lg" defaultValue={100000} />
      <InputCurrency size="xl" defaultValue={250000} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-currency.sections.variants.title',
                        'descKey' => 'components.input-currency.sections.variants.desc',
                        'previewTitleKey' => 'components.input-currency.sections.variants.preview_title',
                        'demo' => 'input-currency-variants',
                        'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyVariants() {
  return (
    <div className="w-full max-w-sm space-y-3">
      <InputCurrency variant="primary" defaultValue={50000} />
      <InputCurrency variant="outline" defaultValue={50000} />
      <InputCurrency variant="filled" defaultValue={50000} />
      <InputCurrency variant="flush" defaultValue={50000} />
      <InputCurrency variant="ghost" defaultValue={50000} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'decimals',
                        'titleKey' => 'components.input-currency.sections.decimals.title',
                        'descKey' => 'components.input-currency.sections.decimals.desc',
                        'previewTitleKey' => 'components.input-currency.sections.decimals.preview_title',
                        'demo' => 'input-currency-decimals',
                        'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyDecimals() {
  return (
    <InputCurrency
      name="shipping_fee"
      label="Shipping Fee"
      prefix="Rp"
      precision={2}
      thousandSeparator="."
      decimalSeparator=","
      defaultValue="125500.75"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'formats',
                        'titleKey' => 'components.input-currency.sections.formats.title',
                        'descKey' => 'components.input-currency.sections.formats.desc',
                        'previewTitleKey' => 'components.input-currency.sections.formats.preview_title',
                        'demo' => 'input-currency-formats',
                        'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyFormats() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputCurrency label="Monthly Subscription (USD)" prefix="$" suffix="USD" thousandSeparator="," decimalSeparator="." precision={2} defaultValue="1499.95" />
      <InputCurrency label="Credit Adjustment (EUR)" prefix="€" thousandSeparator="." decimalSeparator="," precision={2} allowNegative defaultValue="-245.50" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'integer',
                        'titleKey' => 'components.input-currency.sections.integer.title',
                        'descKey' => 'components.input-currency.sections.integer.desc',
                        'previewTitleKey' => 'components.input-currency.sections.integer.preview_title',
                        'demo' => 'input-currency-integer',
                        'code' => <<<'TSX'
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyInteger() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputCurrency label="Product Price (Integer)" integer defaultValue="150000.90" />
      <InputCurrency label="Rounded Total (Round)" integer round defaultValue="150000.90" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'callback',
                        'titleKey' => 'components.input-currency.sections.callback.title',
                        'descKey' => 'components.input-currency.sections.callback.desc',
                        'previewTitleKey' => 'components.input-currency.sections.callback.preview_title',
                        'demo' => 'input-currency-callback',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputCurrency } from '@teknovate/vibeui';

export function CurrencyLiveProof() {
  const [raw, setRaw] = useState('1500000');
  const [numeric, setNumeric] = useState<number | null>(1500000);

  return (
    <InputCurrency
      name="demo_price"
      label="Enter Test Amount"
      prefix="Rp"
      defaultValue={1500000}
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
                        'previewTitleKey' => 'components.input-currency.sections.form_test.preview_title',
                        'demo' => 'input-currency-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputCurrency, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function FinanceForm() {
  const toast = useVibeToast();
  const [budget, setBudget] = useState<number | null>(15000000);

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Budget: ${budget}`); }}>
      <InputCurrency name="project_budget" label="Project Budget" prefix="Rp" defaultValue={15000000} onValueChange={(_r, num) => setBudget(num)} />
      <InputCurrency name="unit_price" label="Unit Price" prefix="Rp" precision={2} defaultValue="250000.50" />
      <InputCurrency name="budget_usd" label="Budget (USD)" prefix="$" suffix="USD" thousandSeparator="," decimalSeparator="." defaultValue={4999} />
      <FormActions>
        <Button type="submit" variant="primary">Send &amp; Inspect Payload</Button>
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
                    ['suffix', 'ReactNode', '—', 'components.input-currency.props.suffix'],
                    ['leadingIcon', 'ReactNode', '—', 'components.input-currency.props.leadingIcon'],
                    ['trailingIcon', 'ReactNode', '—', 'components.input-currency.props.trailingIcon'],
                    ['thousandSeparator', 'string', "'.'", 'components.input-currency.props.thousandSeparator'],
                    ['decimalSeparator', 'string', "','", 'components.input-currency.props.decimalSeparator'],
                    ['precision', 'number', '0', 'components.input-currency.props.precision'],
                    ['allowNegative', 'boolean', 'false', 'components.input-currency.props.allowNegative'],
                    ['integer', 'boolean', 'false', 'components.input-currency.props.integer'],
                    ['stripDecimals', 'boolean', 'false', 'components.input-currency.props.stripDecimals'],
                    ['round', 'boolean', 'false', 'components.input-currency.props.round'],
                    ['raw', 'boolean', 'true', 'components.input-currency.props.raw'],
                    ['keepFormat', 'boolean', 'false', 'components.input-currency.props.keepFormat'],
                    ['value', 'string | number | null', '—', 'components.input-currency.props.value'],
                    ['defaultValue', 'string | number | null', "''", 'components.input-currency.props.defaultValue'],
                    ['onValueChange', '(raw: string, numeric: number | null) => void', '—', 'components.input-currency.props.onValueChange'],
                    ['placeholder', 'string', "'0'", 'components.input-currency.props.placeholder'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input-currency.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-currency.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-currency.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-currency.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-currency.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-currency.props.error'],
                    ['errorName', 'string', '—', 'components.input-currency.props.errorName'],
                    ['disabled', 'boolean', 'false', 'components.input-currency.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-currency.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-currency.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-currency.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-currency.props.className'],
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
                    'titleKey' => 'components.input-number.hero_preview_title',
                    'demo' => 'input-number-overview',
                    'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function NumberOverview() {
  return (
    <div className="w-full max-w-sm">
      <InputNumber
        name="inventory_value"
        label="Total Inventory Value"
        defaultValue={1250000}
        stepper
        info="Displays formatted 1.250.000 while posting raw 1250000 by default."
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-number.usage.desc',
                    'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function Example() {
  return <InputNumber name="stock" defaultValue={1500000} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.input-number.sections.basic_usage.title',
                        'descKey' => 'components.input-number.sections.basic_usage.desc',
                        'previewTitleKey' => 'components.input-number.sections.basic_usage.preview_title',
                        'demo' => 'input-number-basic',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function BasicNumberInput() {
  return <InputNumber name="total_visitors" label="Total Visitors" defaultValue={1250000} placeholder="0" />;
}
TSX,
                    ],
                    [
                        'id' => 'data-posting',
                        'titleKey' => 'components.input-number.sections.data_posting.title',
                        'descKey' => 'components.input-number.sections.data_posting.desc',
                        'previewTitleKey' => 'components.input-number.sections.data_posting.preview_title',
                        'demo' => 'input-number-data-posting',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function NumberDataPosting() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputNumber name="inventory_stock" label="Inventory Stock" raw defaultValue={1500000} />
      <InputNumber name="report_stock" label="Report Stock" keepFormat defaultValue={1500000} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'suffix',
                        'titleKey' => 'components.input-number.sections.suffix.title',
                        'descKey' => 'components.input-number.sections.suffix.desc',
                        'previewTitleKey' => 'components.input-number.sections.suffix.preview_title',
                        'demo' => 'input-number-suffix',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function NumberSuffixUnits() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
      <InputNumber label="Item Weight" suffix="kg" defaultValue={25} />
      <InputNumber label="Unit Quantity" suffix="pcs" defaultValue={120} />
      <InputNumber label="Discount Percentage" suffix="%" min={0} max={100} defaultValue={15} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'precision',
                        'titleKey' => 'components.input-number.sections.precision.title',
                        'descKey' => 'components.input-number.sections.precision.desc',
                        'previewTitleKey' => 'components.input-number.sections.precision.preview_title',
                        'demo' => 'input-number-precision',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function NumberPrecision() {
  return (
    <InputNumber
      name="liquid_volume"
      label="Liquid Volume"
      precision={2}
      decimalSeparator=","
      thousandSeparator="."
      suffix="L"
      defaultValue="2.50"
      placeholder="0,00"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'bounds',
                        'titleKey' => 'components.input-number.sections.bounds.title',
                        'descKey' => 'components.input-number.sections.bounds.desc',
                        'previewTitleKey' => 'components.input-number.sections.bounds.preview_title',
                        'demo' => 'input-number-bounds',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputNumber } from '@teknovate/vibeui';

export function NumberBounds() {
  const [val, setVal] = useState<number | null>(10);
  return <InputNumber name="box_count" label="Box Count (Min 1, Max 50, Step 5)" min={1} max={50} step={5} clamp stepper keyboard value={val} onValueChange={setVal} />;
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-number.sections.variants.title',
                        'descKey' => 'components.input-number.sections.variants.desc',
                        'previewTitleKey' => 'components.input-number.sections.variants.preview_title',
                        'demo' => 'input-number-variants',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

export function NumberVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputNumber variant="primary" label="Primary" defaultValue={10} stepper />
      <InputNumber variant="outline" label="Outline" defaultValue={10} stepper />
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
                        'previewTitleKey' => 'components.input-number.sections.sizes.preview_title',
                        'demo' => 'input-number-sizes',
                        'code' => <<<'TSX'
import { InputNumber } from '@teknovate/vibeui';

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
                        'id' => 'form-test',
                        'titleKey' => 'components.input-number.sections.form_test.title',
                        'descKey' => 'components.input-number.sections.form_test.desc',
                        'previewTitleKey' => 'components.input-number.sections.form_test.preview_title',
                        'demo' => 'input-number-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputNumber, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function NumberFormTest() {
  const toast = useVibeToast();
  const [stock, setStock] = useState<number | null>(1500000);
  const [qty, setQty] = useState<number | null>(15);

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Submitted (${qty})`); }}>
      <InputNumber name="inventory_stock" label="Inventory Stock (Clean Raw)" value={stock} onValueChange={setStock} />
      <InputNumber name="report_metric" label="Report Metric (keepFormat)" keepFormat defaultValue={2500} />
      <InputNumber name="order_quantity" label="Order Quantity (Stepper)" min={1} max={100} step={5} stepper clamp value={qty} onValueChange={setQty} />
      <FormActions>
        <Button type="submit" variant="primary">Submit Form &amp; Inspect Payload</Button>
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
                    ['integer', 'boolean', 'false', 'components.input-number.props.integer'],
                    ['stripDecimals', 'boolean', 'false', 'components.input-number.props.stripDecimals'],
                    ['round', 'boolean', 'false', 'components.input-number.props.round'],
                    ['raw', 'boolean', 'true', 'components.input-number.props.raw'],
                    ['keepFormat', 'boolean', 'false', 'components.input-number.props.keepFormat'],
                    ['thousandSeparator', 'string', "'.'", 'components.input-number.props.thousandSeparator'],
                    ['decimalSeparator', 'string', "','", 'components.input-number.props.decimalSeparator'],
                    ['leadingIcon', 'ReactNode', '—', 'components.input-number.props.leadingIcon'],
                    ['trailingIcon', 'ReactNode', '—', 'components.input-number.props.trailingIcon'],
                    ['prefix', 'ReactNode', '—', 'components.input-number.props.prefix'],
                    ['suffix', 'ReactNode', '—', 'components.input-number.props.suffix'],
                    ['placeholder', 'string', "'0'", 'components.input-number.props.placeholder'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input-number.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-number.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-number.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-number.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-number.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-number.props.error'],
                    ['errorName', 'string', '—', 'components.input-number.props.errorName'],
                    ['disabled', 'boolean', 'false', 'components.input-number.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-number.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-number.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-number.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-number.props.className'],
                ],
            ],

            'input-phone' => [
                'route' => 'docs.react.input.phone',
                'groupKey' => 'forms',
                'secondaryBadge' => '<InputPhone>',
                'installSlug' => 'input-phone',
                'heroPreview' => [
                    'titleKey' => 'components.input-phone.hero_preview_title',
                    'demo' => 'input-phone-overview',
                    'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function PhoneOverview() {
  return (
    <div className="w-full max-w-sm">
      <InputPhone
        name="whatsapp"
        label="Active Mobile / WhatsApp"
        country="ID"
        info="Format adapts automatically as digits are typed."
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-phone.usage.desc',
                    'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function Example() {
  return <InputPhone name="phone" label="Phone Number" country="ID" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-phone.sections.sizes.title',
                        'descKey' => 'components.input-phone.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-phone.sections.sizes.preview_title',
                        'demo' => 'input-phone-sizes',
                        'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function PhoneSizes() {
  return (
    <div className="w-full max-w-sm space-y-3">
      <InputPhone size="xs" defaultValue="081234567890" />
      <InputPhone size="sm" defaultValue="081234567890" />
      <InputPhone size="md" defaultValue="081234567890" />
      <InputPhone size="lg" defaultValue="081234567890" />
      <InputPhone size="xl" defaultValue="081234567890" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-phone.sections.variants.title',
                        'descKey' => 'components.input-phone.sections.variants.desc',
                        'previewTitleKey' => 'components.input-phone.sections.variants.preview_title',
                        'demo' => 'input-phone-variants',
                        'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function PhoneVariants() {
  return (
    <div className="w-full max-w-sm space-y-3">
      <InputPhone variant="primary" defaultValue="081234567890" />
      <InputPhone variant="outline" defaultValue="081234567890" />
      <InputPhone variant="filled" defaultValue="081234567890" />
      <InputPhone variant="flush" defaultValue="081234567890" />
      <InputPhone variant="ghost" defaultValue="081234567890" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'countries',
                        'titleKey' => 'components.input-phone.sections.countries.title',
                        'descKey' => 'components.input-phone.sections.countries.desc',
                        'previewTitleKey' => 'components.input-phone.sections.countries.preview_title',
                        'demo' => 'input-phone-countries',
                        'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function LandlineAndCountryPhone() {
  return (
    <div className="space-y-4">
      <InputPhone country="NONE" mask="(021) ####-####" label="Company Office Phone" defaultValue="0215550199" />
      <InputPhone country="SG" label="Regional Contact (SG)" defaultValue="81234567" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'clean-mode',
                        'titleKey' => 'components.input-phone.sections.clean.title',
                        'descKey' => 'components.input-phone.sections.clean.desc',
                        'previewTitleKey' => 'components.input-phone.sections.clean.preview_title',
                        'demo' => 'input-phone-clean',
                        'code' => <<<'TSX'
import { InputPhone } from '@teknovate/vibeui';

export function PhoneCleanOutput() {
  return (
    <InputPhone
      label="WhatsApp Number (Clean)"
      clean="intl"
      cleanPrefix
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
                        'previewTitleKey' => 'components.input-phone.sections.form_test.preview_title',
                        'demo' => 'input-phone-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputPhone, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function ContactPhoneForm() {
  const toast = useVibeToast();
  const [cleanPhone, setCleanPhone] = useState('');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success(`Phone: ${cleanPhone}`); }}>
      <InputPhone name="id_phone" label="Indonesia Phone (Formatted)" country="ID" defaultValue="81234567890" />
      <InputPhone name="clean_phone" label="Clean Phone (Digits Only)" country="ID" clean onValueChange={(_f, raw) => setCleanPhone(raw)} />
      <InputPhone name="us_phone" label="Custom International Mask" country="US" defaultValue="5552345678" />
      <FormActions>
        <Button type="submit" variant="primary">Save &amp; Inspect Payload</Button>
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
                    ['country', "'ID' | 'US' | 'SG' | 'MY' | 'GB' | 'JP' | 'NONE'", "'ID'", 'components.input-phone.props.country'],
                    ['mask', 'string', 'Preset mask', 'components.input-phone.props.mask'],
                    ['onCountryChange', '(countryCode: string) => void', '—', 'components.input-phone.props.onCountryChange'],
                    ['value', 'string', '—', 'components.input-phone.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-phone.props.defaultValue'],
                    ['onValueChange', '(formatted: string, rawDigits: string) => void', '—', 'components.input-phone.props.onValueChange'],
                    ['clean', "boolean | 'local' | 'intl'", 'false', 'components.input-phone.props.clean'],
                    ['cleanPrefix', 'boolean', 'true', 'components.input-phone.props.cleanPrefix'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-phone.props.size'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input-phone.props.variant'],
                    ['label', 'ReactNode', '—', 'components.input-phone.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-phone.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-phone.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-phone.props.error'],
                    ['errorName', 'string', '—', 'components.input-phone.props.errorName'],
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
                    'titleKey' => 'components.input-quantity.hero_preview_title',
                    'demo' => 'input-quantity-overview',
                    'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function QuantityOverview() {
  return (
    <div className="w-full max-w-xs">
      <InputQuantity
        name="qty"
        label="Order Quantity"
        defaultValue={1}
        min={1}
        max={99}
        description="Minimum purchase of 1 unit and maximum of 99."
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-quantity.usage.desc',
                    'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function Example() {
  return <InputQuantity name="qty" defaultValue={1} min={1} max={99} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-quantity.sections.sizes.title',
                        'descKey' => 'components.input-quantity.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.sizes.preview_title',
                        'demo' => 'input-quantity-sizes',
                        'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function QuantitySizes() {
  return (
    <div className="space-y-4 max-w-sm">
      <InputQuantity size="xs" label="XS (28px)" defaultValue={1} />
      <InputQuantity size="sm" label="SM (32px)" defaultValue={2} />
      <InputQuantity size="md" label="MD (36px)" defaultValue={4} />
      <InputQuantity size="lg" label="LG (40px)" defaultValue={8} />
      <InputQuantity size="xl" label="XL (44px)" defaultValue={16} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-quantity.sections.variants.title',
                        'descKey' => 'components.input-quantity.sections.variants.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.variants.preview_title',
                        'demo' => 'input-quantity-variants',
                        'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function QuantityVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputQuantity variant="default" label="Default" defaultValue={2} />
      <InputQuantity variant="outline" label="Outline" defaultValue={2} />
      <InputQuantity variant="filled" label="Filled" defaultValue={2} />
      <InputQuantity variant="ghost" label="Ghost" defaultValue={2} />
      <InputQuantity variant="primary" label="Primary" defaultValue={2} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'layouts',
                        'titleKey' => 'components.input-quantity.sections.layouts.title',
                        'descKey' => 'components.input-quantity.sections.layouts.desc',
                        'previews' => [
                            [
                                'titleKey' => 'components.input-quantity.sections.layouts.gap_preview',
                                'demo' => 'input-quantity-layout-gap',
                                'code' => "<InputQuantity layout=\"gap\" label=\"Standard Gap Buttons\" defaultValue={2} />\n<InputQuantity layout=\"gap\" className=\"rounded-full\" label=\"Pill & Circular Buttons\" defaultValue={3} />",
                            ],
                            [
                                'titleKey' => 'components.input-quantity.sections.layouts.subtle_preview',
                                'demo' => 'input-quantity-layout-subtle',
                                'code' => "<InputQuantity layout=\"subtle\" label=\"Subtle Controls\" defaultValue={2} />\n<InputQuantity layout=\"subtle\" className=\"rounded-full\" label=\"Subtle Pill Controls\" defaultValue={4} />",
                            ],
                            [
                                'titleKey' => 'components.input-quantity.sections.layouts.grouped_preview',
                                'demo' => 'input-quantity-layout-grouped',
                                'code' => '<InputQuantity layout="grouped" unit="units" defaultValue={3} />',
                            ],
                            [
                                'titleKey' => 'components.input-quantity.sections.layouts.stacked_preview',
                                'demo' => 'input-quantity-layout-stacked',
                                'code' => '<InputQuantity layout="stacked" unit="units" defaultValue={3} />',
                            ],
                        ],
                    ],
                    [
                        'id' => 'units',
                        'titleKey' => 'components.input-quantity.sections.units.title',
                        'descKey' => 'components.input-quantity.sections.units.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.units.preview_title',
                        'demo' => 'input-quantity-units',
                        'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function QuantityUnits() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <InputQuantity label="Order Count" unit="pcs" min={1} defaultValue={5} />
      <InputQuantity label="Coffee Beans Weight" unit="kg" step={0.5} min={0.5} defaultValue={1.5} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'bounds',
                        'titleKey' => 'components.input-quantity.sections.bounds.title',
                        'descKey' => 'components.input-quantity.sections.bounds.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.bounds.preview_title',
                        'demo' => 'input-quantity-bounds',
                        'code' => <<<'TSX'
import { InputQuantity } from '@teknovate/vibeui';

export function QuantityBounds() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <InputQuantity label="Warehouse Inventory" min={0} max={100} step={5} longPress defaultValue={10} />
      <InputQuantity label="Out of Stock" disabled defaultValue={0} />
      <InputQuantity label="Locked Allocation" readOnly defaultValue={8} />
      <InputQuantity label="Exceeded Limit" error="Maximum limit of 10 portions per order exceeded." defaultValue={12} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'cases',
                        'titleKey' => 'components.input-quantity.sections.cases.title',
                        'descKey' => 'components.input-quantity.sections.cases.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.cases.preview_title',
                        'demo' => 'input-quantity-cases',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputQuantity } from '@teknovate/vibeui';

export function CartRowSteppers() {
  const [coffeeQty, setCoffeeQty] = useState(2);
  const [guests, setGuests] = useState(2);

  return (
    <div className="space-y-3">
      <div className="flex items-center justify-between">
        <span>Iced Caramel Macchiato</span>
        <InputQuantity size="sm" layout="gap" min={1} value={coffeeQty} onValueChange={setCoffeeQty} />
      </div>
      <div className="flex items-center justify-between">
        <span>Adult Guests</span>
        <InputQuantity size="sm" layout="subtle" unit="Guests" min={1} value={guests} onValueChange={setGuests} />
      </div>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-quantity.sections.form_test.title',
                        'descKey' => 'components.input-quantity.sections.form_test.desc',
                        'previewTitleKey' => 'components.input-quantity.sections.form_test.preview_title',
                        'demo' => 'input-quantity-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputQuantity, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['layout', "'split' | 'grouped' | 'stacked' | 'gap' | 'subtle'", "'split'", 'components.input-quantity.props.layout'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'ghost'", "'default'", 'components.input-quantity.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-quantity.props.size'],
                    ['value', 'number', '—', 'components.input-quantity.props.value'],
                    ['defaultValue', 'number', '1', 'components.input-quantity.props.defaultValue'],
                    ['onValueChange', '(value: number) => void', '—', 'components.input-quantity.props.onValueChange'],
                    ['min', 'number', '0', 'components.input-quantity.props.min'],
                    ['max', 'number', '—', 'components.input-quantity.props.max'],
                    ['step', 'number', '1', 'components.input-quantity.props.step'],
                    ['allowZero', 'boolean', 'true', 'components.input-quantity.props.allowZero'],
                    ['longPress', 'boolean', 'true', 'components.input-quantity.props.longPress'],
                    ['unit', 'string', '—', 'components.input-quantity.props.unit'],
                    ['placeholder', 'string', '—', 'components.input-quantity.props.placeholder'],
                    ['label', 'ReactNode', '—', 'components.input-quantity.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-quantity.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-quantity.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-quantity.props.error'],
                    ['errorName', 'string', '—', 'components.input-quantity.props.errorName'],
                    ['required', 'boolean', 'false', 'components.input-quantity.props.required'],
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
                    'titleKey' => 'components.input-generate.hero_preview_title',
                    'demo' => 'input-generate-overview',
                    'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function GenerateOverview() {
  return (
    <div className="w-full max-w-md">
      <InputGenerate
        name="referral_code"
        label="Referral / Promo Code"
        description="Click the circular trigger button on the right to generate a new code."
        prefix="VIBE-"
        length={6}
        placeholder="Click generate..."
        copyable
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-generate.usage.desc',
                    'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function Example() {
  return <InputGenerate name="code" prefix="VIBE-" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-generate.sections.sizes.title',
                        'descKey' => 'components.input-generate.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-generate.sections.sizes.preview_title',
                        'demo' => 'input-generate-sizes',
                        'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function GenerateSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputGenerate size="xs" prefix="XS-" placeholder="Size XS" />
      <InputGenerate size="sm" prefix="SM-" placeholder="Size SM" />
      <InputGenerate size="md" prefix="MD-" placeholder="Size MD" />
      <InputGenerate size="lg" prefix="LG-" placeholder="Size LG" />
      <InputGenerate size="xl" prefix="XL-" placeholder="Size XL" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-generate.sections.variants.title',
                        'descKey' => 'components.input-generate.sections.variants.desc',
                        'previewTitleKey' => 'components.input-generate.sections.variants.preview_title',
                        'demo' => 'input-generate-variants',
                        'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function GenerateVariants() {
  return (
    <div className="space-y-3 max-w-md">
      <InputGenerate variant="primary" defaultValue="VIBE-PRIMARY" />
      <InputGenerate variant="outline" defaultValue="VIBE-OUTLINE" />
      <InputGenerate variant="filled" defaultValue="VIBE-FILLED" />
      <InputGenerate variant="flush" defaultValue="VIBE-FLUSH" />
      <InputGenerate variant="ghost" defaultValue="VIBE-GHOST" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'modes',
                        'titleKey' => 'components.input-generate.sections.modes.title',
                        'descKey' => 'components.input-generate.sections.modes.desc',
                        'previewTitleKey' => 'components.input-generate.sections.modes.preview_title',
                        'demo' => 'input-generate-modes',
                        'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function GenerateModes() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputGenerate label="Product SKU Number" generator="pattern" pattern="PRD-####-@@" />
      <InputGenerate label="License Activation Serial" generator="random" length={12} chunk={4} separator="-" />
      <InputGenerate label="Idempotency Request Key" generator="uuid" uppercase={false} />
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
                        'previewTitleKey' => 'components.input-generate.sections.affixes.preview_title',
                        'demo' => 'input-generate-affixes',
                        'code' => <<<'TSX'
import { InputGenerate } from '@teknovate/vibeui';

export function GenerateAffixes() {
  return (
    <InputGenerate
      label="Secret Signing Key"
      autoGenerate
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
                        'previewTitleKey' => 'components.input-generate.sections.form_test.preview_title',
                        'demo' => 'input-generate-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputGenerate, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['length', 'number', '8', 'components.input-generate.props.length'],
                    ['charset', "'alphanumeric' | 'numeric' | 'alphabetic' | 'uppercase' | 'lowercase' | 'hex' | string", "'alphanumeric'", 'components.input-generate.props.charset'],
                    ['pattern', 'string', '—', 'components.input-generate.props.pattern'],
                    ['prefix', 'string', '—', 'components.input-generate.props.prefix'],
                    ['suffix', 'string', '—', 'components.input-generate.props.suffix'],
                    ['chunk', 'number', '—', 'components.input-generate.props.chunk'],
                    ['separator', 'string', '—', 'components.input-generate.props.separator'],
                    ['uppercase', 'boolean', 'true', 'components.input-generate.props.uppercase'],
                    ['copyable', 'boolean', 'true', 'components.input-generate.props.copyable'],
                    ['autoGenerate', 'boolean', 'false', 'components.input-generate.props.autoGenerate'],
                    ['leadingIcon', 'ReactNode', '—', 'components.input-generate.props.leadingIcon'],
                    ['icon', 'ReactNode', '—', 'components.input-generate.props.icon'],
                    ['url', 'string', '—', 'components.input-generate.props.url'],
                    ['method', "'GET' | 'POST'", "'POST'", 'components.input-generate.props.method'],
                    ['responseKey', 'string', "'code'", 'components.input-generate.props.responseKey'],
                    ['headers', 'Record<string, string>', '—', 'components.input-generate.props.headers'],
                    ['params', 'Record<string, string>', '—', 'components.input-generate.props.params'],
                    ['checkUrl', 'string', '—', 'components.input-generate.props.checkUrl'],
                    ['checkMethod', "'GET' | 'POST'", "'GET'", 'components.input-generate.props.checkMethod'],
                    ['checkDebounce', 'number', '400', 'components.input-generate.props.checkDebounce'],
                    ['autoCheck', 'boolean', 'true', 'components.input-generate.props.autoCheck'],
                    ['checkHeaders', 'Record<string, string>', '—', 'components.input-generate.props.checkHeaders'],
                    ['value', 'string', '—', 'components.input-generate.props.value'],
                    ['defaultValue', 'string', "''", 'components.input-generate.props.defaultValue'],
                    ['onValueChange', '(value: string) => void', '—', 'components.input-generate.props.onValueChange'],
                    ['onGenerate', '(value: string) => void', '—', 'components.input-generate.props.onGenerate'],
                    ['onAvailabilityChange', '(status: InputGenerateAvailability) => void', '—', 'components.input-generate.props.onAvailabilityChange'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-generate.props.size'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input-generate.props.variant'],
                    ['label', 'ReactNode', '—', 'components.input-generate.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-generate.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-generate.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-generate.props.error'],
                    ['errorName', 'string', '—', 'components.input-generate.props.errorName'],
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
                    'titleKey' => 'components.input-multiple.hero_preview_title',
                    'demo' => 'input-multiple-overview',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { InputMultiple } from '@teknovate/vibeui';

export function MultipleOverview() {
  const [tags, setTags] = useState(['Laravel', 'React', 'Tailwind CSS']);
  return (
    <div className="w-full max-w-md">
      <InputMultiple
        name="skills"
        label="Skills & Topics"
        placeholder="Type a topic and press comma or Enter..."
        value={tags}
        onValueChange={setTags}
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-multiple.usage.desc',
                    'code' => <<<'TSX'
import { InputMultiple } from '@teknovate/vibeui';

export function Example() {
  return <InputMultiple name="skills" label="Skills & Topics" defaultValue={['Laravel', 'React']} />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-multiple.sections.sizes.title',
                        'descKey' => 'components.input-multiple.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.sizes.preview_title',
                        'demo' => 'input-multiple-sizes',
                        'code' => <<<'TSX'
import { InputMultiple } from '@teknovate/vibeui';

export function MultipleSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputMultiple size="xs" defaultValue={['Laravel', 'PHP']} />
      <InputMultiple size="sm" defaultValue={['Laravel', 'PHP']} />
      <InputMultiple size="md" defaultValue={['Laravel', 'Tailwind']} />
      <InputMultiple size="lg" defaultValue={['Laravel', 'React']} />
      <InputMultiple size="xl" defaultValue={['Laravel', 'TypeScript']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-multiple.sections.variants.title',
                        'descKey' => 'components.input-multiple.sections.variants.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.variants.preview_title',
                        'demo' => 'input-multiple-variants',
                        'code' => <<<'TSX'
import { InputMultiple } from '@teknovate/vibeui';

export function MultipleVariants() {
  return (
    <div className="space-y-3 max-w-md">
      <InputMultiple variant="primary" defaultValue={['Tag 1', 'Tag 2']} />
      <InputMultiple variant="outline" defaultValue={['Tag 1', 'Tag 2']} />
      <InputMultiple variant="filled" defaultValue={['Tag 1', 'Tag 2']} />
      <InputMultiple variant="flush" defaultValue={['Tag 1', 'Tag 2']} />
      <InputMultiple variant="ghost" defaultValue={['Tag 1', 'Tag 2']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'delimiters',
                        'titleKey' => 'components.input-multiple.sections.delimiters.title',
                        'descKey' => 'components.input-multiple.sections.delimiters.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.delimiters.preview_title',
                        'demo' => 'input-multiple-delimiters',
                        'code' => <<<'TSX'
import { InputTags } from '@teknovate/vibeui';

export function PipeDelimitedKeys() {
  return (
    <InputTags
      label="API Keys / Service Tokens"
      description="Type or paste keys delimited by '|' (pipe)."
      placeholder="Type token and press | or Enter..."
      delimiters={['Enter', '|']}
      separator="|"
      copyable
      clearable
      defaultValue={['key_live_101', 'key_live_202']}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'cycle',
                        'titleKey' => 'components.input-multiple.sections.cycle.title',
                        'descKey' => 'components.input-multiple.sections.cycle.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.cycle.preview_title',
                        'demo' => 'input-multiple-cycle',
                        'code' => <<<'TSX'
import { InputMultiple } from '@teknovate/vibeui';

export function ColorCyclingBadges() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputMultiple label="Product Categories" badgeVariant="cycle" defaultValue={['Electronics', 'Wearables', 'Audio', 'Smart Home']} />
      <InputMultiple label="Primary Badges" badgeVariant="primary" defaultValue={['Production', 'Edge CDN']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'limits',
                        'titleKey' => 'components.input-multiple.sections.limits.title',
                        'descKey' => 'components.input-multiple.sections.limits.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.limits.preview_title',
                        'demo' => 'input-multiple-limits',
                        'code' => <<<'TSX'
import { InputMultiple } from '@teknovate/vibeui';

export function MultipleLimitsAndFormats() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputMultiple label="Favorite Tags (Max 4)" max={4} min={1} allowDuplicates={false} defaultValue={['TypeScript', 'React', 'vibeui']} />
      <InputMultiple label="Tech Stack (JSON POST)" postFormat="json" clearable defaultValue={['laravel', 'react', 'typescript']} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-multiple.sections.form_test.title',
                        'descKey' => 'components.input-multiple.sections.form_test.desc',
                        'previewTitleKey' => 'components.input-multiple.sections.form_test.preview_title',
                        'demo' => 'input-multiple-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputMultiple, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function InputMultipleForm() {
  const toast = useVibeToast();
  const [skills, setSkills] = useState(['Laravel', 'React', 'Tailwind']);
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Submitted tags'); }}>
      <InputMultiple name="skills" label="Skills & Tags (Comma Separator)" value={skills} onValueChange={setSkills} />
      <InputMultiple name="tokens" label="API Tokens (Pipe Separator |)" separator="|" delimiters={['Enter', '|']} defaultValue={['pk_live_alpha', 'pk_live_beta']} />
      <FormActions>
        <Button type="submit" variant="primary">Submit Form &amp; Inspect Payload</Button>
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
                    ['postSeparator', 'string', 'separator', 'components.input-multiple.props.postSeparator'],
                    ['maxItems', 'number', '—', 'components.input-multiple.props.maxItems'],
                    ['min', 'number', '—', 'components.input-multiple.props.min'],
                    ['max', 'number', '—', 'components.input-multiple.props.max'],
                    ['allowDuplicates', 'boolean', 'false', 'components.input-multiple.props.allowDuplicates'],
                    ['caseSensitive', 'boolean', 'false', 'components.input-multiple.props.caseSensitive'],
                    ['clearable', 'boolean', 'false', 'components.input-multiple.props.clearable'],
                    ['copyable', 'boolean', 'false', 'components.input-multiple.props.copyable'],
                    ['badgeVariant', "'auto' | 'cycle' | 'default' | 'primary' | 'secondary' | 'info' | 'success' | 'warning' | 'destructive'", "'auto'", 'components.input-multiple.props.badgeVariant'],
                    ['colorCycle', 'boolean', 'true', 'components.input-multiple.props.colorCycle'],
                    ['postFormat', "'csv' | 'string' | 'array' | 'json'", "'csv'", 'components.input-multiple.props.postFormat'],
                    ['placeholder', 'string', "'Type & press Enter...'", 'components.input-multiple.props.placeholder'],
                    ['variant', "'primary' | 'outline' | 'filled' | 'flush' | 'ghost' | 'default'", "'primary'", 'components.input-multiple.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.input-multiple.props.size'],
                    ['label', 'ReactNode', '—', 'components.input-multiple.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-multiple.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-multiple.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-multiple.props.error'],
                    ['errorName', 'string', '—', 'components.input-multiple.props.errorName'],
                    ['required', 'boolean', 'false', 'components.input-multiple.props.required'],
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
                    'titleKey' => 'components.input-file.hero_preview_title',
                    'demo' => 'input-file-overview',
                    'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function FileOverview() {
  return (
    <div className="w-full max-w-md">
      <InputFile
        name="resume"
        label="Resume / CV Document"
        accept=".pdf,.docx"
        maxSize="5MB"
        hint="Supported: PDF, DOCX (Max. 5MB)"
      />
    </div>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.input-file.usage.desc',
                    'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function Example() {
  return <InputFile name="attachment" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-file.sections.sizes.title',
                        'descKey' => 'components.input-file.sections.sizes.desc',
                        'previewTitleKey' => 'components.input-file.sections.sizes.preview_title',
                        'demo' => 'input-file-sizes',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function FileSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputFile size="xs" />
      <InputFile size="sm" />
      <InputFile size="md" />
      <InputFile size="lg" />
      <InputFile size="xl" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'dropzone',
                        'titleKey' => 'components.input-file.sections.dropzone.title',
                        'descKey' => 'components.input-file.sections.dropzone.desc',
                        'previewTitleKey' => 'components.input-file.sections.dropzone.preview_title',
                        'demo' => 'input-file-variant-dropzone',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function DropzoneFile() {
  return (
    <InputFile
      variant="dropzone"
      label="Upload Supporting Document"
      hint="PNG, JPG, WebP, or PDF up to 10MB"
      maxSize="10MB"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'logo',
                        'titleKey' => 'components.input-file.sections.logo.title',
                        'descKey' => 'components.input-file.sections.logo.desc',
                        'previewTitleKey' => 'components.input-file.sections.logo.preview_title',
                        'demo' => 'input-file-logos',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function BrandLogosUpload() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputFile variant="logo" aspectRatio="horizontal" label="Primary Brand Logo" accept="image/*,.svg" />
      <InputFile variant="logo" aspectRatio="square" label="App Icon (Favicon)" accept="image/*,.svg" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'avatar',
                        'titleKey' => 'components.input-file.sections.avatar.title',
                        'descKey' => 'components.input-file.sections.avatar.desc',
                        'previewTitleKey' => 'components.input-file.sections.avatar.preview_title',
                        'demo' => 'input-file-variant-avatar',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function AvatarFile() {
  return <InputFile variant="avatar" accept="image/*" label="Account Profile Photo" />;
}
TSX,
                    ],
                    [
                        'id' => 'multi-existing',
                        'titleKey' => 'components.input-file.sections.multi.title',
                        'descKey' => 'components.input-file.sections.multi.desc',
                        'previewTitleKey' => 'components.input-file.sections.multi.preview_title',
                        'demo' => 'input-file-multi',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function FileMultiAndEdit() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputFile variant="dropzone" label="Product Photo Gallery" multiple maxFiles={6} maxSize="5MB" animation="pop" accept="image/*" />
      <InputFile variant="logo" aspectRatio="video" label="Current Company Logo" existingUrl="/images/logo.png" removeText="Remove asset" onRemoveExisting={() => console.log('Cleared')} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.input-file.sections.states.title',
                        'descKey' => 'components.input-file.sections.states.desc',
                        'previewTitleKey' => 'components.input-file.sections.states.preview_title',
                        'demo' => 'input-file-states',
                        'code' => <<<'TSX'
import { InputFile } from '@teknovate/vibeui';

export function FileStates() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputFile label="Locked Attachment" disabled />
      <InputFile label="Profile Photo" error="Please upload a valid PNG or JPG file under 2MB." />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.input-file.sections.form_test.title',
                        'descKey' => 'components.input-file.sections.form_test.desc',
                        'previewTitleKey' => 'components.input-file.sections.form_test.preview_title',
                        'demo' => 'input-file-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, InputFile, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['maxSize', 'number | string', '—', 'components.input-file.props.maxSize'],
                    ['preview', 'boolean', 'true', 'components.input-file.props.preview'],
                    ['browseText', 'string', "'Choose file'", 'components.input-file.props.browseText'],
                    ['dropText', 'string', "'Drop files here or click to browse'", 'components.input-file.props.dropText'],
                    ['removeText', 'string', "'Remove'", 'components.input-file.props.removeText'],
                    ['hint', 'string', '—', 'components.input-file.props.hint'],
                    ['placeholder', 'string', "'No file selected'", 'components.input-file.props.placeholder'],
                    ['icon', 'ReactNode', '—', 'components.input-file.props.icon'],
                    ['animation', "boolean | 'pop' | 'pulse' | 'bounce'", 'false', 'components.input-file.props.animation'],
                    ['existingUrl', 'string', '—', 'components.input-file.props.existingUrl'],
                    ['onFilesChange', '(files: File[]) => void', '—', 'components.input-file.props.onFilesChange'],
                    ['onRemoveExisting', '() => void', '—', 'components.input-file.props.onRemoveExisting'],
                    ['label', 'ReactNode', '—', 'components.input-file.props.label'],
                    ['description', 'ReactNode', '—', 'components.input-file.props.description'],
                    ['info', 'ReactNode', '—', 'components.input-file.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.input-file.props.error'],
                    ['errorName', 'string', '—', 'components.input-file.props.errorName'],
                    ['disabled', 'boolean', 'false', 'components.input-file.props.disabled'],
                    ['readOnly', 'boolean', 'false', 'components.input-file.props.readOnly'],
                    ['required', 'boolean', 'false', 'components.input-file.props.required'],
                    ['wrapperClassName', 'string', '—', 'components.input-file.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.input-file.props.className'],
                ],
            ],

            'select' => [
                'route' => 'docs.react.select.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Select>',
                'installSlug' => 'select',
                'heroPreview' => [
                    'demo' => 'select-overview',
                    'minHeight' => '280px',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Select, SelectOption } from '@teknovate/vibeui';

export function SelectOverview() {
  const [framework, setFramework] = useState('');

  return (
    <Select
      name="framework"
      label="Primary Framework"
      placeholder="Select framework..."
      searchable
      value={framework}
      onValueChange={(v) => setFramework(String(v ?? ''))}
    >
      <SelectOption value="laravel">Laravel</SelectOption>
      <SelectOption value="react">React</SelectOption>
      <SelectOption value="vue">Vue.js</SelectOption>
      <SelectOption value="svelte">Svelte</SelectOption>
    </Select>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.select.usage.desc',
                    'code' => <<<'TSX'
import { Select, SelectOption } from '@teknovate/vibeui';

export function Example() {
  return (
    <Select name="role" label="Account Role" placeholder="Select account role...">
      <SelectOption value="admin">Administrator</SelectOption>
      <SelectOption value="editor">Editor</SelectOption>
    </Select>
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.select.sections.basic_usage.title',
                        'descKey' => 'components.select.sections.basic_usage.desc',
                        'minHeight' => '320px',
                        'demo' => 'select-basic',
                        'code' => <<<'TSX'
import { Select, SelectOption } from '@teknovate/vibeui';

export function BasicSelectExample() {
  return (
    <Select name="role" label="Account Role" placeholder="Select account role...">
      <SelectOption value="admin">Administrator</SelectOption>
      <SelectOption value="editor">Editor</SelectOption>
      <SelectOption value="author">Author</SelectOption>
      <SelectOption value="subscriber">Subscriber</SelectOption>
    </Select>
  );
}
TSX,
                    ],
                    [
                        'id' => 'pre-selected',
                        'titleKey' => 'components.select.sections.preselected.title',
                        'descKey' => 'components.select.sections.preselected.desc',
                        'minHeight' => '380px',
                        'demo' => 'select-preselected',
                        'code' => <<<'TSX'
import { Select, SelectOption } from '@teknovate/vibeui';

export function PreselectedMethods() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      {/* Method 1: defaultValue / value prop */}
      <Select name="status" label="Account Status" defaultValue="active">
        <SelectOption value="draft">Draft</SelectOption>
        <SelectOption value="active">Active</SelectOption>
        <SelectOption value="archived">Archived</SelectOption>
      </Select>

      {/* Method 2: selected prop on SelectOption */}
      <Select name="backend" label="Backend Skills" multiple>
        <SelectOption value="php" selected>PHP</SelectOption>
        <SelectOption value="laravel" selected>Laravel</SelectOption>
        <SelectOption value="nodejs">Node.js</SelectOption>
      </Select>
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'label-info',
                        'titleKey' => 'components.select.sections.label_info.title',
                        'descKey' => 'components.select.sections.label_info.desc',
                        'minHeight' => '260px',
                        'demo' => 'select-label-info',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function SelectLabelAndInfo() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <Select
        label="Subscription Plan"
        description="Choose the tier that matches your workspace volume."
        defaultValue="pro"
        options={[
          { value: 'starter', label: 'Starter (Free)' },
          { value: 'pro', label: 'Pro Workspace' },
          { value: 'enterprise', label: 'Enterprise SLA' },
        ]}
      />
      <Select
        label="Default Timezone"
        info="Audit logs and scheduled cron tasks follow this region."
        defaultValue="asia-jakarta"
        options={[
          { value: 'asia-jakarta', label: 'Asia/Jakarta (WIB)' },
          { value: 'utc', label: 'UTC (+00:00)' },
        ]}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'searchable',
                        'titleKey' => 'components.select.sections.searchable.title',
                        'descKey' => 'components.select.sections.searchable.desc',
                        'minHeight' => '340px',
                        'demo' => 'select-searchable',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function SearchableCountrySelect() {
  return (
    <Select
      name="country"
      label="Country of Residence"
      placeholder="Search and choose country..."
      searchPlaceholder="Type country name..."
      searchable
      clearable
      options={[
        { value: 'id', label: 'Indonesia' },
        { value: 'my', label: 'Malaysia' },
        { value: 'sg', label: 'Singapore' },
        { value: 'jp', label: 'Japan' },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'grouping',
                        'titleKey' => 'components.select.sections.grouping.title',
                        'descKey' => 'components.select.sections.grouping.desc',
                        'minHeight' => '360px',
                        'demo' => 'select-grouping',
                        'code' => <<<'TSX'
import { Select, SelectGroup, SelectOption } from '@teknovate/vibeui';

export function SelectGrouping() {
  return (
    <Select label="Primary Skill" placeholder="Select skill..." searchable emptyText="No matching runtime module.">
      <SelectGroup label="Frontend">
        <SelectOption value="vue" description="Progressive Framework">Vue.js</SelectOption>
        <SelectOption value="react" description="Declarative UI Library">React 19</SelectOption>
      </SelectGroup>
      <SelectGroup label="Backend & Build">
        <SelectOption value="vite" description="Fast frontend build tool">Vite</SelectOption>
        <SelectOption value="laravel" description="The PHP Framework for Web Artisans">Laravel</SelectOption>
      </SelectGroup>
    </Select>
  );
}
TSX,
                    ],
                    [
                        'id' => 'avatars-icons',
                        'titleKey' => 'components.select.sections.avatars_icons.title',
                        'descKey' => 'components.select.sections.avatars_icons.desc',
                        'minHeight' => '360px',
                        'demo' => 'select-avatars-icons',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function RichAvatarSelect() {
  return (
    <Select
      name="assignee"
      label="Select Assignee"
      placeholder="Choose staff member..."
      searchable
      clearable
      defaultValue="sarah"
      options={[
        {
          value: 'sarah',
          label: 'Sarah Jenkins',
          description: 'Lead Product Designer',
          avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=64&h=64&fit=crop&crop=face',
        },
        {
          value: 'michael',
          label: 'Michael Chen',
          description: 'Senior Backend Engineer',
          avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=64&h=64&fit=crop&crop=face',
        },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.select.sections.variants.title',
                        'descKey' => 'components.select.sections.variants.desc',
                        'minHeight' => '260px',
                        'demo' => 'select-variants',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

const options = [{ value: 'a', label: 'Option A' }, { value: 'b', label: 'Option B' }];

export function SelectVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <Select variant="primary" label="Primary" defaultValue="a" options={options} />
      <Select variant="outline" label="Outline" defaultValue="a" options={options} />
      <Select variant="filled" label="Filled" defaultValue="a" options={options} />
      <Select variant="flush" label="Flush" defaultValue="a" options={options} />
      <Select variant="ghost" label="Ghost" defaultValue="a" options={options} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.select.sections.sizes.title',
                        'descKey' => 'components.select.sections.sizes.desc',
                        'minHeight' => '380px',
                        'demo' => 'select-sizes',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function SelectSizes() {
  const opts = [{ value: '1', label: 'Choice 1' }];
  return (
    <div className="space-y-3 max-w-md">
      <Select size="xs" label="xs (h-7)" defaultValue="1" options={opts} />
      <Select size="sm" label="sm (h-8)" defaultValue="1" options={opts} />
      <Select size="md" label="md (h-9)" defaultValue="1" options={opts} />
      <Select size="lg" label="lg (h-10)" defaultValue="1" options={opts} />
      <Select size="xl" label="xl (h-11)" defaultValue="1" options={opts} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.select.sections.states.title',
                        'descKey' => 'components.select.sections.states.desc',
                        'minHeight' => '280px',
                        'demo' => 'select-states',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function SelectStates() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
      <Select label="Required Selector" required error="Please pick a deployment region." options={[{ value: 'sin', label: 'Singapore' }]} />
      <Select label="Disabled Selector" disabled defaultValue="sin" options={[{ value: 'sin', label: 'Singapore' }]} />
      <Select
        label="Server Allocation"
        options={[
          { value: 'sg1', label: 'Singapore Node 1', description: 'Low latency' },
          { value: 'us1', label: 'US East Node 1', description: 'Maintenance', disabled: true },
        ]}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'keyboard',
                        'titleKey' => 'components.select.sections.keyboard.title',
                        'descKey' => 'components.select.sections.keyboard.desc',
                        'minHeight' => '340px',
                        'demo' => 'select-keyboard',
                        'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function KeyboardSelect() {
  return (
    <Select
      name="os"
      label="Operating System"
      placeholder="Use arrow keys to navigate..."
      keyboard
      searchable
      options={[
        { value: 'mac', label: 'macOS Sequoia' },
        { value: 'linux', label: 'Ubuntu Linux' },
        { value: 'windows', label: 'Windows 11 Pro' },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'multiple',
                        'titleKey' => 'components.select.sections.multiple.title',
                        'descKey' => 'components.select.sections.multiple.desc',
                        'previews' => [
                            [
                                'id' => 'select-multi-basic',
                                'titleKey' => 'components.select.sections.multiple.basic_title',
                                'demo' => 'select-multi-basic',
                                'minHeight' => '320px',
                                'code' => <<<'TSX'
import { Select, SelectOption } from '@teknovate/vibeui';

export function BasicMultiSelect() {
  return (
    <Select name="skills" label="Technical Skills" multiple defaultValue={['php', 'laravel']}>
      <SelectOption value="php">PHP</SelectOption>
      <SelectOption value="laravel">Laravel</SelectOption>
      <SelectOption value="react">React</SelectOption>
      <SelectOption value="typescript">TypeScript</SelectOption>
    </Select>
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-multi-searchable',
                                'titleKey' => 'components.select.sections.multiple.searchable_title',
                                'demo' => 'select-multi-searchable',
                                'minHeight' => '360px',
                                'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function SearchableMultiSelect() {
  return (
    <Select
      name="tech_stack"
      label="Infrastructure & Tools"
      multiple
      searchable
      clearable
      defaultValue={['docker', 'postgres']}
      options={[
        { value: 'docker', label: 'Docker' },
        { value: 'k8s', label: 'Kubernetes' },
        { value: 'postgres', label: 'PostgreSQL' },
      ]}
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-multi-clear',
                                'titleKey' => 'components.select.sections.multiple.limits_title',
                                'demo' => 'select-multi-clear',
                                'minHeight' => '360px',
                                'code' => <<<'TSX'
import { useState } from 'react';
import { Select } from '@teknovate/vibeui';

export function MultiSelectLimits() {
  const [topics, setTopics] = useState<string | string[]>(['ai', 'cloud']);
  return (
    <Select
      label="Topics of Interest (Min 2, Max 4)"
      multiple
      clearable
      searchable
      min={2}
      max={4}
      value={topics}
      onValueChange={setTopics}
      options={[
        { value: 'ai', label: 'Artificial Intelligence' },
        { value: 'cloud', label: 'Cloud Computing' },
        { value: 'cyber', label: 'Cyber Security' },
        { value: 'data', label: 'Data Science' },
        { value: 'devops', label: 'DevOps & CI/CD' },
      ]}
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-multi-separator',
                                'titleKey' => 'components.select.sections.multiple.separator_title',
                                'demo' => 'select-multi-separator',
                                'minHeight' => '320px',
                                'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function MultiSelectSeparator() {
  return (
    <Select
      name="tech_tags"
      label="Technology Tags (Serialized with Comma)"
      multiple
      separator=","
      defaultValue="laravel,react"
      options={[
        { value: 'laravel', label: 'Laravel' },
        { value: 'react', label: 'React' },
        { value: 'tailwind', label: 'Tailwind CSS' },
      ]}
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-multi-badges',
                                'titleKey' => 'components.select.sections.multiple.badges_title',
                                'demo' => 'select-multi-badges',
                                'minHeight' => '380px',
                                'code' => <<<'TSX'
import { Select } from '@teknovate/vibeui';

export function MultiSelectBadgeVariants() {
  return (
    <div className="space-y-4">
      <Select
        label="Topic Badges (Color Cycle)"
        multiple
        badgeVariant="cycle"
        defaultValue={['ai', 'cloud', 'devops', 'security']}
        options={[
          { value: 'ai', label: 'Artificial Intelligence' },
          { value: 'cloud', label: 'Cloud Computing' },
          { value: 'devops', label: 'DevOps & CI/CD' },
          { value: 'security', label: 'Cyber Security' },
        ]}
      />
      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <Select label="Badge Primary" multiple badgeVariant="primary" defaultValue={['laravel']} options={[{ value: 'laravel', label: 'Laravel' }]} />
        <Select label="Badge Outline" multiple badgeVariant="outline" defaultValue={['api']} options={[{ value: 'api', label: 'REST API' }]} />
      </div>
    </div>
  );
}
TSX,
                            ],
                        ],
                    ],
                    [
                        'id' => 'select-remote',
                        'titleKey' => 'components.select.sections.remote.title',
                        'descKey' => 'components.select.sections.remote.desc',
                        'previews' => [
                            [
                                'id' => 'select-remote-basic',
                                'titleKey' => 'components.select.sections.remote.basic_title',
                                'demo' => 'select-remote-basic',
                                'minHeight' => '360px',
                                'code' => <<<'TSX'
import { SelectRemote } from '@teknovate/vibeui';

export function RemoteUserSearch() {
  return (
    <SelectRemote
      name="user_id"
      label="Select User from API"
      placeholder="Search user name or email..."
      api="/docs/react/select/api"
      clearable
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-remote-edit',
                                'titleKey' => 'components.select.sections.remote.edit_title',
                                'demo' => 'select-remote-edit',
                                'minHeight' => '360px',
                                'code' => <<<'TSX'
import { SelectRemote } from '@teknovate/vibeui';

export function RemoteSelectEditMode() {
  return (
    <SelectRemote
      name="lead_id"
      label="Project Lead (Saved Record)"
      api="/docs/react/select/api"
      defaultValue="13"
      initialLabel="Alanna Schimmel"
      clearable
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-remote-multi',
                                'titleKey' => 'components.select.sections.remote.multi_title',
                                'demo' => 'select-remote-multi',
                                'minHeight' => '380px',
                                'code' => <<<'TSX'
import { SelectRemote } from '@teknovate/vibeui';

export function RemoteMultiSelect() {
  return (
    <SelectRemote
      name="assigned_members"
      label="Assigned Team Members"
      placeholder="Search and add members..."
      api="/docs/react/select/api"
      multiple
      max={4}
      clearable
    />
  );
}
TSX,
                            ],
                            [
                                'id' => 'select-remote-edit-multi',
                                'titleKey' => 'components.select.sections.remote.edit_multi_title',
                                'demo' => 'select-remote-edit-multi',
                                'minHeight' => '380px',
                                'code' => <<<'TSX'
import { SelectRemote } from '@teknovate/vibeui';

const collaborators = [
  {
    value: '13',
    label: 'Alanna Schimmel',
    description: 'patsy07@example.org',
    avatar: 'https://ui-avatars.com/api/?name=Alanna+Schimmel&background=random&color=fff&size=64',
  },
  {
    value: '24',
    label: 'Corene Smith',
    description: 'lind.misael@example.com',
    avatar: 'https://ui-avatars.com/api/?name=Corene+Smith&background=random&color=fff&size=64',
  },
];

export function RemoteMultiEditMode() {
  return (
    <SelectRemote
      name="project_collaborators"
      label="Project Collaborators (Saved Records)"
      api="/docs/react/select/api"
      multiple
      initialOptions={collaborators}
      badgeVariant="cycle"
      clearable
    />
  );
}
TSX,
                            ],
                        ],
                        'codeTabs' => [
                            [
                                'id' => 'remote-install-cli',
                                'labelKey' => 'components.select.sections.remote.tab_cli',
                                'captionKey' => 'components.select.sections.remote.cli_caption',
                                'titleKey' => 'components.select.sections.remote.cli_title',
                                'language' => 'bash',
                                'maxHeight' => '380px',
                                'code' => 'npx vibeui add select-remote',
                            ],
                            [
                                'id' => 'remote-backend-api',
                                'labelKey' => 'components.select.sections.remote.tab_backend',
                                'captionKey' => 'components.select.sections.remote.backend_caption',
                                'titleKey' => 'components.select.sections.remote.backend_title',
                                'language' => 'php',
                                'lineNumbers' => true,
                                'maxHeight' => '380px',
                                'code' => <<<'PHP'
Route::get('/api/users/select', [SelectController::class, 'api'])->name('api.users.select');

public function api(Request $request): JsonResponse
{
    $query = trim((string) $request->input('q', ''));

    return response()->json(
        User::query()
            ->when($query !== '', fn ($q) => $q->where('name', 'like', "%{$query}%"))
            ->limit(12)
            ->get()
            ->map(fn ($user) => [
                'value' => (string) $user->id,
                'label' => $user->name,
                'description' => $user->email,
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name),
            ])
    );
}
PHP,
                            ],
                            [
                                'id' => 'remote-json-schema',
                                'labelKey' => 'components.select.sections.remote.tab_schema',
                                'captionKey' => 'components.select.sections.remote.schema_caption',
                                'titleKey' => 'components.select.sections.remote.schema_title',
                                'language' => 'json',
                                'maxHeight' => '380px',
                                'code' => <<<'JSON'
[
  {
    "value": "13",
    "label": "Alanna Schimmel",
    "description": "patsy07@example.org",
    "avatar": "https://ui-avatars.com/api/?name=Alanna+Schimmel"
  },
  {
    "value": "99",
    "label": "Locked Account",
    "description": "Disabled / cannot be selected",
    "disabled": true
  }
]
JSON,
                            ],
                            [
                                'id' => 'remote-advanced-config',
                                'labelKey' => 'components.select.sections.remote.tab_advanced',
                                'captionKey' => 'components.select.sections.remote.advanced_caption',
                                'titleKey' => 'components.select.sections.remote.advanced_title',
                                'language' => 'tsx',
                                'maxHeight' => '380px',
                                'code' => <<<'TSX'
import { SelectRemote } from '@teknovate/vibeui';

export function AdvancedRemoteSelect() {
  return (
    <SelectRemote
      name="customer_id"
      label="Select Customer"
      api="/api/customers/search"
      searchParam="query"
      minChars={2}
      debounce={400}
      credentials="same-origin"
      beforeRequest={async (ctx) => ({
        headers: { ...ctx.headers, 'X-Request-Source': 'vibe-ui' },
      })}
      clearable
    />
  );
}
TSX,
                            ],
                        ],
                        'tables' => [
                            [
                                'id' => 'remote-json-schema-fields',
                                'titleKey' => 'components.select.sections.remote.schema_table_title',
                                'headersKey' => 'components.select.sections.remote.schema_headers',
                                'items' => [
                                    ['value', 'string | number', 'components.select.sections.remote.schema_items.value'],
                                    ['label', 'string', 'components.select.sections.remote.schema_items.label'],
                                    ['description', 'string?', 'components.select.sections.remote.schema_items.description'],
                                    ['avatar', 'string?', 'components.select.sections.remote.schema_items.avatar'],
                                    ['icon', 'string | ReactNode?', 'components.select.sections.remote.schema_items.icon'],
                                    ['disabled', 'boolean?', 'components.select.sections.remote.schema_items.disabled'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => 'form-test',
                        'titleKey' => 'components.select.sections.form_test.title',
                        'descKey' => 'components.select.sections.form_test.desc',
                        'minHeight' => '420px',
                        'demo' => 'select-form-test',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Button, FormActions, Select, SelectRemote, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function StackSelectForm() {
  const toast = useVibeToast();
  const [role, setRole] = useState<string | string[]>('editor');
  const [leadId, setLeadId] = useState<string | string[]>('');
  const [frameworks, setFrameworks] = useState<string | string[]>(['laravel', 'react']);

  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Submitted select values'); }} className="space-y-4">
      <Select name="role" label="User Role" value={role} onValueChange={setRole} options={[{ value: 'editor', label: 'Lead Content Editor' }]} />
      <SelectRemote name="lead_developer_id" label="Lead Developer" api="/docs/react/select/api" value={leadId} onValueChange={setLeadId} clearable />
      <Select name="frameworks" label="Framework Skills" multiple searchable clearable value={frameworks} onValueChange={setFrameworks} options={[{ value: 'laravel', label: 'Laravel' }, { value: 'react', label: 'React 19' }]} />
      <FormActions>
        <Button type="submit" variant="primary">Submit Select Payload</Button>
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
                    ['options', 'VibeSelectOption[]', '—', 'components.select.props.options'],
                    ['children', 'ReactNode', '—', 'components.select.props.children'],
                    ['value', 'string | string[]', '—', 'components.select.props.value'],
                    ['defaultValue', 'string | string[]', "'' / []", 'components.select.props.defaultValue'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'components.select.props.onValueChange'],
                    ['multiple', 'boolean', 'false', 'components.select.props.multiple'],
                    ['searchable', 'boolean', 'false', 'components.select.props.searchable'],
                    ['clearable', 'boolean', 'false', 'components.select.props.clearable'],
                    ['keyboard', 'boolean', 'true', 'components.select.props.keyboard'],
                    ['placement', "'auto' | 'bottom' | 'top'", "'auto'", 'components.select.props.placement'],
                    ['separator', 'string', '—', 'components.select.props.separator'],
                    ['badgeVariant', "'secondary' | 'primary' | 'outline' | 'cycle'", "'secondary'", 'components.select.props.badgeVariant'],
                    ['colorCycle', 'string[]', "['info', 'primary', ...]", 'components.select.props.colorCycle'],
                    ['min', 'number', '—', 'components.select.props.min'],
                    ['max', 'number', '—', 'components.select.props.max'],
                    ['defaultOpen', 'boolean', 'false', 'components.select.props.defaultOpen'],
                    ['placeholder', 'string', "'Select an option...'", 'components.select.props.placeholder'],
                    ['searchPlaceholder', 'string', "'Search...'", 'components.select.props.searchPlaceholder'],
                    ['emptyText', 'string', "'No matching options found.'", 'components.select.props.emptyText'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.select.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.select.props.size'],
                    ['label', 'ReactNode', '—', 'components.select.props.label'],
                    ['description', 'ReactNode', '—', 'components.select.props.description'],
                    ['info', 'ReactNode', '—', 'components.select.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.select.props.error'],
                    ['errorName', 'string', '—', 'components.select.props.errorName'],
                    ['required', 'boolean', 'false', 'components.select.props.required'],
                    ['disabled', 'boolean', 'false', 'components.select.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.select.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.select.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'select-group-props',
                        'titleKey' => 'components.select.propGroups.group.title',
                        'descKey' => 'components.select.propGroups.group.desc',
                        'items' => [
                            ['label', 'string', 'required', 'components.select.propGroups.group.props.label'],
                            ['children', 'ReactNode', '—', 'components.select.propGroups.group.props.children'],
                        ],
                    ],
                    [
                        'id' => 'select-option-shape',
                        'titleKey' => 'components.select.propGroups.option.title',
                        'descKey' => 'components.select.propGroups.option.desc',
                        'items' => [
                            ['value', 'string', 'required', 'components.select.propGroups.option.items.value'],
                            ['label', 'string', '—', 'components.select.propGroups.option.items.label'],
                            ['description', 'string', '—', 'components.select.propGroups.option.items.description'],
                            ['avatar', 'string', '—', 'components.select.propGroups.option.items.avatar'],
                            ['icon', 'ReactNode', '—', 'components.select.propGroups.option.items.icon'],
                            ['group', 'string', '—', 'components.select.propGroups.option.items.group'],
                            ['selected', 'boolean', 'false', 'components.select.propGroups.option.items.selected'],
                            ['disabled', 'boolean', 'false', 'components.select.propGroups.option.items.disabled'],
                        ],
                    ],
                    [
                        'id' => 'select-remote-props',
                        'titleKey' => 'components.select.propGroups.remote.title',
                        'descKey' => 'components.select.propGroups.remote.desc',
                        'items' => [
                            ['api', 'string', 'required', 'components.select.propGroups.remote.props.api'],
                            ['method', "'GET' | 'POST' | 'PUT' | 'PATCH'", "'GET'", 'components.select.propGroups.remote.props.method'],
                            ['searchParam', 'string', "'q'", 'components.select.propGroups.remote.props.searchParam'],
                            ['minChars', 'number', '0', 'components.select.propGroups.remote.props.minChars'],
                            ['debounce', 'number', '300', 'components.select.propGroups.remote.props.debounce'],
                            ['headers', 'Record<string, string>', '{}', 'components.select.propGroups.remote.props.headers'],
                            ['params', 'Record<string, string>', '{}', 'components.select.propGroups.remote.props.params'],
                            ['credentials', 'RequestCredentials', '—', 'components.select.propGroups.remote.props.credentials'],
                            ['beforeRequest', '(ctx) => Patch | Promise<Patch>', '—', 'components.select.propGroups.remote.props.beforeRequest'],
                            ['request', 'RequestInit', '{}', 'components.select.propGroups.remote.props.request'],
                            ['initialOptions', 'VibeSelectOption[]', '—', 'components.select.propGroups.remote.props.initialOptions'],
                            ['initialLabel', 'string | string[]', '—', 'components.select.propGroups.remote.props.initialLabel'],
                            ['initialAvatar', 'string | string[]', '—', 'components.select.propGroups.remote.props.initialAvatar'],
                            ['initialIcon', 'ReactNode | string | Array', '—', 'components.select.propGroups.remote.props.initialIcon'],
                            ['selectedLabel', 'string | string[]', '—', 'components.select.propGroups.remote.props.selectedLabel'],
                            ['selectedAvatar', 'string | string[]', '—', 'components.select.propGroups.remote.props.selectedAvatar'],
                            ['selectedIcon', 'ReactNode | string | Array', '—', 'components.select.propGroups.remote.props.selectedIcon'],
                            ['dataKey', 'string', "'data'", 'components.select.propGroups.remote.props.dataKey'],
                            ['valueKey', 'string', "'value'", 'components.select.propGroups.remote.props.valueKey'],
                            ['labelKey', 'string', "'label'", 'components.select.propGroups.remote.props.labelKey'],
                            ['mapOption', '(raw) => VibeSelectOption', '—', 'components.select.propGroups.remote.props.mapOption'],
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
import { Checkbox } from '@teknovate/vibeui';

export function CheckboxOverview() {
  return (
    <Checkbox
      card
      name="auto_backup"
      label="Enable automatic cloud backups"
      description="Encrypt and snapshot workspace files every 24 hours."
      defaultChecked
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.checkbox.usage.desc',
                    'code' => <<<'TSX'
import { Checkbox } from '@teknovate/vibeui';

export function Example() {
  return <Checkbox label="Accept terms and service policy" defaultChecked />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.checkbox.sections.basic_usage.title',
                        'descKey' => 'components.checkbox.sections.basic_usage.desc',
                        'demo' => 'checkbox-basic',
                        'code' => <<<'TSX'
import { Checkbox } from '@teknovate/vibeui';

export function CheckboxBasicUsage() {
  return (
    <Checkbox
      name="terms"
      label="Accept terms and service policy"
      description="Receive product release summaries and policy updates."
      defaultChecked
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'indeterminate',
                        'titleKey' => 'components.checkbox.sections.indeterminate.title',
                        'descKey' => 'components.checkbox.sections.indeterminate.desc',
                        'demo' => 'checkbox-indeterminate',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Checkbox } from '@teknovate/vibeui';

export function CheckboxIndeterminate() {
  const [checked, setChecked] = useState(false);
  const [indeterminate, setIndeterminate] = useState(true);

  return (
    <Checkbox
      name="select_all"
      indeterminate={indeterminate}
      checked={checked}
      onCheckedChange={(next) => {
        setIndeterminate(false);
        setChecked(next);
      }}
      label="Select all items"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.checkbox.sections.variants.title',
                        'descKey' => 'components.checkbox.sections.variants.desc',
                        'demo' => 'checkbox-variants',
                        'code' => <<<'TSX'
import { Checkbox } from '@teknovate/vibeui';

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
import { Checkbox } from '@teknovate/vibeui';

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
import { Checkbox, CheckboxGroup } from '@teknovate/vibeui';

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
import { Checkbox, CheckboxGroup, CheckboxGroupAll } from '@teknovate/vibeui';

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
import { Checkbox, CheckboxGroup } from '@teknovate/vibeui';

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
import { Button, Checkbox, CheckboxGroup, FormActions, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['errorName', 'string', '—', 'components.checkbox.props.errorName'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.checkbox.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.checkbox.props.size'],
                    ['card', 'boolean', 'false', 'components.checkbox.props.card'],
                    ['hideIndicator', 'boolean', 'false', 'components.checkbox.props.hideIndicator'],
                    ['indeterminate', 'boolean', 'false', 'components.checkbox.props.indeterminate'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'components.checkbox.props.onCheckedChange'],
                    ['required', 'boolean', 'false', 'components.checkbox.props.required'],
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
import { Radio, RadioGroup } from '@teknovate/vibeui';

export function RadioOverview() {
  const [region, setRegion] = useState('sg');
  return (
    <RadioGroup name="region" legend="Deployment Region" value={region} onValueChange={setRegion}>
      <Radio value="sg" label="Singapore (ap-southeast-1)" />
      <Radio value="jp" label="Tokyo (ap-northeast-1)" />
    </RadioGroup>
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.radio.usage.desc',
                    'code' => <<<'TSX'
import { Radio, RadioGroup } from '@teknovate/vibeui';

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
                        'id' => 'basic-usage',
                        'titleKey' => 'components.radio.sections.basic_usage.title',
                        'descKey' => 'components.radio.sections.basic_usage.desc',
                        'demo' => 'radio-basic',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from '@teknovate/vibeui';

export function RadioBasicUsage() {
  return (
    <RadioGroup name="billing" legend="Subscription Plan" description="Choose a billing cadence matching your team schedule." defaultValue="monthly">
      <Radio value="monthly" label="Monthly Billing" />
      <Radio value="yearly" label="Yearly Billing (Save 20%)" />
      <Radio value="lifetime" label="Lifetime License" />
    </RadioGroup>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.radio.sections.variants.title',
                        'descKey' => 'components.radio.sections.variants.desc',
                        'demo' => 'radio-variants',
                        'code' => <<<'TSX'
import { Radio, RadioGroup } from '@teknovate/vibeui';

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
import { Radio, RadioGroup } from '@teknovate/vibeui';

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
import { Radio, RadioGroup } from '@teknovate/vibeui';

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
import { Radio, RadioGroup } from '@teknovate/vibeui';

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
import { Button, FormActions, Radio, RadioGroup, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['errorName', 'string', '—', 'components.radio.props.errorName'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.radio.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.radio.props.size'],
                    ['card', 'boolean', 'false', 'components.radio.props.card'],
                    ['hideIndicator', 'boolean', 'false', 'components.radio.props.hideIndicator'],
                    ['required', 'boolean', 'false', 'components.radio.props.required'],
                    ['disabled', 'boolean', 'false', 'components.radio.props.disabled'],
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
                            ['label', 'ReactNode', '—', 'components.radio.propGroups.group.props.label'],
                            ['legend', 'ReactNode', '—', 'components.radio.propGroups.group.props.legend'],
                            ['description', 'ReactNode', '—', 'components.radio.propGroups.group.props.description'],
                            ['required', 'boolean', 'false', 'components.radio.propGroups.group.props.required'],
                            ['orientation', "'vertical' | 'horizontal' | 'grid'", "'vertical'", 'components.radio.propGroups.group.props.orientation'],
                            ['columns', '1 | 2 | 3 | 4', '2', 'components.radio.propGroups.group.props.columns'],
                            ['error', 'string | boolean | null', 'null', 'components.radio.propGroups.group.props.error'],
                            ['errorName', 'string', '—', 'components.radio.propGroups.group.props.errorName'],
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
import { Switch } from '@teknovate/vibeui';

export function SwitchOverview() {
  const [alerts, setAlerts] = useState(true);
  return (
    <Switch
      name="deploy_alerts"
      label="Real-time deployment alerts"
      description="Notify the team immediately whenever a production build completes."
      checked={alerts}
      onCheckedChange={setAlerts}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.switch.usage.desc',
                    'code' => <<<'TSX'
import { Switch } from '@teknovate/vibeui';

export function Example() {
  return <Switch label="Email notifications" defaultChecked />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.switch.sections.basic_usage.title',
                        'descKey' => 'components.switch.sections.basic_usage.desc',
                        'demo' => 'switch-basic',
                        'code' => <<<'TSX'
import { Switch } from '@teknovate/vibeui';

export function SwitchBasicUsage() {
  return (
    <Switch
      name="airplane_mode"
      label="Airplane Mode"
      description="Disable all wireless radios and background network sync."
      defaultChecked
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.switch.sections.variants.title',
                        'descKey' => 'components.switch.sections.variants.desc',
                        'demo' => 'switch-variants',
                        'code' => <<<'TSX'
import { Switch } from '@teknovate/vibeui';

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
import { Switch } from '@teknovate/vibeui';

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
import { Switch } from '@teknovate/vibeui';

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
                        'id' => 'thumb-icons',
                        'titleKey' => 'components.switch.sections.thumb.title',
                        'descKey' => 'components.switch.sections.thumb.desc',
                        'demo' => 'switch-thumb-icons',
                        'code' => <<<'TSX'
import { Switch } from '@teknovate/vibeui';

export function SwitchThumbIcons() {
  return (
    <div className="space-y-4">
      <Switch
        size="lg"
        label="Dark Appearance"
        description="Use reduced-glare palette across all workspaces."
        defaultChecked
        thumbContent={
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.5}>
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
          </svg>
        }
      />
      <Switch
        variant="success"
        label="Vault Lock"
        description="Require passkey confirmation on sensitive exports."
        defaultChecked
        thumbContent={
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.5}>
            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
          </svg>
        }
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.switch.sections.states.title',
                        'descKey' => 'components.switch.sections.states.desc',
                        'demo' => 'switch-states',
                        'code' => <<<'TSX'
import { Switch } from '@teknovate/vibeui';

export function SwitchStates() {
  return (
    <div className="space-y-4">
      <Switch disabled label="Disabled (Off)" description="Requires upgraded workspace plan." />
      <Switch disabled defaultChecked label="Disabled (On)" description="Locked on by organization policy." />
      <Switch label="Terms & Compliance Agreement" error="Please enable this toggle before continuing." />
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
import { Card, Switch, SwitchGroup, SwitchGroupAll } from '@teknovate/vibeui';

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
import { Button, FormActions, Switch, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['info', 'ReactNode', '—', 'components.switch.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.switch.props.error'],
                    ['errorName', 'string', '—', 'components.switch.props.errorName'],
                    ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'components.switch.props.labelPlacement'],
                    ['thumbContent', 'ReactNode', '—', 'components.switch.props.thumbContent'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.switch.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.switch.props.size'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'components.switch.props.onCheckedChange'],
                    ['required', 'boolean', 'false', 'components.switch.props.required'],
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
import { Range } from '@teknovate/vibeui';

export function RangeOverview() {
  const [budget, setBudget] = useState<number | [number, number]>(350);
  return (
    <Range
      name="cloud_budget"
      label="Monthly Cloud Budget"
      showValue
      valuePrefix="$"
      min={50}
      max={1000}
      step={25}
      value={budget}
      onValueChange={setBudget}
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.range.usage.desc',
                    'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function Example() {
  return <Range label="Volume" min={0} max={100} defaultValue={65} valueSuffix="%" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.range.sections.basic_usage.title',
                        'descKey' => 'components.range.sections.basic_usage.desc',
                        'demo' => 'range-basic',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeBasicUsage() {
  return (
    <div className="space-y-6">
      <Range name="volume" label="Master Volume" defaultValue={60} />
      <Range name="price_window" label="Dual-Thumb Price Window" min={100} max={1000} step={50} valuePrefix="$" defaultValue={[200, 800]} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'value-display',
                        'titleKey' => 'components.range.sections.value_display.title',
                        'descKey' => 'components.range.sections.value_display.desc',
                        'demo' => 'range-value-display',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeValueDisplay() {
  return (
    <div className="space-y-6">
      <Range label="Monthly Allocation Budget" min={0} max={1000} step={25} defaultValue={350} valuePrefix="$" showValue />
      <Range label="Target Progress" min={0} max={100} defaultValue={75} valueSuffix="%" showValue variant="success" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.range.sections.variants.title',
                        'descKey' => 'components.range.sections.variants.desc',
                        'demo' => 'range-variants',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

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
import { Range } from '@teknovate/vibeui';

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
                        'id' => 'steps',
                        'titleKey' => 'components.range.sections.steps.title',
                        'descKey' => 'components.range.sections.steps.desc',
                        'demo' => 'range-steps',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeSteps() {
  return (
    <Range
      label="CPU Throttle Limit"
      min={0}
      max={100}
      step={10}
      minLabel="0%"
      maxLabel="100%"
      valueSuffix="%"
      defaultValue={60}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'marks-continuous',
                        'titleKey' => 'components.range.sections.marks_continuous.title',
                        'descKey' => 'components.range.sections.marks_continuous.desc',
                        'demo' => 'range-marks-continuous',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeLandmarkContinuous() {
  return (
    <Range
      label="Allocated Container RAM"
      min={1}
      max={8}
      step={1}
      marks={{ 2: '2 GB', 4: '4 GB', 6: '6 GB', 8: '8 GB' }}
      valueSuffix=" GB"
      defaultValue={3}
      showValue
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'checkpoints',
                        'titleKey' => 'components.range.sections.checkpoints.title',
                        'descKey' => 'components.range.sections.checkpoints.desc',
                        'demo' => 'range-checkpoints',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeCheckpointsStrict() {
  return (
    <Range
      label="Cloud Storage Tier"
      min={10}
      max={100}
      checkpoints={[
        { value: 10, label: '10 GB' },
        { value: 20, label: '20 GB' },
        { value: 30, label: '30 GB' },
        { value: 50, label: '50 GB' },
        { value: 100, label: '100 GB' },
      ]}
      strict
      defaultValue={20}
      showValue
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'checkpoints-flexible',
                        'titleKey' => 'components.range.sections.checkpoints_flexible.title',
                        'descKey' => 'components.range.sections.checkpoints_flexible.desc',
                        'demo' => 'range-checkpoints-flexible',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeCheckpointsFlexible() {
  return (
    <Range
      label="Bandwidth Priority Profile"
      min={0}
      max={4}
      step={0.5}
      marks={['Eco', 'Light', 'Normal', 'High', 'Max']}
      strict={false}
      defaultValue={2}
      variant="info"
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'marks',
                        'titleKey' => 'components.range.sections.marks.title',
                        'descKey' => 'components.range.sections.marks.desc',
                        'demo' => 'range-marks',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeAutoMarks() {
  return <Range label="Customer Satisfaction Score" min={1} max={5} step={1} marks defaultValue={4} valueSuffix=" ★" />;
}
TSX,
                    ],
                    [
                        'id' => 'states',
                        'titleKey' => 'components.range.sections.states.title',
                        'descKey' => 'components.range.sections.states.desc',
                        'demo' => 'range-states',
                        'code' => <<<'TSX'
import { Range } from '@teknovate/vibeui';

export function RangeStates() {
  return (
    <div className="space-y-4 max-w-md">
      <Range label="Invalid Quota Range" defaultValue={95} error="Allocation cannot exceed 90%." />
      <Range label="Read-Only Baseline" defaultValue={70} readOnly valueSuffix="%" />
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
import { Button, FormActions, Range, VibeForm, useVibeToast } from '@teknovate/vibeui';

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
                    ['minLabel', 'ReactNode', '—', 'components.range.props.minLabel'],
                    ['maxLabel', 'ReactNode', '—', 'components.range.props.maxLabel'],
                    ['marks', 'boolean | Array<string | number | RangeMark> | Record<string | number, string>', 'false', 'components.range.props.marks'],
                    ['checkpoints', 'Array<number | RangeMark>', '—', 'components.range.props.checkpoints'],
                    ['strict', 'boolean', 'auto (checkpoints)', 'components.range.props.strict'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'components.range.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.range.props.size'],
                    ['label', 'ReactNode', '—', 'components.range.props.label'],
                    ['description', 'ReactNode', '—', 'components.range.props.description'],
                    ['info', 'ReactNode', '—', 'components.range.props.info'],
                    ['error', 'string | boolean | null', 'null', 'components.range.props.error'],
                    ['errorName', 'string', '—', 'components.range.props.errorName'],
                    ['readOnly', 'boolean', 'false', 'components.range.props.readOnly'],
                    ['disabled', 'boolean', 'false', 'components.range.props.disabled'],
                    ['wrapperClassName', 'string', '—', 'components.range.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.range.props.className'],
                ],
            ],

            'editable' => [
                'route' => 'docs.react.editable.index',
                'groupKey' => 'forms',
                'secondaryBadge' => '<Editable>',
                'installSlug' => 'editable',
                'propsTitleKey' => 'components.editable.propsGroups.core_title',
                'propsDescKey' => 'components.editable.propsGroups.api_desc',
                'heroPreview' => [
                    'demo' => 'editable-overview',
                    'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

export function EditableOverview() {
  return (
    <Editable
      label="Project Title"
      name="project_title"
      defaultValue="Vibe UI Design System"
      variant="outline"
      savedToast
      block
    />
  );
}
TSX,
                ],
                'usage' => [
                    'descKey' => 'components.editable.usage.desc',
                    'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

export function Example() {
  return <Editable name="title" defaultValue="Vibe UI Design System" />;
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.editable.sections.basic.title',
                        'descKey' => 'components.editable.sections.basic.desc',
                        'previewTitleKey' => 'components.editable.sections.basic.preview',
                        'demo' => 'editable-basic',
                        'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

export function EditableBasic() {
  return (
    <div className="grid gap-4 sm:grid-cols-2">
      {/* Default: clean buttonless inline edit (Enter / blur saves, Esc cancels) */}
      <Editable name="title" defaultValue="Vibe UI Design System" savedToast block />

      {/* Optional: explicit Check & X action buttons */}
      <Editable name="with_actions" actions actionLayout="inline" defaultValue="With Check & X buttons" savedToast block />

      {/* Empty placeholder & custom emptyText */}
      <Editable name="subtitle" placeholder="Click to add subtitle..." emptyText="No subtitle yet — click to edit" block />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants-sizes',
                        'titleKey' => 'components.editable.sections.variants.title',
                        'descKey' => 'components.editable.sections.variants.desc',
                        'previewTitleKey' => 'components.editable.sections.variants.preview',
                        'demo' => 'editable-variants-sizes',
                        'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

const PencilIcon = (
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5">
    <path d="M12 20h9" />
    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z" />
  </svg>
);

export function EditableVariantsSizes() {
  return (
    <>
      <Editable variant="ghost" defaultValue="Ghost (default)" />
      <Editable variant="outline" defaultValue="Outline" />
      <Editable variant="underline" defaultValue="Underline" />
      <Editable variant="flush" defaultValue="Flush compact" />
      <Editable block variant="outline" defaultValue="Full-width block editable" />

      <Editable size="xs" variant="outline" defaultValue="xs" />
      <Editable size="sm" variant="outline" defaultValue="sm" />
      <Editable size="md" variant="outline" defaultValue="md" />
      <Editable size="lg" variant="outline" defaultValue="lg" />
      <Editable size="xl" variant="outline" defaultValue="xl" />

      <Editable trigger="dblclick" variant="outline" defaultValue="Double-click to edit" />
      <Editable trigger="button" defaultValue="Dedicated Edit button" />
      <Editable variant="outline" icon={PencilIcon} defaultValue="Custom icon prop" />
      <Editable variant="outline" icon={PencilIcon} showEditIcon="hover" defaultValue="Custom icon on hover" />
    </>
  );
}
TSX,
                    ],
                    [
                        'id' => 'labels-slots',
                        'titleKey' => 'components.editable.sections.labels_slots.title',
                        'descKey' => 'components.editable.sections.labels_slots.desc',
                        'previewTitleKey' => 'components.editable.sections.labels_slots.preview',
                        'demo' => 'editable-labels-slots',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Badge, Editable } from '@teknovate/vibeui';

const VISIBILITY_OPTIONS = [
  { value: 'public', label: 'Public' },
  { value: 'team', label: 'Team Only' },
  { value: 'private', label: 'Private' },
];

export function EditableLabelsAndSlots() {
  const [visibility, setVisibility] = useState('public');
  const badgeVariant = visibility === 'public' ? 'success' : visibility === 'team' ? 'warning' : 'secondary';
  const visLabel = VISIBILITY_OPTIONS.find((o) => o.value === visibility)?.label ?? visibility;

  return (
    <div className="grid gap-4 md:grid-cols-2">
      <Editable
        label="Workspace Slug"
        description="Shown with prefix/suffix and accessible field description."
        name="slug"
        defaultValue="vibe-design-system"
        variant="outline"
        required
        block
        prefix={<span className="text-xs text-muted-foreground">vibeui.id/</span>}
        suffix={<Badge variant="secondary" size="xs">Live</Badge>}
      />

      <Editable
        label="Custom Display Slot"
        type="select"
        name="visibility"
        value={visibility}
        onValueChange={setVisibility}
        options={VISIBILITY_OPTIONS}
        variant="outline"
        block
        display={<Badge variant={badgeVariant} dot>{visLabel}</Badge>}
      />

      <Editable label="Readonly Field" defaultValue="Owner (Read-Only)" variant="outline" readOnly block />
      <Editable label="Disabled Field" defaultValue="vk_live_locked" variant="outline" disabled block />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'field-types',
                        'titleKey' => 'components.editable.sections.types.title',
                        'descKey' => 'components.editable.sections.types.desc',
                        'previewTitleKey' => 'components.editable.sections.types.preview',
                        'demo' => 'editable-types',
                        'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

export function EditableFieldTypes() {
  return (
    <div className="grid gap-4 md:grid-cols-2">
      <Editable
        label="Status (Select)"
        type="select"
        variant="outline"
        options={[
          { value: 'draft', label: 'Draft' },
          { value: 'published', label: 'Published' },
          { value: 'archived', label: 'Archived' },
        ]}
        defaultValue="draft"
        searchable
        clearable
        block
      />
      <Editable label="Release Date (DateTime)" type="date" variant="outline" defaultValue="2026-12-03" block />
      <Editable
        label="Native Browser Select"
        type="select"
        native
        variant="outline"
        options={[{ value: 'id', label: 'Indonesia' }, { value: 'en', label: 'English' }]}
        defaultValue="id"
        block
      />
      <Editable label="Email Input" type="email" variant="outline" defaultValue="team@vibeui.id" block />
      <Editable
        label="Notes (Textarea)"
        type="textarea"
        variant="outline"
        rows={2}
        autoResize
        defaultValue="Enter commits, Shift+Enter inserts a newline."
        block
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'keyboard-errors',
                        'titleKey' => 'components.editable.sections.keyboard_errors.title',
                        'descKey' => 'components.editable.sections.keyboard_errors.desc',
                        'tables' => [
                            [
                                'id' => 'keyboard-shortcuts-ref',
                                'mode' => 'slots',
                                'headersKey' => 'components.editable.sections.keyboard_errors.headers',
                                'items' => [
                                    ['Enter', 'components.editable.sections.keyboard_errors.rows.enter'],
                                    ['Shift + Enter', 'components.editable.sections.keyboard_errors.rows.shift_enter'],
                                    ['Ctrl / Cmd + Enter', 'components.editable.sections.keyboard_errors.rows.ctrl_enter'],
                                    ['Esc', 'components.editable.sections.keyboard_errors.rows.esc'],
                                    ['Blur / Outside Click', 'components.editable.sections.keyboard_errors.rows.blur'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => 'api-mode',
                        'titleKey' => 'components.editable.sections.api.title',
                        'descKey' => 'components.editable.sections.api.desc',
                        'previewTitleKey' => 'components.editable.sections.api.preview',
                        'demo' => 'editable-api',
                        'code' => <<<'TSX'
import { Editable, useVibeToast } from '@teknovate/vibeui';

async function patchProfile(field: string, value: string) {
  const res = await fetch('/api/editable/profile', {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ [field]: value }),
  });
  const data = await res.json();
  if (!res.ok) {
    const firstErr = data?.errors?.[field]?.[0] ?? data?.message ?? 'Save failed.';
    throw new Error(firstErr);
  }
  return data;
}

export function EditableRestExample() {
  const toast = useVibeToast();

  return (
    <div className="grid gap-4 sm:grid-cols-2">
      <Editable
        label="Display Name (min:3)"
        name="display_name"
        defaultValue="Fahril Teknovate"
        variant="outline"
        block
        onSave={async (next) => {
          const data = await patchProfile('display_name', next);
          toast.success(data.message);
        }}
      />
      <Editable
        label="Contact Email (422 validation demo)"
        type="email"
        name="email"
        defaultValue="hello@vibeui.id"
        variant="outline"
        block
        onSave={async (next) => {
          const data = await patchProfile('email', next);
          toast.success(data.message);
        }}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'backend-controller',
                        'titleKey' => 'components.editable.sections.backend.title',
                        'descKey' => 'components.editable.sections.backend.desc',
                        'codeTabs' => [
                            [
                                'id' => 'inertia',
                                'labelKey' => 'components.editable.sections.backend.tab_inertia',
                                'captionKey' => 'components.editable.sections.backend.inertia_desc',
                                'titleKey' => 'components.editable.sections.backend.inertia_title',
                                'language' => 'tsx',
                                'lineNumbers' => true,
                                'maxHeight' => '380px',
                                'code' => <<<'TSX'
import { useForm, router } from '@inertiajs/react';
import { Editable, VibeForm } from '@teknovate/vibeui';

export function ProfileInlineForm({ user }: { user: { id: number; name: string; email: string } }) {
  const form = useForm({ name: user.name, email: user.email });

  const saveField = (field: 'name' | 'email', nextValue: string) =>
    new Promise<void>((resolve, reject) => {
      router.patch(
        `/users/${user.id}/inline`,
        { [field]: nextValue },
        {
          preserveScroll: true,
          onSuccess: () => resolve(),
          onError: (errors) => reject(new Error(errors[field] ?? 'Validation failed.')),
        },
      );
    });

  return (
    <VibeForm errors={form.errors} processing={form.processing} className="grid gap-4 sm:grid-cols-2">
      <Editable
        label="Display Name"
        name="name"
        value={form.data.name}
        variant="outline"
        savedToast
        block
        onSave={(val) => saveField('name', val)}
        onValueChange={(val) => form.setData('name', val)}
      />
      <Editable
        label="Email Address"
        type="email"
        name="email"
        value={form.data.email}
        variant="outline"
        savedToast
        block
        onSave={(val) => saveField('email', val)}
        onValueChange={(val) => form.setData('email', val)}
      />
    </VibeForm>
  );
}
TSX,
                            ],
                            [
                                'id' => 'api',
                                'labelKey' => 'components.editable.sections.backend.tab_handler',
                                'captionKey' => 'components.editable.sections.backend.handler_desc',
                                'titleKey' => 'components.editable.sections.backend.handler_title',
                                'language' => 'ts',
                                'lineNumbers' => true,
                                'maxHeight' => '380px',
                                'code' => <<<'TS'
// Example PATCH /api/projects/:id handler (Next.js / Hono / Express compatible)
export async function PATCH(req: Request, context: { params: { id: string } }) {
  const payload = await req.json() as { title?: string; status?: string; price?: number };

  if (payload.title !== undefined && payload.title.trim().length < 3) {
    return Response.json(
      {
        message: 'Validation failed.',
        errors: { title: ['Title must be at least 3 characters.'] },
      },
      { status: 422 },
    );
  }

  return Response.json({
    success: true,
    id: Number(context.params.id),
    message: `Item #${context.params.id} updated successfully.`,
  });
}
TS,
                            ],
                            [
                                'id' => 'contract-types',
                                'labelKey' => 'components.editable.sections.backend.tab_contract',
                                'captionKey' => 'components.editable.sections.backend.contract_code_desc',
                                'titleKey' => 'components.editable.sections.backend.contract_code_title',
                                'language' => 'ts',
                                'lineNumbers' => true,
                                'maxHeight' => '380px',
                                'code' => <<<'TS'
export interface InlinePatchResponse {
  success: boolean;
  value?: string;
  display?: string;
  message?: string;
}

export interface ValidationError422 {
  message: string;
  errors: Record<string, string[]>;
}
TS,
                            ],
                        ],
                        'tables' => [
                            [
                                'id' => 'backend-json-contract',
                                'titleKey' => 'components.editable.sections.backend.contract_title',
                                'descKey' => 'components.editable.sections.backend.contract_desc',
                                'mode' => 'events',
                                'headersKey' => 'components.editable.sections.backend.contract_headers',
                                'items' => [
                                    ['PATCH Request', '{ [name]: nextValue } (JSON / Inertia payload)', 'components.editable.sections.backend.contract_rows.req'],
                                    ['200 OK', '{ "success": true, "display": "...", "message": "..." }', 'components.editable.sections.backend.contract_rows.ok'],
                                    ['422 Unprocessable', '{ "message": "...", "errors": { "[field]": ["..."] } }', 'components.editable.sections.backend.contract_rows.err'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => 'vibe-components',
                        'titleKey' => 'components.editable.sections.widgets.title',
                        'descKey' => 'components.editable.sections.widgets.desc',
                        'previewTitleKey' => 'components.editable.sections.widgets.preview',
                        'demo' => 'editable-widgets',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { DateTime, Editable, InputCurrency, Select, Textarea } from '@teknovate/vibeui';

export function SlottedVibeWidgets() {
  const [price, setPrice] = useState('250000');

  return (
    <Editable
      label="Unit Price (InputCurrency)"
      name="price"
      value={price}
      formatDisplay={(raw) => `Rp ${Number(raw || 0).toLocaleString('id-ID')}`}
      variant="underline"
      actions
      savedToast
      block
      onValueChange={setPrice}
      renderEditor={({ value, setValue }) => (
        <InputCurrency
          prefix="Rp"
          thousandSeparator="."
          decimalSeparator=","
          value={value}
          onValueChange={setValue}
          autoFocus
        />
      )}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'card-demo',
                        'titleKey' => 'components.editable.sections.card_demo.title',
                        'descKey' => 'components.editable.sections.card_demo.desc',
                        'previewTitleKey' => 'components.editable.sections.card_demo.preview',
                        'demo' => 'editable-card',
                        'code' => <<<'TSX'
import { Card, CardContent, CardHeader, CardTitle, Editable } from '@teknovate/vibeui';

export function EditableCampaignCard() {
  return (
    <Card className="max-w-lg">
      <CardHeader>
        <CardTitle>
          <Editable defaultValue="Q4 Product Launch" variant="flush" savedToast block />
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-3">
        <Editable type="select" defaultValue="active" options={[{ value: 'active', label: 'Active' }, { value: 'paused', label: 'Paused' }]} variant="flush" />
        <Editable type="date" defaultValue="2026-12-28" variant="flush" />
        <Editable type="textarea" rows={2} defaultValue="Cross-channel campaign assets" variant="flush" block />
      </CardContent>
    </Card>
  );
}
TSX,
                    ],
                    [
                        'id' => 'table-demo',
                        'titleKey' => 'components.editable.sections.table_demo.title',
                        'descKey' => 'components.editable.sections.table_demo.desc',
                        'previewTitleKey' => 'components.editable.sections.table_demo.preview',
                        'demo' => 'editable-table',
                        'code' => <<<'TSX'
import { Editable, Table, TableBody, TableCell, TableRow } from '@teknovate/vibeui';

export function EditableTableCells({ rows }: { rows: Array<{ id: number; title: string; status: string }> }) {
  return (
    <Table>
      <TableBody>
        {rows.map((row) => (
          <TableRow key={row.id}>
            <TableCell>
              <Editable defaultValue={row.title} variant="flush" savedToast block />
            </TableCell>
            <TableCell>
              <Editable type="select" defaultValue={row.status} options={[{ value: 'active', label: 'Active' }, { value: 'draft', label: 'Draft' }]} variant="flush" savedToast />
            </TableCell>
          </TableRow>
        ))}
      </TableBody>
    </Table>
  );
}
TSX,
                    ],
                    [
                        'id' => 'datatable-demo',
                        'titleKey' => 'components.editable.sections.datatable.title',
                        'descKey' => 'components.editable.sections.datatable.desc',
                        'previewTitleKey' => 'components.editable.sections.datatable.preview',
                        'demo' => 'editable-datatable',
                        'code' => <<<'TSX'
import { DataTable, type DataTableColumn } from '@teknovate/vibeui';

const columns: Array<DataTableColumn<Member>> = [
  { key: 'id', title: 'ID', sortable: true, sortType: 'number' },
  {
    key: 'name',
    title: 'Name',
    sortable: true,
    editable: {
      type: 'text',
      block: true,
      onSave: async (row, field, value) => patchMember(row.id, { [field]: value }),
    },
  },
  {
    key: 'role',
    title: 'Role',
    editable: {
      type: 'select',
      options: [{ value: 'admin', label: 'Admin' }, { value: 'editor', label: 'Editor' }],
      onSave: async (row, field, value) => patchMember(row.id, { [field]: value }),
    },
  },
];

export function MembersEditableTable({ members }: { members: Member[] }) {
  return <DataTable rows={members} columns={columns} defaultPerPage={5} perPageOptions={[5, 10]} />;
}
TSX,
                    ],
                    [
                        'id' => 'local-form',
                        'titleKey' => 'components.editable.sections.local_form.title',
                        'descKey' => 'components.editable.sections.local_form.desc',
                        'previewTitleKey' => 'components.editable.sections.local_form.preview',
                        'demo' => 'editable-local-form',
                        'code' => <<<'TSX'
import { Button, Editable, VibeForm } from '@teknovate/vibeui';

export function BatchEditableForm() {
  return (
    <VibeForm
      autoSubmit={false}
      onSubmit={(e) => {
        e.preventDefault();
        const data = Object.fromEntries(new FormData(e.currentTarget));
        console.log('Batch submit:', data);
      }}
      className="flex flex-wrap items-center justify-center gap-3"
    >
      <Editable name="display_name" defaultValue="Edit locally, submit with button" variant="outline" />
      <Button type="submit">Save Batch Form</Button>
    </VibeForm>
  );
}
TSX,
                    ],
                    [
                        'id' => 'events-api',
                        'titleKey' => 'components.editable.sections.events_api.title',
                        'descKey' => 'components.editable.sections.events_api.desc',
                        'previewTitleKey' => 'components.editable.sections.events_api.preview',
                        'demo' => 'editable-events',
                        'code' => <<<'TSX'
import { Editable } from '@teknovate/vibeui';

export function EditableLifecycleExample() {
  return (
    <Editable
      label="Lifecycle Target"
      defaultValue="Monitor editable callbacks"
      variant="outline"
      actions
      block
      onEditStart={() => console.log('enter edit')}
      onSave={async (next) => await saveToApi(next)}
      onSaved={(val) => console.log('saved:', val)}
      onCancel={() => console.log('cancelled')}
      onError={(msg) => console.warn('error:', msg)}
    />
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
                    ['displayValue', 'ReactNode', '—', 'components.editable.props.displayValue'],
                    ['type', "'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'datetime' | 'time' | 'textarea' | 'select'", "'text'", 'components.editable.props.type'],
                    ['options', 'EditableOption[]', '[]', 'components.editable.props.options'],
                    ['searchable', 'boolean', 'false', 'components.editable.props.searchable'],
                    ['clearable', 'boolean', 'false', 'components.editable.props.clearable'],
                    ['native', 'boolean', 'false', 'components.editable.props.native'],
                    ['label', 'ReactNode', '—', 'components.editable.props.label'],
                    ['description', 'ReactNode', '—', 'components.editable.props.description'],
                    ['placeholder', 'string', "'Enter value...'", 'components.editable.props.placeholder'],
                    ['emptyText', 'string', "'Click to edit'", 'components.editable.props.emptyText'],
                    ['variant', "'ghost' | 'outline' | 'underline' | 'flush'", "'ghost'", 'components.editable.props.variant'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.editable.props.size'],
                    ['trigger', "'click' | 'dblclick' | 'button'", "'click'", 'components.editable.props.trigger'],
                    ['icon', 'ReactNode', '—', 'components.editable.props.icon'],
                    ['showEditIcon', "boolean | 'hover'", 'true', 'components.editable.props.showEditIcon'],
                    ['block', 'boolean', 'false', 'components.editable.props.block'],
                    ['wrapperClassName', 'string', '—', 'components.editable.props.wrapperClassName'],
                    ['className', 'string', '—', 'components.editable.props.className'],
                ],
                'propGroups' => [
                    [
                        'id' => 'api-editable-behavior',
                        'titleKey' => 'components.editable.propGroups.behavior.title',
                        'descKey' => 'components.editable.propGroups.behavior.desc',
                        'items' => [
                            ['actions', 'boolean', 'false', 'components.editable.props.actions'],
                            ['actionLayout', "'auto' | 'inline' | 'below'", "'auto'", 'components.editable.props.actionLayout'],
                            ['editLabel', 'string', "'Edit'", 'components.editable.props.editLabel'],
                            ['saveLabel', 'string', "'Save'", 'components.editable.props.saveLabel'],
                            ['cancelLabel', 'string', "'Cancel'", 'components.editable.props.cancelLabel'],
                            ['saveOnBlur', "boolean | 'auto'", "'auto'", 'components.editable.props.saveOnBlur'],
                            ['saveOnChange', "boolean | 'auto'", "'auto'", 'components.editable.props.saveOnChange'],
                            ['submitOnEnter', 'boolean', 'true', 'components.editable.props.submitOnEnter'],
                            ['autoResize', 'boolean', 'true', 'components.editable.props.autoResize'],
                            ['rows', 'number', '3', 'components.editable.props.rows'],
                            ['disabled', 'boolean', 'false', 'components.editable.props.disabled'],
                            ['readOnly', 'boolean', 'false', 'components.editable.props.readOnly'],
                            ['required', 'boolean', 'false', 'components.editable.props.required'],
                            ['error', 'string | boolean | null', 'null', 'components.editable.props.error'],
                            ['errorName', 'string', '—', 'components.editable.props.errorName'],
                            ['savedToast', 'boolean | string', 'false', 'components.editable.props.savedToast'],
                        ],
                    ],
                    [
                        'id' => 'api-editable-slots',
                        'titleKey' => 'components.editable.propGroups.slots.title',
                        'descKey' => 'components.editable.propGroups.slots.desc',
                        'items' => [
                            ['display', 'ReactNode', '—', 'components.editable.props.display'],
                            ['prefix', 'ReactNode', '—', 'components.editable.props.prefix'],
                            ['suffix', 'ReactNode', '—', 'components.editable.props.suffix'],
                            ['formatDisplay', '(value: string) => ReactNode', '—', 'components.editable.props.formatDisplay'],
                            ['renderEditor', '(ctx: EditableEditorContext) => ReactNode', '—', 'components.editable.props.renderEditor'],
                        ],
                    ],
                    [
                        'id' => 'api-editable-callbacks',
                        'titleKey' => 'components.editable.propGroups.callbacks.title',
                        'descKey' => 'components.editable.propGroups.callbacks.desc',
                        'items' => [
                            ['onValueChange', '(value: string) => void', '—', 'components.editable.props.onValueChange'],
                            ['onSave', '(value: string) => void | Promise<void>', '—', 'components.editable.props.onSave'],
                            ['onEditStart', '() => void', '—', 'components.editable.props.onEditStart'],
                            ['onSaved', '(value: string) => void', '—', 'components.editable.props.onSaved'],
                            ['onCancel', '() => void', '—', 'components.editable.props.onCancel'],
                            ['onError', '(message: string, error: unknown) => void', '—', 'components.editable.props.onError'],
                        ],
                    ],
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
                    [
                        'id' => 'editable-editor-context',
                        'titleKey' => 'components.editable.propGroups.editorContext.title',
                        'descKey' => 'components.editable.propGroups.editorContext.desc',
                        'headersKey' => 'components.editable.propGroups.editorContext.headers',
                        'items' => [
                            ['value', 'string', 'components.editable.propGroups.editorContext.items.value'],
                            ['setValue', '(next: string) => void', 'components.editable.propGroups.editorContext.items.setValue'],
                            ['commit', '(next?: string) => Promise<void>', 'components.editable.propGroups.editorContext.items.commit'],
                            ['cancel', '() => void', 'components.editable.propGroups.editorContext.items.cancel'],
                            ['saving', 'boolean', 'components.editable.propGroups.editorContext.items.saving'],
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
import { DynamicForm } from '@teknovate/vibeui';

export function DynamicOverview() {
  return (
    <DynamicForm
      name="skills"
      label="Technical Skills"
      min={1}
      max={5}
      fields={[
        { name: 'skill', label: 'Skill Name', placeholder: 'TypeScript, React, Tailwind...', required: true },
        {
          name: 'level',
          label: 'Proficiency',
          type: 'select',
          options: [
            { value: 'mid', label: 'Intermediate' },
            { value: 'senior', label: 'Senior' },
          ],
        },
      ]}
      defaultItems={[{ id: '1', skill: 'React 19', level: 'senior' }]}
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
import { DynamicForm } from '@teknovate/vibeui';

export function Example() {
  return (
    <DynamicForm
      name="contacts"
      label="Team Contacts"
      fields={[{ name: 'email', label: 'Email Address', type: 'email', placeholder: 'member@company.com' }]}
    />
  );
}
TSX,
                ],
                'sections' => [
                    [
                        'id' => 'basic-usage',
                        'titleKey' => 'components.dynamic-form.sections.basic_usage.title',
                        'descKey' => 'components.dynamic-form.sections.basic_usage.desc',
                        'demo' => 'dynamic-form-basic',
                        'code' => <<<'TSX'
import { DynamicForm } from '@teknovate/vibeui';

export function DynamicBasic() {
  return (
    <DynamicForm
      name="experiences"
      label="Work Experience"
      min={1}
      max={5}
      addText="Add Experience"
      schema={[
        { name: 'company', label: 'Company', placeholder: 'Acme Corp', required: true },
        { name: 'position', label: 'Role / Title', placeholder: 'Web Developer', required: true },
        { name: 'type', label: 'Employment Type', type: 'select', options: [{ value: 'fulltime', label: 'Full-time' }, { value: 'contract', label: 'Contract' }] },
        { name: 'start_date', label: 'Start Date', type: 'date-time' },
        { name: 'notes', label: 'Responsibilities', type: 'textarea', rows: 2, colSpan: 2 },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'prepopulated',
                        'titleKey' => 'components.dynamic-form.sections.prepopulated.title',
                        'descKey' => 'components.dynamic-form.sections.prepopulated.desc',
                        'demo' => 'dynamic-form-prepopulated',
                        'code' => <<<'TSX'
import { DynamicForm } from '@teknovate/vibeui';

export function DynamicPrepopulated() {
  return (
    <DynamicForm
      name="careers"
      label="Career History"
      defaultItems={[
        { id: '101', company: 'Teknovate Solution', position: 'Senior Frontend Engineer', type: 'fulltime', start_date: '2023-02-15' },
        { id: '102', company: 'Inovasi Digital Labs', position: 'UI/UX Engineer', type: 'contract', start_date: '2022-06-01' },
      ]}
      schema={[
        { name: 'company', label: 'Company', required: true },
        { name: 'position', label: 'Role', required: true },
        { name: 'type', label: 'Type', type: 'select', options: [{ value: 'fulltime', label: 'Full-time' }, { value: 'contract', label: 'Contract' }] },
        { name: 'start_date', label: 'Start Date', type: 'date-time' },
      ]}
    />
  );
}
TSX,
                    ],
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
                        'id' => 'table-variant',
                        'titleKey' => 'components.dynamic-form.sections.table_variant.title',
                        'descKey' => 'components.dynamic-form.sections.table_variant.desc',
                        'demo' => 'dynamic-form-table-order',
                        'code' => <<<'TSX'
import { DynamicForm } from '@teknovate/vibeui';

export function DynamicOrderTable() {
  return (
    <DynamicForm
      name="order_items"
      label="Order Line Items"
      variant="table"
      addText="Add Line Item"
      min={1}
      schema={[
        { name: 'item_name', label: 'Product / Service', required: true },
        { name: 'category', label: 'Category', type: 'select', options: [{ value: 'hw', label: 'Hardware' }, { value: 'sw', label: 'Software' }] },
        { name: 'qty', label: 'Qty', type: 'number', defaultValue: '1' },
        { name: 'due_date', label: 'Ship Date', type: 'date-time' },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'schema-mode',
                        'titleKey' => 'components.dynamic-form.sections.schema_mode.title',
                        'descKey' => 'components.dynamic-form.sections.schema_mode.desc',
                        'demo' => 'dynamic-form-schema-mode',
                        'code' => <<<'TSX'
import { DynamicForm } from '@teknovate/vibeui';

export function DynamicSchemaMode() {
  return (
    <DynamicForm
      name="education"
      label="Education History"
      variant="bordered"
      schema={[
        { name: 'institution', label: 'Institution / University', required: true },
        { name: 'degree', label: 'Degree Level', type: 'select', options: [{ value: 's1', label: "Bachelor's" }, { value: 's2', label: "Master's" }] },
        { name: 'graduation_date', label: 'Graduation Date', type: 'date-time' },
        { name: 'achievements', label: 'Honors', type: 'textarea', colSpan: 2 },
      ]}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'select-remote',
                        'titleKey' => 'components.dynamic-form.sections.select_remote.title',
                        'descKey' => 'components.dynamic-form.sections.select_remote.desc',
                        'minHeight' => '340px',
                        'demo' => 'dynamic-form-select-remote',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { DateTime, DynamicForm, Input, Select, SelectRemote, type DynamicFormItem } from '@teknovate/vibeui';

export function TasksRepeater() {
  const [tasks, setTasks] = useState<DynamicFormItem[]>([{ id: '1', title: 'Audit accessibility', assignee: '', priority: 'high' }]);
  return (
    <DynamicForm
      items={tasks}
      onItemsChange={setTasks}
      renderItem={(item, _idx, updateItem) => (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <Input label="Task Title" value={String(item.title ?? '')} onChange={(e) => updateItem({ title: e.currentTarget.value })} />
          <SelectRemote label="Assignee" api="/docs/select/api" clearable value={String(item.assignee ?? '')} onValueChange={(v) => updateItem({ assignee: String(v ?? '') })} />
          <Select label="Priority" value={String(item.priority ?? 'high')} onValueChange={(v) => updateItem({ priority: String(v ?? '') })} options={[{ value: 'high', label: 'High' }, { value: 'medium', label: 'Medium' }]} />
          <DateTime label="Due Date" value={String(item.due_date ?? '')} onValueChange={(v) => updateItem({ due_date: String(v ?? '') })} />
        </div>
      )}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'custom-render',
                        'titleKey' => 'components.dynamic-form.sections.custom_render.title',
                        'descKey' => 'components.dynamic-form.sections.custom_render.desc',
                        'demo' => 'dynamic-form-custom-render',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { DynamicForm, Input, Select, type DynamicFormItem } from '@teknovate/vibeui';

export function CustomRepeater() {
  const [rules, setRules] = useState<DynamicFormItem[]>([
    { id: 'r-1', method: 'POST', path: '/api/webhooks/stripe' },
  ]);

  return (
    <DynamicForm
      label="Route Access Policies (renderItem)"
      items={rules}
      onItemsChange={setRules}
      createItem={() => ({ id: `r-${Date.now()}`, method: 'GET', path: '/api/' })}
      renderItem={(item, idx, updateItem) => (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
          <Select
            label={`Rule #${idx + 1} Method`}
            value={String(item.method ?? 'GET')}
            onValueChange={(v) => updateItem({ method: String(v) })}
            options={[
              { value: 'GET', label: 'GET' },
              { value: 'POST', label: 'POST' },
              { value: 'DELETE', label: 'DELETE' },
            ]}
          />
          <div className="sm:col-span-2">
            <Input
              label="Route Path"
              value={String(item.path ?? '')}
              onChange={(e) => updateItem({ path: e.currentTarget.value })}
            />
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
import { DynamicForm } from '@teknovate/vibeui';

export function RepeaterBounds() {
  return (
    <DynamicForm
      label="Escalation Channels"
      min={0}
      max={3}
      collapsible
      confirmDelete
      confirmDeleteTitle="Remove escalation channel?"
      dragHandle="visible"
      addText="Add Escalation Channel"
      emptyTitle="No Channels Configured"
      fields={[
        { name: 'email', label: 'Email', type: 'email', required: true },
        { name: 'channel', label: 'Severity', type: 'select', options: [{ value: 'critical', label: 'Critical' }] },
        { name: 'notes', label: 'Notes', type: 'textarea', rows: 2, colSpan: 2 },
        { name: 'active', label: 'Enabled', type: 'checkbox', defaultValue: true },
      ]}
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
import { Button, DynamicForm, FormActions, VibeForm, useVibeToast, type DynamicFormItem } from '@teknovate/vibeui';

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
                    ['id', 'string', 'React.useId()', 'components.dynamic-form.props.id'],
                    ['name', 'string', '—', 'components.dynamic-form.props.name'],
                    ['items', 'DynamicFormItem[]', '—', 'components.dynamic-form.props.items'],
                    ['defaultItems', 'DynamicFormItem[]', '—', 'components.dynamic-form.props.defaultItems'],
                    ['defaultCount', 'number', '1', 'components.dynamic-form.props.defaultCount'],
                    ['onItemsChange', '(items: DynamicFormItem[]) => void', '—', 'components.dynamic-form.props.onItemsChange'],
                    ['fields', 'DynamicFormFieldSchema[]', 'Key/Value schema', 'components.dynamic-form.props.fields'],
                    ['schema', 'DynamicFormFieldSchema[]', 'Alias for fields', 'components.dynamic-form.props.schema'],
                    ['renderItem', '(item, index, updateItem) => ReactNode', '—', 'components.dynamic-form.props.renderItem'],
                    ['createItem', '() => DynamicFormItem', 'auto id factory', 'components.dynamic-form.props.createItem'],
                    ['min', 'number', '0', 'components.dynamic-form.props.min'],
                    ['max', 'number', '—', 'components.dynamic-form.props.max'],
                    ['allowReorder', 'boolean', 'true', 'components.dynamic-form.props.allowReorder'],
                    ['allowDuplicate', 'boolean', 'true', 'components.dynamic-form.props.allowDuplicate'],
                    ['collapsible', 'boolean', 'false', 'components.dynamic-form.props.collapsible'],
                    ['confirmDelete', 'boolean', 'false', 'components.dynamic-form.props.confirmDelete'],
                    ['confirmDeleteTitle', 'string', "'Delete row?'", 'components.dynamic-form.props.confirmDeleteTitle'],
                    ['confirmDeleteMessage', 'string', "'Are you sure you want to remove this row?'", 'components.dynamic-form.props.confirmDeleteMessage'],
                    ['confirmDeleteText', 'string', "'Delete'", 'components.dynamic-form.props.confirmDeleteText'],
                    ['confirmCancelText', 'string', "'Cancel'", 'components.dynamic-form.props.confirmCancelText'],
                    ['dragHandle', "'visible' | 'hover' | 'hidden'", "'visible'", 'components.dynamic-form.props.dragHandle'],
                    ['variant', "'card' | 'bordered' | 'table' | 'ghost'", "'card'", 'components.dynamic-form.props.variant'],
                    ['addText', 'string', "'Add row'", 'components.dynamic-form.props.addText'],
                    ['addButtonVariant', 'ButtonVariant', "'secondary'", 'components.dynamic-form.props.addButtonVariant'],
                    ['addButtonSize', 'ButtonSize', "'sm'", 'components.dynamic-form.props.addButtonSize'],
                    ['emptyTitle', 'string', "'No entries yet'", 'components.dynamic-form.props.emptyTitle'],
                    ['emptyDescription', 'string', "'Add a new item to start building this collection.'", 'components.dynamic-form.props.emptyDescription'],
                    ['label', 'ReactNode', '—', 'components.dynamic-form.props.label'],
                    ['description', 'ReactNode', '—', 'components.dynamic-form.props.description'],
                    ['error', 'string | boolean | null', 'null', 'components.dynamic-form.props.error'],
                    ['errorName', 'string', '—', 'components.dynamic-form.props.errorName'],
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
                            ['DynamicFormFieldSchema.type', "'input' | 'text' | 'email' | 'number' | 'url' | 'password' | 'tel' | 'date' | 'date-time' | 'datetime' | 'time' | 'textarea' | 'select' | 'checkbox' | 'switch'", 'components.dynamic-form.propGroups.schema.items.schema_type'],
                            ['DynamicFormFieldSchema.placeholder', 'string', 'components.dynamic-form.propGroups.schema.items.schema_placeholder'],
                            ['DynamicFormFieldSchema.options', 'VibeSelectOption[]', 'components.dynamic-form.propGroups.schema.items.schema_options'],
                            ['DynamicFormFieldSchema.required', 'boolean', 'components.dynamic-form.propGroups.schema.items.schema_required'],
                            ['DynamicFormFieldSchema.rows', 'number', 'components.dynamic-form.propGroups.schema.items.schema_rows'],
                            ['DynamicFormFieldSchema.defaultValue', 'string | number | boolean', 'components.dynamic-form.propGroups.schema.items.schema_defaultValue'],
                            ['DynamicFormFieldSchema.colSpan', '1 | 2', 'components.dynamic-form.propGroups.schema.items.schema_colSpan'],
                            ['DynamicFormItem.id', 'string', 'components.dynamic-form.propGroups.schema.items.item_id'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
