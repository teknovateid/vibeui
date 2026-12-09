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
                'badges' => ['variant', 'size', 'viewable', 'prefix / suffix', 'leadingIcon / trailingIcon', 'error'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input.sections.overview.title',
                        'descKey' => 'components.input.sections.overview.desc',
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
                    ['id', 'string', 'React.useId()', 'Unique DOM ID automatically linking <label>, description, and error messages.'],
                    ['name', 'string', '—', 'Form field name submitted in FormData / Inertia requests.'],
                    ['type', 'string', "'text'", 'Native HTML input type (text, email, password, url, search, etc.).'],
                    ['value / defaultValue', 'string | number | readonly string[]', '—', 'Controlled or uncontrolled input value.'],
                    ['placeholder', 'string', '—', 'Placeholder hint displayed when input value is empty.'],
                    ['label', 'ReactNode', '—', 'Accessible <label> linked automatically via htmlFor.'],
                    ['required', 'boolean', 'false', 'Renders red required asterisk and forwards HTML required validation.'],
                    ['description', 'ReactNode', '—', 'Helper text below the input bound via aria-describedby.'],
                    ['info', 'ReactNode', '—', 'Secondary inline hint badge/text positioned below the control.'],
                    ['error', 'string | boolean | null', 'null', 'Applies destructive border/ring tokens, aria-invalid="true", and validation message.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'Surface and focus style matching Vibe OKLCH tokens.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height, horizontal padding, border radius, and font scale.'],
                    ['leadingIcon', 'ReactNode', '—', 'Icon node fixed cleanly inside the leading edge of the field.'],
                    ['trailingIcon', 'ReactNode', '—', 'Icon node fixed inside the trailing edge (hidden when password toggle renders).'],
                    ['prefix', 'ReactNode', '—', 'Joined inline affix segment immediately before the input element.'],
                    ['suffix', 'ReactNode', '—', 'Joined inline affix segment immediately after the input element.'],
                    ['viewable', 'boolean', 'false', 'Adds an accessible show/hide password toggle button when type="password".'],
                    ['disabled / readOnly', 'boolean', 'false', 'Standard native HTML disabled and readOnly states.'],
                    ['wrapperClassName', 'string', '—', 'Extra Tailwind utility classes applied to the outer field container.'],
                    ['className', 'string', '—', 'Additional classes merged onto the underlying <input> element (use rounded-full for pills).'],
                ],
                'propGroups' => [
                    [
                        'id' => 'field-primitives',
                        'titleKey' => 'components.input.propGroups.field.title',
                        'descKey' => 'components.input.propGroups.field.desc',
                        'headers' => ['Primitive', 'Signature', 'Purpose'],
                        'items' => [
                            ['FieldLabel', '{ htmlFor, label, required, description, descriptionId }', 'Shared label & description header reused across all 18 form controls.'],
                            ['FieldMessage', '{ id, error, info, marginClassName }', 'Shared accessible error / info message slot linked via aria-describedby.'],
                            ['buildDescribedBy', '(descriptionId, messageId, custom?) => string | undefined', 'Merges description and validation IDs safely for screen readers.'],
                        ],
                    ],
                ],
            ],

            'input-otp' => [
                'route' => 'docs.react.input.otp',
                'groupKey' => 'forms',
                'badges' => ['length', 'mask', 'alphanumeric', 'separator', 'useWebOtp', 'onComplete'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-otp.sections.overview.title',
                        'descKey' => 'components.input-otp.sections.overview.desc',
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
                    ['id', 'string', 'React.useId()', 'Unique base ID linked to hidden input and screen-reader field labels.'],
                    ['name', 'string', '—', 'Submits aggregated OTP characters via hidden <input name>.'],
                    ['label / description / info', 'ReactNode', '—', 'Standard field label, bottom description, and hint note.'],
                    ['error', 'string | boolean | null', 'null', 'Highlights all OTP slots with destructive ring & error message.'],
                    ['length', 'number', '6', 'Number of individual digit/character slots rendered.'],
                    ['value / defaultValue', 'string', "''", 'Controlled or uncontrolled concatenated OTP string.'],
                    ['onValueChange', '(value: string) => void', '—', 'Fires whenever any slot changes or a full code is pasted.'],
                    ['onComplete', '(value: string) => void', '—', 'Fires immediately once entered length reaches `length`.'],
                    ['mask', 'boolean', 'false', 'Renders password dot masking (type="password") inside slots.'],
                    ['alphanumeric', 'boolean', 'false', 'Allows A–Z letters alongside 0–9 digits instead of numeric-only filtering.'],
                    ['separator', 'ReactNode', '—', 'Divider element (e.g. "–" or "-") placed after `separatorAt`.'],
                    ['separatorAt', 'number', 'Math.floor(length / 2)', 'Zero-based slot index after which `separator` is rendered.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled'", "'default'", 'Surface style of individual OTP slot boxes.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Slot dimensions (32px xs up to 56px xl) and typography scale.'],
                    ['useWebOtp', 'boolean', 'false', 'Enables progressive WebOTP API SMS autofill when supported.'],
                    ['autoFocus', 'boolean', 'false', 'Focuses the first empty slot automatically on mount.'],
                    ['disabled / readOnly / required', 'boolean', 'false', 'Prevents editing or marks required validation state.'],
                    ['wrapperClassName / className', 'string', '—', 'Custom Tailwind classes for outer wrapper or inner slot grid.'],
                ],
            ],

            'input-currency' => [
                'route' => 'docs.react.input.currency',
                'groupKey' => 'forms',
                'badges' => ['prefix', 'thousandSeparator', 'decimalSeparator', 'precision', 'allowNegative', 'onValueChange'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-currency.sections.overview.title',
                        'descKey' => 'components.input-currency.sections.overview.desc',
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
                    ['prefix', 'ReactNode', "'Rp'", 'Default currency symbol affixed cleanly before the number value.'],
                    ['thousandSeparator', 'string', "'.'", 'Character grouping thousands visually inside the text field.'],
                    ['decimalSeparator', 'string', "','", 'Character separating integer from fractional digits.'],
                    ['precision', 'number', '0', 'Maximum fractional decimal digits preserved during parsing and display.'],
                    ['allowNegative', 'boolean', 'false', 'Permits leading "-" sign for refunds, offsets, or balances.'],
                    ['value / defaultValue', 'string | number | null', "''", 'Numeric float or string synced cleanly with formatted display.'],
                    ['onValueChange', '(raw: string, numeric: number | null) => void', '—', 'Returns clean unformatted raw decimal string plus parsed JS float.'],
                    ['placeholder', 'string', "'0'", 'Empty placeholder rendered inside the input.'],
                    ['label / description / info / error', 'ReactNode / string | boolean | null', '—', 'Inherited from Input for complete accessibility and validation.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Inherits all 6 variants and 5 height scales from <Input>.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'number-utilities',
                        'titleKey' => 'components.input-currency.propGroups.utilities.title',
                        'descKey' => 'components.input-currency.propGroups.utilities.desc',
                        'headers' => ['Helper', 'Signature', 'Purpose'],
                        'items' => [
                            ['parseNumericString', '(rawInput, opts) => { raw: string; numeric: number | null }', 'Strips thousand separators and normalizes decimal input safely.'],
                            ['formatNumericDisplay', '(val, opts) => string', 'Formats numbers or raw strings using target locale separators and precision.'],
                        ],
                    ],
                ],
            ],

            'input-number' => [
                'route' => 'docs.react.input.number',
                'groupKey' => 'forms',
                'badges' => ['min / max / step', 'clamp', 'stepper', 'keyboard', 'precision', 'suffix'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-number.sections.overview.title',
                        'descKey' => 'components.input-number.sections.overview.desc',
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
                    ['value / defaultValue', 'number | string | null', "''", 'Controlled or initial numerical value.'],
                    ['onValueChange', '(value: number | null) => void', '—', 'Fires with parsed JS float or null whenever cleared.'],
                    ['min / max', 'number', '—', 'Lower and upper boundaries enforced by steppers and blur/clamp handlers.'],
                    ['step', 'number', '1', 'Increment / decrement delta for stepper buttons and arrow keys.'],
                    ['clamp', 'boolean', 'false', 'Forces out-of-range manual entry into [min, max] when blurred.'],
                    ['stepper', 'boolean', 'false', 'Renders inline trailing minus/plus buttons scaled to field height.'],
                    ['keyboard', 'boolean', 'true', 'Enables ArrowUp / ArrowDown increment & decrement shortcuts.'],
                    ['precision', 'number', '0', 'Decimal precision allowed during typing and display formatting.'],
                    ['allowNegative', 'boolean', 'false', 'Enables leading minus sign for negative numbers.'],
                    ['thousandSeparator / decimalSeparator', 'string', "'.' / ','", 'Locale separators shared with formatted output.'],
                    ['prefix / suffix / variant / size / error', 'Inherited InputProps', '—', 'Full surface, affix, and accessible FieldMessage compatibility.'],
                ],
            ],

            'input-phone' => [
                'route' => 'docs.react.input.phone',
                'groupKey' => 'forms',
                'badges' => ['country', 'onCountryChange', 'clean', 'ID +62 / US +1 / SG +65 / JP +81'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-phone.sections.overview.title',
                        'descKey' => 'components.input-phone.sections.overview.desc',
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
                    ['country', 'string', "'ID'", 'Controlled ISO country code selecting dial prefix and mask template.'],
                    ['onCountryChange', '(countryCode: string) => void', '—', 'Fired whenever user switches country dial code selector.'],
                    ['value / defaultValue', 'string', "''", 'Controlled or initial local phone digits / formatted string.'],
                    ['onValueChange', '(formatted: string, rawDigits: string) => void', '—', 'Returns both visual masked phone string and normalized clean digits.'],
                    ['clean', 'boolean', 'false', 'Strips visual separators in hidden form output when submitting Forms.'],
                    ['size / variant', 'InputSize / InputVariant', "'md' / 'default'", 'Consistent field height and surface tokens.'],
                    ['label / description / info / error', 'ReactNode / string | boolean | null', '—', 'Accessible field labeling and validation feedback.'],
                    ['disabled / readOnly / required', 'boolean', 'false', 'Standard form input states.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'country-presets',
                        'titleKey' => 'components.input-phone.propGroups.presets.title',
                        'descKey' => 'components.input-phone.propGroups.presets.desc',
                        'headers' => ['Code', 'Dial', 'Mask Pattern'],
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
                'badges' => ['layout: split|grouped|stacked', 'unit', 'allowZero', 'min / max / step'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-quantity.sections.overview.title',
                        'descKey' => 'components.input-quantity.sections.overview.desc',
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
                    ['layout', "'split' | 'grouped' | 'stacked'", "'split'", 'Controls arrangement of decrement button, center readout, and increment button.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'ghost'", "'default'", 'Surface border and fill variant matching Input tokens.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height and square stepper button proportions.'],
                    ['value / defaultValue', 'number', '1', 'Controlled or initial integer quantity.'],
                    ['onValueChange', '(value: number) => void', '—', 'Invoked immediately when stepping or editing directly.'],
                    ['min / max / step', 'number', '1 / undefined / 1', 'Enforces floor/ceiling bounds and step increment size.'],
                    ['allowZero', 'boolean', 'false', 'Permits decrementing down to 0 when min=0.'],
                    ['unit', 'string', '—', 'Optional trailing unit suffix displayed inside the center value cell.'],
                    ['label / description / info / error', 'ReactNode / string | boolean | null', '—', 'Accessible labeling and validation UI.'],
                    ['disabled / readOnly', 'boolean', 'false', 'Disables stepper triggers and direct input typing.'],
                ],
            ],

            'input-generate' => [
                'route' => 'docs.react.input.generate',
                'groupKey' => 'forms',
                'badges' => ['random', 'uuid', 'pattern', 'slug', 'copyable', 'onGenerate'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-generate.sections.overview.title',
                        'descKey' => 'components.input-generate.sections.overview.desc',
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
      <InputGenerate label="License Pattern" generator="pattern" pattern="VIBE-XXXX-9999" uppercase />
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
                    ['generator', "'random' | 'uuid' | 'pattern' | 'slug' | 'none'", "'random'", 'Algorithm triggered by the regenerate action button.'],
                    ['length', 'number', '16', 'Character count generated when generator is random.'],
                    ['charset', "'alphanumeric' | 'numeric' | 'alphabetic' | 'uppercase' | 'lowercase' | 'hex' | string", "'alphanumeric'", 'Preset charset name or custom allowed character pool.'],
                    ['pattern', 'string', '—', 'Template mask where X=letter, 9=digit, *=any (when generator="pattern").'],
                    ['prefix / suffix', 'string', '—', 'Prepended or appended strings baked onto generated values.'],
                    ['chunk / separator', 'number / string', '0 / ""', 'Splits generated body into readable chunks (e.g. 4-char blocks).'],
                    ['uppercase', 'boolean', 'false', 'Forces generated body characters to uppercase.'],
                    ['copyable', 'boolean', 'true', 'Includes one-click clipboard copy button beside the generator trigger.'],
                    ['onValueChange / onGenerate', '(value: string) => void', '—', 'Notified on user typing or explicit regeneration.'],
                    ['size / variant / error / label', 'InputSize / InputVariant / ReactNode', "'md' / 'default'", 'Consistent field chrome and validation handling.'],
                ],
            ],

            'input-multiple' => [
                'route' => 'docs.react.input.multiple',
                'groupKey' => 'forms',
                'badges' => ['tags / chips', 'delimiters', 'paste split', 'maxItems', 'allowDuplicates'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-multiple.sections.overview.title',
                        'descKey' => 'components.input-multiple.sections.overview.desc',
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
                    ['value / defaultValue', 'string[]', '[]', 'Controlled or initial list of tag chip values.'],
                    ['onValueChange', '(tags: string[]) => void', '—', 'Fired whenever tags are added, pasted, or dismissed.'],
                    ['delimiters', 'string[]', "['Enter', ',']", 'Keyboard keys that commit the active typed string into a tag pill.'],
                    ['separator', 'string', "','", 'Character splitting multi-item clipboard paste & joining hidden form string.'],
                    ['maxItems', 'number', '—', 'Caps total number of chips allowed.'],
                    ['allowDuplicates', 'boolean', 'false', 'Allows identical strings to appear twice when true.'],
                    ['placeholder', 'string', "'Add tag...'", 'Input prompt rendered when no tags are entered yet.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Adjusts container styling and chip pill scale cleanly.'],
                    ['disabled / readOnly / error / label', 'boolean / string / ReactNode', '—', 'Native field validation, hints, and lock states.'],
                ],
            ],

            'input-file' => [
                'route' => 'docs.react.input.file',
                'groupKey' => 'forms',
                'badges' => ['default | dropzone | avatar | logo', 'multiple', 'maxFiles / maxSize', 'aspectRatio', 'existingUrl'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-file.sections.overview.title',
                        'descKey' => 'components.input-file.sections.overview.desc',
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
                    ['variant', "'default' | 'dropzone' | 'avatar' | 'logo'", "'default'", 'Switches visual presentation from native input to dropzone/circular avatar/brand box.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Scales padding, icon targets, and preview dimensions.'],
                    ['aspectRatio', "'auto' | 'horizontal' | 'square' | 'video'", "'auto'", 'Locks preview container proportions for logo/banner/avatar modes.'],
                    ['accept', 'string', '—', 'Standard MIME or file extension filter passed to native file input.'],
                    ['multiple', 'boolean', 'false', 'Allows selecting or dropping multiple files simultaneously.'],
                    ['maxFiles / maxSize', 'number', '— / —', 'Caps maximum file count and individual file size limit in MB.'],
                    ['preview', 'boolean', 'true', 'Generates safe object-URL image previews automatically and revokes on unmount.'],
                    ['browseText / dropText', 'string', 'defaults', 'Customizes localized dropzone and button prompts.'],
                    ['existingUrl', 'string', '—', 'Displays an already uploaded image URL cleanly on edit pages.'],
                    ['onFilesChange', '(files: File[]) => void', '—', 'Delivers selected File array ready for Inertia FormData upload.'],
                    ['disabled / readOnly / required / error', 'boolean / string / ReactNode', '—', 'Accessibility labels and validation states.'],
                ],
            ],

            'textarea' => [
                'route' => 'docs.react.textarea.index',
                'groupKey' => 'forms',
                'badges' => ['autoResize', 'showCount', 'maxLength', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.textarea.sections.overview.title',
                        'descKey' => 'components.textarea.sections.overview.desc',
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
      <Textarea variant="default" label="Default" placeholder="..." />
      <Textarea variant="primary" label="Primary" placeholder="..." />
      <Textarea variant="filled" label="Filled" placeholder="..." />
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
                    ['autoResize', 'boolean', 'false', 'Applies modern CSS field-sizing: content with height fallback so input expands vertically while typing.'],
                    ['showCount', 'boolean', 'false', 'Displays live typed character counter (plus maxLength quota when set).'],
                    ['maxLength', 'number', '—', 'Native HTML limit plus live denominator readout inside counter badge.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'Surface and focus style matching Input.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Text scale, padding, and corner radius.'],
                    ['label / description / info / error', 'ReactNode / string | boolean | null', '—', 'Accessible labeling, hints, and error ring feedback.'],
                    ['disabled / readOnly / required / rows', 'boolean / number', '—', 'All standard native <textarea> attributes inherited cleanly.'],
                    ['wrapperClassName / className', 'string', '—', 'Container and element Tailwind class overrides.'],
                ],
            ],

            'select' => [
                'route' => 'docs.react.select.index',
                'groupKey' => 'forms',
                'badges' => ['searchable', 'multiple', 'clearable', 'max', 'group / description', 'ARIA listbox'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.select.sections.overview.title',
                        'descKey' => 'components.select.sections.overview.desc',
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
                    ['options', 'VibeSelectOption[]', 'required', 'List of selectable items with optional description, group, and disabled keys.'],
                    ['value / defaultValue', 'string | string[]', '—', 'Controlled or initial selected value (array when multiple is enabled).'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'Emits updated string or tag array on option selection or clear.'],
                    ['multiple', 'boolean', 'false', 'Renders colored removable chips inside the trigger box.'],
                    ['searchable', 'boolean', 'false', 'Inserts live instant search filter bar inside the listbox menu.'],
                    ['clearable', 'boolean', 'false', 'Adds one-click reset button beside chevron icon when value exists.'],
                    ['max', 'number', '—', 'Caps total items when `multiple` is enabled.'],
                    ['placeholder / searchPlaceholder / emptyText', 'string', 'defaults', 'Localized strings for empty trigger, filter field, and empty search results.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Shares trigger heights seamlessly alongside Input fields.'],
                    ['disabled / required / error / label / description / info', 'boolean / string / ReactNode', '—', 'Standard ARIA field labeling and validation error styling.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'select-option-shape',
                        'titleKey' => 'components.select.propGroups.option.title',
                        'descKey' => 'components.select.propGroups.option.desc',
                        'headers' => ['Key', 'Type', 'Notes'],
                        'items' => [
                            ['value', 'string', 'Unique identifier returned in onValueChange and hidden form fields.'],
                            ['label', 'string', 'Primary display text matched automatically by searchable filter.'],
                            ['description', 'string?', 'Subtle secondary helper line rendered underneath the option title.'],
                            ['group', 'string?', 'Automatically groups items under categorized headers inside the menu.'],
                            ['disabled', 'boolean?', 'Prevents focus selection and dims option row cleanly.'],
                        ],
                    ],
                ],
            ],

            'checkbox' => [
                'route' => 'docs.react.checkbox.index',
                'groupKey' => 'forms',
                'badges' => ['indeterminate', 'card', 'hideIndicator', 'CheckboxGroup', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.checkbox.sections.overview.title',
                        'descKey' => 'components.checkbox.sections.overview.desc',
                        'demo' => 'checkbox-overview',
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CheckboxOverview() {
  const [items, setItems] = useState(['read', 'deploy']);
  return (
    <CheckboxGroup legend="Token Scopes">
      <Checkbox label="Select all" indeterminate={items.length === 1} checked={items.length === 2} onCheckedChange={(ok) => setItems(ok ? ['read', 'deploy'] : [])} />
      <Checkbox label="Read metrics" checked={items.includes('read')} onCheckedChange={() => {}} />
    </CheckboxGroup>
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
                    ['label / description / info', 'ReactNode', '—', 'Clickable label, secondary description copy, and inline info hint.'],
                    ['error', 'string | boolean | null', 'null', 'Destructive border styling and FieldMessage readout.'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'Semantic checked highlight palette.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Scales box geometry and label typography cleanly.'],
                    ['card', 'boolean', 'false', 'Wraps checkbox + label/description inside an interactive selectable card tile.'],
                    ['hideIndicator', 'boolean', 'false', 'Omits the checkmark glyph in card mode, highlighting purely via card ring.'],
                    ['indeterminate', 'boolean', 'false', 'Syncs native HTMLInputElement.indeterminate visual dash and ARIA state.'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'Clean boolean convenience callback alongside standard React onChange.'],
                    ['wrapperClassName', 'string', '—', 'Extra classes applied to the outer container element.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'checkbox-group',
                        'titleKey' => 'components.checkbox.propGroups.group.title',
                        'descKey' => 'components.checkbox.propGroups.group.desc',
                        'items' => [
                            ['legend', 'ReactNode', '—', 'Fieldset <legend> heading wrapping all grouped checkboxes.'],
                            ['orientation', "'vertical' | 'horizontal'", "'vertical'", 'Arranges items cleanly in column stacks or wrapping horizontal rows.'],
                            ['error', 'string | boolean | null', 'null', 'Displays shared group validation alert below the <fieldset>.'],
                        ],
                    ],
                ],
            ],

            'radio' => [
                'route' => 'docs.react.radio.index',
                'groupKey' => 'forms',
                'badges' => ['RadioGroup', 'card', 'hideIndicator', 'orientation', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.radio.sections.overview.title',
                        'descKey' => 'components.radio.sections.overview.desc',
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
                    ['label / description / info', 'ReactNode', '—', 'Descriptive text and label bound to the native radio input.'],
                    ['error', 'string | boolean | null', 'null', 'Destructive validation styling for standalone Radio buttons.'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'Active dot & border accent token.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Proportional outer circle and inner indicator dot sizes.'],
                    ['card', 'boolean', 'false', 'Transforms radio item into a bordered card tile.'],
                    ['hideIndicator', 'boolean', 'false', 'Hides radio dot cleanly when `card` is active.'],
                    ['wrapperClassName', 'string', '—', 'Extra classes merged onto the item container.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'radio-group',
                        'titleKey' => 'components.radio.propGroups.group.title',
                        'descKey' => 'components.radio.propGroups.group.desc',
                        'items' => [
                            ['name', 'string', 'auto-generated', 'Shared HTML name group coordinating mutually exclusive radios.'],
                            ['value / defaultValue', 'string', '—', 'Controlled or initial checked Radio value via React Context.'],
                            ['onValueChange', '(value: string) => void', '—', 'Invoked cleanly whenever any child Radio transitions to checked.'],
                            ['legend', 'ReactNode', '—', 'Accessible <fieldset> heading caption.'],
                            ['orientation', "'vertical' | 'horizontal'", "'vertical'", 'Layout direction for option items.'],
                            ['error / disabled', 'string / boolean', 'null / false', 'Shared validation feedback and cascading disabled state.'],
                        ],
                    ],
                ],
            ],

            'switch' => [
                'route' => 'docs.react.switch.index',
                'groupKey' => 'forms',
                'badges' => ['role="switch"', 'labelPlacement', 'thumbContent', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.switch.sections.overview.title',
                        'descKey' => 'components.switch.sections.overview.desc',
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
                    ['label / description / error', 'ReactNode / string | boolean | null', '—', 'Accessible text, helper description, and validation state.'],
                    ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'Positions track left, right, or edge-to-edge full-width justified.'],
                    ['thumbContent', 'ReactNode', '—', 'Compact icon or badge text rendered centered inside the sliding thumb.'],
                    ['variant', "'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info'", "'primary'", 'Active switch track fill token.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Track width/height and proportional thumb travel distance.'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'Clean boolean convenience callback alongside standard checked/onChange.'],
                    ['disabled / wrapperClassName', 'boolean / string', 'false', 'Natively disables interaction with dimmed visual styling.'],
                ],
            ],

            'range' => [
                'route' => 'docs.react.range.index',
                'groupKey' => 'forms',
                'badges' => ['single & dual-thumb', 'marks', 'strict', 'valuePrefix / valueSuffix', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.range.sections.overview.title',
                        'descKey' => 'components.range.sections.overview.desc',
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
      strict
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
                    ['min / max / step', 'number', '0 / 100 / 1', 'Numerical bounds and step resolution across thumb stops.'],
                    ['value / defaultValue', 'number | [number, number]', '50', 'Scalar triggers single thumb; 2-element tuple switches to dual-thumb range slider.'],
                    ['onValueChange', '(value: number | [number, number]) => void', '—', 'Live slider callback yielding updated number or [min, max] tuple.'],
                    ['showValue', 'boolean', 'true', 'Displays live formatted numeric readout next to field label.'],
                    ['valuePrefix / valueSuffix', 'string', '"" / ""', 'Units rendered cleanly around readout badge (e.g. $, %, km).'],
                    ['marks', 'boolean | string[]', 'false', 'Draws tick labels beneath track automatically or with custom mark captions.'],
                    ['strict', 'boolean', 'false', 'Locks sliding increments strictly onto discrete step positions.'],
                    ['variant / size', 'ControlVariant / ControlSize', "'primary' / 'md'", 'Active track hue and thumb dimensions.'],
                    ['disabled / error / label / description / info', 'boolean / string / ReactNode', '—', 'Standard accessibility and error messaging.'],
                ],
            ],

            'date-time' => [
                'route' => 'docs.react.date-time.index',
                'groupKey' => 'forms',
                'badges' => ['single | datetime | range | multiple | time | month', 'presets', 'inline', 'clearable', 'minDate / maxDate'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.date-time.sections.overview.title',
                        'descKey' => 'components.date-time.sections.overview.desc',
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
                    ['type', "'single' | 'datetime' | 'range' | 'multiple' | 'time' | 'month'", "'single'", 'Picker interaction mode returning ISO strings or arrays.'],
                    ['value / defaultValue', 'string | string[]', '—', 'Single ISO string or array for range/multiple selection.'],
                    ['onValueChange', '(value: string | string[]) => void', '—', 'Fires whenever selection completes or clears.'],
                    ['minDate / maxDate', 'string', '—', 'ISO date strings locking navigation outside permitted bounds.'],
                    ['clearable', 'boolean', 'false', 'Adds one-click clear button inside trigger box.'],
                    ['presets', 'boolean', 'false', 'Shows quick Today/Tomorrow/This Week shortcut buttons.'],
                    ['inline', 'boolean', 'false', 'Renders calendar panel statically inline rather than in a popover.'],
                    ['time24', 'boolean', 'true', 'Uses 24-hour clock format for datetime & time modes.'],
                    ['variant / size / error / label / disabled / readOnly', 'InputVariant / InputSize / ReactNode', '—', 'Inherits shared Vibe input field tokens cleanly.'],
                ],
            ],

            'editable' => [
                'route' => 'docs.react.editable.index',
                'groupKey' => 'forms',
                'badges' => ['click | dblclick | button', 'select / textarea / text', 'onSave', 'actions', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.editable.sections.overview.title',
                        'descKey' => 'components.editable.sections.overview.desc',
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
                    ['type', "'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'textarea' | 'select'", "'text'", 'Active inline editor input element when unlocked.'],
                    ['options', 'EditableOption[]', '—', 'Option list ({ value, label }) required when type="select".'],
                    ['variant', "'ghost' | 'outline' | 'underline' | 'flush'", "'ghost'", 'Rest-state border styling indicating click-to-edit affordance.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height and text proportions seamlessly matching headings or forms.'],
                    ['trigger', "'click' | 'dblclick' | 'button'", "'click'", 'User interaction required to switch from display text into edit input.'],
                    ['actions', 'boolean', 'false', 'Renders explicit Save (Check) and Cancel (X) buttons beside the input.'],
                    ['saveOnBlur / submitOnEnter', 'boolean', 'true / true', 'Commits edits automatically on blur or Enter (Shift+Enter inserts newline in textarea).'],
                    ['onValueChange / onSave', '(value: string) => void / Promise<void>', '—', 'Sync or async save hooks displaying saving spinner automatically.'],
                    ['emptyText / placeholder', 'string', 'defaults', 'Fallback display caption shown when value is empty.'],
                    ['disabled / readOnly / error / label / description', 'boolean / string / ReactNode', '—', 'Full FieldMessage validation and non-editable states.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'editable-option',
                        'titleKey' => 'components.editable.propGroups.option.title',
                        'descKey' => 'components.editable.propGroups.option.desc',
                        'headers' => ['Property', 'Type', 'Notes'],
                        'items' => [
                            ['value', 'string', 'Stored value committed via onValueChange / onSave.'],
                            ['label', 'string', 'Human-readable string displayed in rest mode.'],
                        ],
                    ],
                ],
            ],

            'dynamic-form' => [
                'route' => 'docs.react.dynamic-form.index',
                'groupKey' => 'forms',
                'badges' => ['fields schema', 'renderItem', 'allowReorder', 'allowDuplicate', 'variant', 'min / max'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.dynamic-form.sections.overview.title',
                        'descKey' => 'components.dynamic-form.sections.overview.desc',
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
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.dynamic-form.sections.variants.title',
                        'descKey' => 'components.dynamic-form.sections.variants.desc',
                        'previews' => [
                            ['title' => 'variant="card"', 'demo' => 'dynamic-form-variant-card', 'code' => '<DynamicForm variant="card" fields={[...]} defaultItems={[...]} />'],
                            ['title' => 'variant="bordered"', 'demo' => 'dynamic-form-variant-bordered', 'code' => '<DynamicForm variant="bordered" fields={[...]} defaultItems={[...]} />'],
                            ['title' => 'variant="table"', 'demo' => 'dynamic-form-variant-table', 'code' => '<DynamicForm variant="table" fields={[...]} defaultItems={[...]} />'],
                            ['title' => 'variant="ghost"', 'demo' => 'dynamic-form-variant-ghost', 'code' => '<DynamicForm variant="ghost" fields={[...]} defaultItems={[...]} />'],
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
  const [items, setItems] = useState<DynamicFormItem[]>([{ id: '1', header: 'Authorization', value: 'Bearer ...' }]);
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
                    ['items / defaultItems', 'DynamicFormItem[]', '—', 'Controlled or initial list of repeater rows keyed cleanly by unique `id`.'],
                    ['onItemsChange', '(items: DynamicFormItem[]) => void', '—', 'Emits updated row array whenever items change, reorder, duplicate, or delete.'],
                    ['fields', 'DynamicFormFieldSchema[]', 'Key/Value schema', 'Declarative field blueprint rendering Vibe Input rows automatically.'],
                    ['renderItem', '(item, index, updateItem) => ReactNode', '—', 'Full custom JSX render prop supporting Select, DateTime, Switch, or nested grids.'],
                    ['createItem', '() => DynamicFormItem', 'uuid factory', 'Custom factory executed when pressing the Add Row CTA button.'],
                    ['min / max', 'number', '0 / undefined', 'Disables delete below min or add/duplicate above max.'],
                    ['allowReorder / allowDuplicate', 'boolean', 'true / false', 'Shows up/down reorder chevrons or duplicate-row action button.'],
                    ['collapsible', 'boolean', 'false', 'Permits collapsing/expanding individual repeater cards cleanly.'],
                    ['variant', "'card' | 'bordered' | 'table' | 'ghost'", "'card'", 'Row frame styling for cards vs compact table lines.'],
                    ['addText / emptyTitle / emptyDescription', 'string', 'defaults', 'Customized CTA caption and empty-list messaging when count === 0.'],
                    ['label / description / error', 'ReactNode / string | boolean | null', '—', 'Fieldset heading and repeatable group validation alert.'],
                ],
                'propGroups' => [
                    [
                        'id' => 'dynamic-schema',
                        'titleKey' => 'components.dynamic-form.propGroups.schema.title',
                        'descKey' => 'components.dynamic-form.propGroups.schema.desc',
                        'headers' => ['Interface / Key', 'Type', 'Notes'],
                        'items' => [
                            ['DynamicFormFieldSchema.name', 'string', 'Property key written into each DynamicFormItem row object.'],
                            ['DynamicFormFieldSchema.label', 'string', 'Visible label displayed above the generated Input.'],
                            ['DynamicFormFieldSchema.type', "'text' | 'email' | 'number' | 'url'", "'text'", 'HTML input type applied to auto-generated field.'],
                            ['DynamicFormItem.id', 'string', 'Required stable React key preserved across reorders and removals.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
