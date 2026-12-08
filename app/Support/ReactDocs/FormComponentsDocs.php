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
                        'center' => false,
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
                        'center' => false,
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
                        'center' => false,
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
                ],
                'props' => [
                    ['label', 'ReactNode', '—', 'Accessible <label> linked to the input via unique ID.'],
                    ['description', 'ReactNode', '—', 'Helper text below the input bound via aria-describedby.'],
                    ['info', 'ReactNode', '—', 'Secondary inline hint next to the field label.'],
                    ['error', 'string | boolean | null', 'null', 'Applies destructive borders, aria-invalid="true", and validation message.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'default'", 'Surface and focus style matching Vibe tokens.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height, padding, border radius, and font scale.'],
                    ['prefix / suffix', 'ReactNode', '—', 'Joined inline affixes before or after the control.'],
                    ['leadingIcon / trailingIcon', 'ReactNode', '—', 'Icon slots inside the control boundaries.'],
                    ['viewable', 'boolean', 'false', 'Adds an accessible show/hide password toggle button.'],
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
                        'center' => false,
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpVariants() {
  return (
    <div className="space-y-4">
      <InputOtp variant="default" length={4} label="Default" defaultValue="12" />
      <InputOtp variant="primary" length={4} label="Primary" defaultValue="12" />
      <InputOtp variant="outline" length={4} label="Outline" defaultValue="12" />
      <InputOtp variant="filled" length={4} label="Filled" defaultValue="12" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputOtp } from 'vibeui';

export function OtpSizes() {
  return (
    <div className="space-y-4">
      <InputOtp size="xs" length={4} label="xs" />
      <InputOtp size="sm" length={4} label="sm" />
      <InputOtp size="md" length={4} label="md" />
      <InputOtp size="lg" length={4} label="lg" />
      <InputOtp size="xl" length={4} label="xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['length', 'number', '6', 'Total number of OTP character slots.'],
                    ['value / defaultValue', 'string', "''", 'Controlled or initial OTP string synced to hidden input[name].'],
                    ['onValueChange', '(value: string) => void', '—', 'Fired whenever slots change via typing or paste.'],
                    ['onComplete', '(value: string) => void', '—', 'Fired automatically once all slots are populated.'],
                    ['mask', 'boolean', 'false', 'Renders password dots instead of plain digits.'],
                    ['alphanumeric', 'boolean', 'false', 'Allows letters alongside numbers.'],
                    ['separator / separatorAt', 'ReactNode / number', 'undefined / 3', 'Visual divider rendered after the target slot index.'],
                    ['useWebOtp', 'boolean', 'true', 'Sets one-time-code autocomplete hints & WebOTP abort lifecycle.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled'", "'default'", 'Visual style of OTP slot boxes.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Slot dimensions and typography scale.'],
                ],
            ],

            'input-currency' => [
                'route' => 'docs.react.input.currency',
                'groupKey' => 'forms',
                'badges' => ['prefix', 'thousandSeparator', 'decimalSeparator', 'precision', 'allowNegative'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-currency.sections.overview.title',
                        'descKey' => 'components.input-currency.sections.overview.desc',
                        'demo' => 'input-currency-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputCurrency } from 'vibeui';

export function CurrencyOverview() {
  const [numeric, setNumeric] = useState<number | null>(1250000);

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputCurrency
        name="budget"
        label="Rupiah Budget"
        prefix="Rp"
        defaultValue={1250000}
        onValueChange={(_, val) => setNumeric(val)}
        description={`Numeric: ${numeric ?? 0}`}
      />
      <InputCurrency
        label="USD Decimal Amount"
        prefix="$"
        thousandSeparator=","
        decimalSeparator="."
        precision={2}
        allowNegative
        defaultValue="1499.50"
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-currency.sections.variants.title',
                        'descKey' => 'components.input-currency.sections.variants.desc',
                        'demo' => 'input-currency-variants',
                        'center' => false,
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputCurrency } from 'vibeui';

export function CurrencySizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputCurrency size="xs" label="xs" defaultValue={100000} />
      <InputCurrency size="sm" label="sm" defaultValue={100000} />
      <InputCurrency size="md" label="md" defaultValue={100000} />
      <InputCurrency size="lg" label="lg" defaultValue={100000} />
      <InputCurrency size="xl" label="xl" defaultValue={100000} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['prefix', 'ReactNode', "'Rp'", 'Currency symbol rendered inside the leading addon.'],
                    ['thousandSeparator', 'string', "'.'", 'Grouping separator shown in the formatted display value.'],
                    ['decimalSeparator', 'string', "','", 'Decimal separator character.'],
                    ['precision', 'number', '0', 'Maximum decimal places allowed.'],
                    ['allowNegative', 'boolean', 'false', 'Permits negative monetary entries.'],
                    ['onValueChange', '(raw: string, numeric: number | null) => void', '—', 'Returns normalized dot-decimal raw string and parsed float.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Inherits full Input surface and size presets.'],
                ],
            ],

            'input-number' => [
                'route' => 'docs.react.input.number',
                'groupKey' => 'forms',
                'badges' => ['min / max / step', 'clamp', 'stepper', 'keyboard', 'precision'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-number.sections.overview.title',
                        'descKey' => 'components.input-number.sections.overview.desc',
                        'demo' => 'input-number-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputNumber } from 'vibeui';

export function NumberOverview() {
  const [workers, setWorkers] = useState<number | null>(8);

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputNumber
        label="Tokio Worker Threads"
        min={1}
        max={64}
        step={2}
        clamp
        stepper
        value={workers}
        onValueChange={setWorkers}
      />
      <InputNumber
        label="Tax Rate (%)"
        suffix="%"
        precision={2}
        thousandSeparator=","
        decimalSeparator="."
        defaultValue={11.5}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-number.sections.variants.title',
                        'descKey' => 'components.input-number.sections.variants.desc',
                        'demo' => 'input-number-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function NumberVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputNumber variant="default" stepper label="Default" defaultValue={42} />
      <InputNumber variant="primary" stepper label="Primary" defaultValue={42} />
      <InputNumber variant="outline" stepper label="Outline" defaultValue={42} />
      <InputNumber variant="filled" stepper label="Filled" defaultValue={42} />
      <InputNumber variant="flush" stepper label="Flush" defaultValue={42} />
      <InputNumber variant="ghost" stepper label="Ghost" defaultValue={42} />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputNumber } from 'vibeui';

export function NumberSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputNumber size="xs" stepper label="xs" defaultValue={16} />
      <InputNumber size="sm" stepper label="sm" defaultValue={16} />
      <InputNumber size="md" stepper label="md" defaultValue={16} />
      <InputNumber size="lg" stepper label="lg" defaultValue={16} />
      <InputNumber size="xl" stepper label="xl" defaultValue={16} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['min / max / step', 'number', '— / — / 1', 'Numeric bounds and increment delta for steppers & keyboard arrows.'],
                    ['clamp', 'boolean', 'false', 'Automatically clamps out-of-range numbers on blur.'],
                    ['stepper', 'boolean', 'false', 'Renders inline decrement (-) and increment (+) triggers.'],
                    ['keyboard', 'boolean', 'true', 'Enables ArrowUp / ArrowDown increments.'],
                    ['precision', 'number', '0', 'Decimal precision for formatting and rounding.'],
                    ['onValueChange', '(value: number | null) => void', '—', 'Receives clean JavaScript number or null when cleared.'],
                ],
            ],

            'input-phone' => [
                'route' => 'docs.react.input.phone',
                'groupKey' => 'forms',
                'badges' => ['country', 'onCountryChange', 'clean', 'prefix +62/+1/+65'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-phone.sections.overview.title',
                        'descKey' => 'components.input-phone.sections.overview.desc',
                        'demo' => 'input-phone-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputPhone } from 'vibeui';

export function PhoneOverview() {
  const [country, setCountry] = useState('ID');
  const [phone, setPhone] = useState('+62 812-3456-7890');

  return (
    <InputPhone
      label="WhatsApp / Contact Number"
      country={country}
      onCountryChange={setCountry}
      value={phone}
      onValueChange={(formatted) => setPhone(formatted)}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-phone.sections.variants.title',
                        'descKey' => 'components.input-phone.sections.variants.desc',
                        'demo' => 'input-phone-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function PhoneVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputPhone variant="default" label="Default" defaultValue="8123456789" />
      <InputPhone variant="primary" label="Primary" defaultValue="8123456789" />
      <InputPhone variant="outline" label="Outline" defaultValue="8123456789" />
      <InputPhone variant="filled" label="Filled" defaultValue="8123456789" />
      <InputPhone variant="flush" label="Flush" defaultValue="8123456789" />
      <InputPhone variant="ghost" label="Ghost" defaultValue="8123456789" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputPhone } from 'vibeui';

export function PhoneSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputPhone size="xs" label="xs" />
      <InputPhone size="sm" label="sm" />
      <InputPhone size="md" label="md" />
      <InputPhone size="lg" label="lg" />
      <InputPhone size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['country', 'string', "'ID'", 'Active ISO country dial-code preset (ID, US, SG, MY, GB, AU, JP).'],
                    ['onCountryChange', '(iso: string) => void', '—', 'Fired when the user switches country code.'],
                    ['clean', 'boolean', 'false', 'Submits raw unformatted E.164 digits to the hidden form field.'],
                    ['onValueChange', '(formatted: string, rawDigits: string) => void', '—', 'Returns formatted phone string and clean digits.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Supports all standard Input variants and sizes.'],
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
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputQuantity } from 'vibeui';

export function QuantityOverview() {
  const [qty, setQty] = useState(3);

  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <InputQuantity label="Split" layout="split" unit="seats" min={1} max={20} value={qty} onValueChange={setQty} />
      <InputQuantity label="Grouped" layout="grouped" allowZero defaultValue={2} />
      <InputQuantity label="Stacked" layout="stacked" defaultValue={5} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-quantity.sections.variants.title',
                        'descKey' => 'components.input-quantity.sections.variants.desc',
                        'demo' => 'input-quantity-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function QuantityVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputQuantity variant="default" label="Default" defaultValue={2} />
      <InputQuantity variant="primary" label="Primary" defaultValue={2} />
      <InputQuantity variant="outline" label="Outline" defaultValue={2} />
      <InputQuantity variant="filled" label="Filled" defaultValue={2} />
      <InputQuantity variant="ghost" label="Ghost" defaultValue={2} />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputQuantity } from 'vibeui';

export function QuantitySizes() {
  return (
    <div className="space-y-3 max-w-sm">
      <InputQuantity size="xs" label="xs" defaultValue={4} />
      <InputQuantity size="sm" label="sm" defaultValue={4} />
      <InputQuantity size="md" label="md" defaultValue={4} />
      <InputQuantity size="lg" label="lg" defaultValue={4} />
      <InputQuantity size="xl" label="xl" defaultValue={4} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['layout', "'split' | 'grouped' | 'stacked'", "'split'", 'Controls button placement around the numeric value.'],
                    ['unit', 'string', '—', 'Optional unit badge appended beside the quantity readout.'],
                    ['min / max / step', 'number', '1 / undefined / 1', 'Enforces minimum, maximum, and step bounds.'],
                    ['allowZero', 'boolean', 'false', 'Allows decrementing down to 0 when min defaults to 1.'],
                    ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'ghost'", "'default'", 'Surface styling of control container.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Height and button dimensions.'],
                ],
            ],

            'input-generate' => [
                'route' => 'docs.react.input.generate',
                'groupKey' => 'forms',
                'badges' => ['random', 'uuid', 'pattern', 'slug', 'copyable'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-generate.sections.overview.title',
                        'descKey' => 'components.input-generate.sections.overview.desc',
                        'demo' => 'input-generate-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateOverview() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <InputGenerate label="API Client Secret" generator="random" prefix="sk_vibe_" length={16} copyable />
      <InputGenerate label="UUID v4 Resource Key" generator="uuid" uppercase={false} copyable />
      <InputGenerate label="Coupon Pattern" generator="pattern" pattern="VIBE-XXXX-9999" />
      <InputGenerate label="Workspace Slug" generator="slug" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputGenerate variant="default" label="Default" defaultValue="vibe-key-2026" />
      <InputGenerate variant="primary" label="Primary" defaultValue="vibe-key-2026" />
      <InputGenerate variant="outline" label="Outline" defaultValue="vibe-key-2026" />
      <InputGenerate variant="filled" label="Filled" defaultValue="vibe-key-2026" />
      <InputGenerate variant="flush" label="Flush" defaultValue="vibe-key-2026" />
      <InputGenerate variant="ghost" label="Ghost" defaultValue="vibe-key-2026" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputGenerate } from 'vibeui';

export function GenerateSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputGenerate size="xs" label="xs" />
      <InputGenerate size="sm" label="sm" />
      <InputGenerate size="md" label="md" />
      <InputGenerate size="lg" label="lg" />
      <InputGenerate size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['generator', "'random' | 'uuid' | 'pattern' | 'slug' | 'none'", "'random'", 'Generation algorithm used when regenerate button is clicked.'],
                    ['length / charset', 'number / InputGenerateCharset', "16 / 'alphanumeric'", 'Length and character pool for random tokens.'],
                    ['pattern', 'string', '—', 'Mask template for pattern mode (X alpha, 9 digit, * any).'],
                    ['prefix / suffix', 'string', '—', 'Prepend/append static tokens onto generated values.'],
                    ['copyable', 'boolean', 'false', 'Includes a quick-copy button beside regenerate.'],
                    ['onGenerate', '(value: string) => void', '—', 'Callback triggered immediately after generating a fresh token.'],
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
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { InputMultiple } from 'vibeui';

export function MultipleOverview() {
  const [tags, setTags] = useState(['axum', 'inertia-v3', 'react-19']);

  return (
    <InputMultiple
      label="Allowed CORS Origins / Tags"
      value={tags}
      onValueChange={setTags}
      maxItems={6}
      placeholder="Type & press Enter or comma..."
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.input-multiple.sections.variants.title',
                        'descKey' => 'components.input-multiple.sections.variants.desc',
                        'demo' => 'input-multiple-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <InputMultiple variant="default" label="Default" defaultValue={['rust', 'tsx']} />
      <InputMultiple variant="primary" label="Primary" defaultValue={['rust', 'tsx']} />
      <InputMultiple variant="outline" label="Outline" defaultValue={['rust', 'tsx']} />
      <InputMultiple variant="filled" label="Filled" defaultValue={['rust', 'tsx']} />
      <InputMultiple variant="flush" label="Flush" defaultValue={['rust', 'tsx']} />
      <InputMultiple variant="ghost" label="Ghost" defaultValue={['rust', 'tsx']} />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { InputMultiple } from 'vibeui';

export function MultipleSizes() {
  return (
    <div className="space-y-3 max-w-lg">
      <InputMultiple size="xs" label="xs" defaultValue={['xs']} />
      <InputMultiple size="sm" label="sm" defaultValue={['sm']} />
      <InputMultiple size="md" label="md" defaultValue={['md']} />
      <InputMultiple size="lg" label="lg" defaultValue={['lg']} />
      <InputMultiple size="xl" label="xl" defaultValue={['xl']} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value / defaultValue', 'string[]', '[]', 'Controlled or uncontrolled array of tag strings.'],
                    ['onValueChange', '(items: string[]) => void', '—', 'Fired whenever items are added or dismissed.'],
                    ['delimiters', 'string[]', "['Enter', ',', ';']", 'Keys that commit the draft buffer as a chip.'],
                    ['maxItems', 'number', '—', 'Optional cap on total chips accepted.'],
                    ['allowDuplicates', 'boolean', 'false', 'Prevents duplicate tag entries by default.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Matches standard Input height and surface variants.'],
                ],
            ],

            'input-file' => [
                'route' => 'docs.react.input.file',
                'groupKey' => 'forms',
                'badges' => ['default | dropzone | avatar | logo', 'multiple', 'maxFiles / maxSize', 'preview'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.input-file.sections.overview.title',
                        'descKey' => 'components.input-file.sections.overview.desc',
                        'demo' => 'input-file-overview',
                        'center' => false,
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
                        'demo' => 'input-file-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function FileVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <InputFile variant="default" label="Default Input" />
      <InputFile variant="dropzone" label="Dropzone Card" />
      <InputFile variant="avatar" label="Avatar Upload" />
      <InputFile variant="logo" label="Brand Logo" aspectRatio="horizontal" />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.input-file.sections.sizes.title',
                        'descKey' => 'components.input-file.sections.sizes.desc',
                        'demo' => 'input-file-sizes',
                        'center' => false,
                        'code' => <<<'TSX'
import { InputFile } from 'vibeui';

export function FileSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <InputFile size="xs" label="xs" />
      <InputFile size="sm" label="sm" />
      <InputFile size="md" label="md" />
      <InputFile size="lg" label="lg" />
      <InputFile size="xl" label="xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['variant', "'default' | 'dropzone' | 'avatar' | 'logo'", "'default'", 'Switches between inline input bar, drag dropzone, circle avatar, and logo frame.'],
                    ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'Scales inline control or avatar preview diameter.'],
                    ['aspectRatio', "'auto' | 'horizontal' | 'square' | 'video'", "'auto'", 'Constrains crop geometry on logo variant.'],
                    ['multiple / maxFiles / maxSize', 'boolean / number / number', 'false / — / —', 'Multi-file queue and byte limit validation.'],
                    ['preview', 'boolean', 'true', 'Generates local object-URL thumbnails for image uploads.'],
                    ['onFilesChange', '(files: File[]) => void', '—', 'Receives validated native File[] objects for Inertia useForm.'],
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
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Textarea } from 'vibeui';

export function TextareaOverview() {
  const [notes, setNotes] = useState('Building reactive Inertia v3 UI...');

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Textarea
        label="Release Notes"
        autoResize
        showCount
        maxLength={180}
        value={notes}
        onChange={(e) => setNotes(e.currentTarget.value)}
      />
      <Textarea
        label="Error Feedback"
        rows={3}
        defaultValue="Too short"
        error="Summary must contain at least 20 characters."
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.textarea.sections.variants.title',
                        'descKey' => 'components.textarea.sections.variants.desc',
                        'demo' => 'textarea-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function TextareaVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Textarea variant="default" label="Default" />
      <Textarea variant="primary" label="Primary" />
      <Textarea variant="outline" label="Outline" />
      <Textarea variant="filled" label="Filled" />
      <Textarea variant="flush" label="Flush" />
      <Textarea variant="ghost" label="Ghost" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Textarea } from 'vibeui';

export function TextareaSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Textarea size="xs" label="xs" rows={2} />
      <Textarea size="sm" label="sm" rows={2} />
      <Textarea size="md" label="md" rows={2} />
      <Textarea size="lg" label="lg" rows={2} />
      <Textarea size="xl" label="xl" rows={2} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['autoResize', 'boolean', 'false', 'Enables field-sizing: content auto-growth as text increases.'],
                    ['showCount / maxLength', 'boolean / number', 'false / —', 'Displays live character meter beside label.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Visual surface and padding/typography presets.'],
                    ['error', 'string | boolean | null', 'null', 'Binds validation border & message.'],
                ],
            ],

            'select' => [
                'route' => 'docs.react.select.index',
                'groupKey' => 'forms',
                'badges' => ['searchable', 'multiple', 'clearable', 'ARIA listbox'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.select.sections.overview.title',
                        'descKey' => 'components.select.sections.overview.desc',
                        'demo' => 'select-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Select } from 'vibeui';

const options = [
  { value: 'rust-axum', label: 'Laravel Rust + Axum', description: 'Zero-GC backend' },
  { value: 'inertia-v3', label: 'Inertia v3 Protocol', description: 'Shared React props' },
];

export function SelectOverview() {
  const [single, setSingle] = useState('rust-axum');
  const [multi, setMulti] = useState(['rust-axum', 'inertia-v3']);

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Select label="Single" searchable clearable options={options} value={single} onValueChange={(v) => setSingle(String(v))} />
      <Select label="Multiple" searchable multiple clearable options={options} value={multi} onValueChange={(v) => setMulti(Array.isArray(v) ? v : [])} />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.select.sections.variants.title',
                        'descKey' => 'components.select.sections.variants.desc',
                        'demo' => 'select-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

export function SelectVariants({ options }) {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <Select variant="default" label="Default" options={options} defaultValue="rust-axum" />
      <Select variant="primary" label="Primary" options={options} defaultValue="rust-axum" />
      <Select variant="outline" label="Outline" options={options} defaultValue="rust-axum" />
      <Select variant="filled" label="Filled" options={options} defaultValue="rust-axum" />
      <Select variant="flush" label="Flush" options={options} defaultValue="rust-axum" />
      <Select variant="ghost" label="Ghost" options={options} defaultValue="rust-axum" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Select } from 'vibeui';

export function SelectSizes({ options }) {
  return (
    <div className="space-y-3 max-w-md">
      <Select size="xs" label="xs" options={options} />
      <Select size="sm" label="sm" options={options} />
      <Select size="md" label="md" options={options} />
      <Select size="lg" label="lg" options={options} />
      <Select size="xl" label="xl" options={options} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['options', 'VibeSelectOption[]', '—', 'Array of { value, label, description?, disabled? }.'],
                    ['searchable', 'boolean', 'false', 'Renders inline option filter inside dropdown panel.'],
                    ['multiple', 'boolean', 'false', 'Enables multi-selection with removable pill badges.'],
                    ['clearable', 'boolean', 'false', 'Adds one-click reset action to trigger.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Consistent trigger styling across forms.'],
                ],
            ],

            'checkbox' => [
                'route' => 'docs.react.checkbox.index',
                'groupKey' => 'forms',
                'badges' => ['indeterminate', 'card', 'CheckboxGroup', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.checkbox.sections.overview.title',
                        'descKey' => 'components.checkbox.sections.overview.desc',
                        'demo' => 'checkbox-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Checkbox, CheckboxGroup } from 'vibeui';

export function CheckboxOverview() {
  const [items, setItems] = useState({ api: true, ssr: false });
  const indeterminate = items.api !== items.ssr;

  return (
    <CheckboxGroup legend="Capabilities">
      <Checkbox
        label="Select all modules"
        checked={items.api && items.ssr}
        indeterminate={indeterminate}
        onCheckedChange={(checked) => setItems({ api: checked, ssr: checked })}
      />
      <Checkbox card label="Audit Logs" description="Retain immutable 90-day event history." defaultChecked />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Checkbox } from 'vibeui';

export function CheckboxVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      <Checkbox variant="primary" label="Primary" defaultChecked />
      <Checkbox variant="secondary" label="Secondary" defaultChecked />
      <Checkbox variant="success" label="Success" defaultChecked />
      <Checkbox variant="warning" label="Warning" defaultChecked />
      <Checkbox variant="danger" label="Danger" defaultChecked />
      <Checkbox variant="info" label="Info" defaultChecked />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Checkbox } from 'vibeui';

export function CheckboxSizes() {
  return (
    <div className="flex flex-wrap gap-5">
      <Checkbox size="xs" label="xs" defaultChecked />
      <Checkbox size="sm" label="sm" defaultChecked />
      <Checkbox size="md" label="md" defaultChecked />
      <Checkbox size="lg" label="lg" defaultChecked />
      <Checkbox size="xl" label="xl" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['indeterminate', 'boolean', 'false', 'Syncs el.indeterminate DOM state automatically.'],
                    ['card', 'boolean', 'false', 'Wraps control inside an interactive bordered card.'],
                    ['variant / size', 'ControlVariant / ControlSize', "'primary' / 'md'", 'Semantic check fill accent & box dimensions (xs–xl).'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'Boolean change convenience handler.'],
                ],
            ],

            'radio' => [
                'route' => 'docs.react.radio.index',
                'groupKey' => 'forms',
                'badges' => ['RadioGroup', 'card', 'orientation', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.radio.sections.overview.title',
                        'descKey' => 'components.radio.sections.overview.desc',
                        'demo' => 'radio-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Radio, RadioGroup } from 'vibeui';

export function RadioOverview() {
  const [plan, setPlan] = useState('pro');

  return (
    <RadioGroup legend="Deployment Tier" value={plan} onValueChange={setPlan}>
      <Radio card value="starter" label="Starter Node" description="1 vCPU · Free preview" />
      <Radio card value="pro" label="Production Cluster" description="8 vCPU · HA failover" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Radio } from 'vibeui';

export function RadioVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      <Radio variant="primary" name="rv" value="primary" label="Primary" defaultChecked />
      <Radio variant="success" name="rs" value="success" label="Success" defaultChecked />
      <Radio variant="warning" name="rw" value="warning" label="Warning" defaultChecked />
      <Radio variant="danger" name="rd" value="danger" label="Danger" defaultChecked />
      <Radio variant="info" name="ri" value="info" label="Info" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.radio.sections.sizes.title',
                        'descKey' => 'components.radio.sections.sizes.desc',
                        'demo' => 'radio-sizes',
                        'center' => false,
                        'code' => <<<'TSX'
import { Radio } from 'vibeui';

export function RadioSizes() {
  return (
    <div className="flex flex-wrap gap-5">
      <Radio size="xs" name="r1" value="xs" label="xs" defaultChecked />
      <Radio size="sm" name="r2" value="sm" label="sm" defaultChecked />
      <Radio size="md" name="r3" value="md" label="md" defaultChecked />
      <Radio size="lg" name="r4" value="lg" label="lg" defaultChecked />
      <Radio size="xl" name="r5" value="xl" label="xl" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value / defaultValue', 'string', '—', 'Controlled or default selected option inside <RadioGroup>.'],
                    ['onValueChange', '(value: string) => void', '—', 'Context callback invoked when any child <Radio> selects.'],
                    ['orientation', "'vertical' | 'horizontal'", "'vertical'", 'Layout direction for options inside <RadioGroup>.'],
                    ['card', 'boolean', 'false', 'Selectable bordered card treatment for pricing or plan pickers.'],
                    ['variant / size', 'ControlVariant / ControlSize', "'primary' / 'md'", 'Semantic indicator accent and radio circle dimensions.'],
                ],
            ],

            'switch' => [
                'route' => 'docs.react.switch.index',
                'groupKey' => 'forms',
                'badges' => ['role="switch"', 'labelPlacement', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.switch.sections.overview.title',
                        'descKey' => 'components.switch.sections.overview.desc',
                        'demo' => 'switch-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Switch } from 'vibeui';

export function SwitchOverview() {
  const [maintenance, setMaintenance] = useState(false);

  return (
    <div className="space-y-4">
      <Switch
        label="Zero-Downtime Maintenance Mode"
        description="Serves cached Edge HTML while migrations run."
        checked={maintenance}
        onCheckedChange={setMaintenance}
      />
      <Switch label="Left Label Placement" labelPlacement="left" defaultChecked />
      <Switch label="Justified Full Row" labelPlacement="justify" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.switch.sections.variants.title',
                        'descKey' => 'components.switch.sections.variants.desc',
                        'demo' => 'switch-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchVariants() {
  return (
    <div className="flex flex-wrap gap-4">
      <Switch variant="primary" label="Primary" defaultChecked />
      <Switch variant="success" label="Success" defaultChecked />
      <Switch variant="warning" label="Warning" defaultChecked />
      <Switch variant="danger" label="Danger" defaultChecked />
      <Switch variant="info" label="Info" defaultChecked />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Switch } from 'vibeui';

export function SwitchSizes() {
  return (
    <div className="flex flex-wrap gap-5">
      <Switch size="xs" label="xs" defaultChecked />
      <Switch size="sm" label="sm" defaultChecked />
      <Switch size="md" label="md" defaultChecked />
      <Switch size="lg" label="lg" defaultChecked />
      <Switch size="xl" label="xl" defaultChecked />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['labelPlacement', "'right' | 'left' | 'justify'", "'right'", 'Positions label before/after track or stretches full-width.'],
                    ['thumbContent', 'ReactNode', '—', 'Optional icon/text rendered inside the moving toggle thumb.'],
                    ['onCheckedChange', '(checked: boolean) => void', '—', 'Boolean toggle state handler.'],
                    ['variant / size', 'ControlVariant / ControlSize', "'primary' / 'md'", 'Active track accent and dimensions (xs–xl).'],
                ],
            ],

            'range' => [
                'route' => 'docs.react.range.index',
                'groupKey' => 'forms',
                'badges' => ['single & dual-thumb', 'marks', 'valuePrefix / valueSuffix', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.range.sections.overview.title',
                        'descKey' => 'components.range.sections.overview.desc',
                        'demo' => 'range-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Range } from 'vibeui';

export function RangeOverview() {
  const [cpu, setCpu] = useState<number | [number, number]>(65);
  const [price, setPrice] = useState<number | [number, number]>([25, 80]);

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
      <Range
        label="Target CPU Utilization"
        min={0}
        max={100}
        step={5}
        value={cpu}
        onValueChange={setCpu}
        showValue
        valueSuffix="%"
        marks={['0%', '25%', '50%', '75%', '100%']}
      />
      <Range label="Dual-Thumb Budget" min={10} max={200} value={price} onValueChange={setPrice} showValue valuePrefix="$" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <Range variant="primary" label="Primary" defaultValue={60} showValue valueSuffix="%" />
      <Range variant="success" label="Success" defaultValue={60} showValue valueSuffix="%" />
      <Range variant="warning" label="Warning" defaultValue={60} showValue valueSuffix="%" />
      <Range variant="danger" label="Danger" defaultValue={60} showValue valueSuffix="%" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Range } from 'vibeui';

export function RangeSizes() {
  return (
    <div className="space-y-4 max-w-md">
      <Range size="xs" label="xs" defaultValue={50} />
      <Range size="sm" label="sm" defaultValue={50} />
      <Range size="md" label="md" defaultValue={50} />
      <Range size="lg" label="lg" defaultValue={50} />
      <Range size="xl" label="xl" defaultValue={50} />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['value / defaultValue', 'number | [number, number]', '—', 'Pass a tuple [minVal, maxVal] to switch to dual-thumb range mode.'],
                    ['min / max / step', 'number', '0 / 100 / 1', 'Track bounds and keyboard/pointer step delta.'],
                    ['showValue / valuePrefix / valueSuffix', 'boolean / string / string', 'false / — / —', 'Displays formatted live value badge beside label.'],
                    ['marks', 'boolean | string[]', 'false', 'Renders evenly distributed scale labels underneath track.'],
                    ['variant / size', 'ControlVariant / ControlSize', "'primary' / 'md'", 'Semantic thumb/track accent and track thickness.'],
                ],
            ],

            'date-time' => [
                'route' => 'docs.react.date-time.index',
                'groupKey' => 'forms',
                'badges' => ['single | datetime | range | multiple | time | month', 'presets', 'inline', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.date-time.sections.overview.title',
                        'descKey' => 'components.date-time.sections.overview.desc',
                        'demo' => 'date-time-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { DateTime } from 'vibeui';

export function DateTimeOverview() {
  const [date, setDate] = useState<string | string[]>('2026-12-09');

  return (
    <DateTime
      type="single"
      label="Release Window"
      presets
      clearable
      value={date}
      onValueChange={setDate}
    />
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.date-time.sections.variants.title',
                        'descKey' => 'components.date-time.sections.variants.desc',
                        'previews' => array_merge(
                            array_map(
                                fn (array $cfg): array => [
                                    'title' => sprintf('type="%s"', $cfg['mode']),
                                    'demo' => 'date-time-mode-'.$cfg['mode'],
                                    'code' => <<<TSX
import { DateTime } from 'vibeui';

export function DateTimeMode{$cfg['pascal']}() {
  return <DateTime type="{$cfg['mode']}" label="{$cfg['label']}" defaultValue={$cfg['default']} />;
}
TSX,
                                ],
                                [
                                    ['mode' => 'single', 'pascal' => 'Single', 'label' => 'Single Date', 'default' => '"2026-12-09"'],
                                    ['mode' => 'datetime', 'pascal' => 'Datetime', 'label' => 'Date & Time', 'default' => '"2026-12-09 14:30"'],
                                    ['mode' => 'range', 'pascal' => 'Range', 'label' => 'Date Range', 'default' => "{['2026-12-09', '2026-12-16']}"],
                                    ['mode' => 'multiple', 'pascal' => 'Multiple', 'label' => 'Multiple Dates', 'default' => "{['2026-12-09', '2026-12-12']}"],
                                    ['mode' => 'time', 'pascal' => 'Time', 'label' => 'Time Picker', 'default' => '"14:30"'],
                                    ['mode' => 'month', 'pascal' => 'Month', 'label' => 'Month Picker', 'default' => '"2026-12"'],
                                ]
                            ),
                            [[
                                'title' => 'Surface Variants (variant="default | primary | outline | filled | flush | ghost")',
                                'demo' => 'date-time-variants',
                                'center' => false,
                                'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function DateTimeVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
      <DateTime variant="default" label="Default" defaultValue="2026-12-09" />
      <DateTime variant="primary" label="Primary" defaultValue="2026-12-09" />
      <DateTime variant="outline" label="Outline" defaultValue="2026-12-09" />
      <DateTime variant="filled" label="Filled" defaultValue="2026-12-09" />
      <DateTime variant="flush" label="Flush" defaultValue="2026-12-09" />
      <DateTime variant="ghost" label="Ghost" defaultValue="2026-12-09" />
    </div>
  );
}
TSX,
                            ]]
                        ),
                    ],
                    [
                        'id' => 'sizes',
                        'titleKey' => 'components.date-time.sections.sizes.title',
                        'descKey' => 'components.date-time.sections.sizes.desc',
                        'demo' => 'date-time-sizes',
                        'center' => false,
                        'code' => <<<'TSX'
import { DateTime } from 'vibeui';

export function DateTimeSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <DateTime size="xs" label="xs" defaultValue="2026-12-09" />
      <DateTime size="sm" label="sm" defaultValue="2026-12-09" />
      <DateTime size="md" label="md" defaultValue="2026-12-09" />
      <DateTime size="lg" label="lg" defaultValue="2026-12-09" />
      <DateTime size="xl" label="xl" defaultValue="2026-12-09" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['type', "'single' | 'datetime' | 'range' | 'multiple' | 'time' | 'month'", "'single'", 'Selects calendar, range, multi-date, clock, or month picker mode.'],
                    ['minDate / maxDate', 'string', '—', 'Restricts selectable ISO dates.'],
                    ['presets / clearable / inline', 'boolean', 'false / false / false', 'Adds shortcut ranges, clear icon, or inline expanded calendar.'],
                    ['value / onValueChange', 'string | string[]', '—', 'Controlled date or date-range strings.'],
                    ['variant / size', 'InputVariant / InputSize', "'default' / 'md'", 'Matches standard form Input sizes & styles.'],
                ],
            ],

            'editable' => [
                'route' => 'docs.react.editable.index',
                'groupKey' => 'forms',
                'badges' => ['click | dblclick | button', 'select / textarea / text', 'onSave', 'variant', 'size'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.editable.sections.overview.title',
                        'descKey' => 'components.editable.sections.overview.desc',
                        'demo' => 'editable-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { useState } from 'react';
import { Editable } from 'vibeui';

export function EditableOverview() {
  const [title, setTitle] = useState('Vibe UI React Documentation');
  const [status, setStatus] = useState('published');

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Editable label="Click to Edit" value={title} onValueChange={setTitle} actions />
      <Editable
        label="Inline Select"
        type="select"
        value={status}
        onValueChange={setStatus}
        options={[
          { value: 'draft', label: 'Draft' },
          { value: 'published', label: 'Published' },
        ]}
      />
    </div>
  );
}
TSX,
                    ],
                    [
                        'id' => 'variants',
                        'titleKey' => 'components.editable.sections.variants.title',
                        'descKey' => 'components.editable.sections.variants.desc',
                        'demo' => 'editable-variants',
                        'center' => false,
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableVariants() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <Editable variant="ghost" label="Ghost" defaultValue="Hover & click to edit" />
      <Editable variant="outline" label="Outline" defaultValue="Bordered readout" />
      <Editable variant="underline" label="Underline" defaultValue="Underline readout" />
      <Editable variant="flush" label="Flush" defaultValue="Minimal flush text" />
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
                        'center' => false,
                        'code' => <<<'TSX'
import { Editable } from 'vibeui';

export function EditableSizes() {
  return (
    <div className="space-y-3 max-w-md">
      <Editable size="xs" variant="outline" label="xs" defaultValue="Inline xs" />
      <Editable size="sm" variant="outline" label="sm" defaultValue="Inline sm" />
      <Editable size="md" variant="outline" label="md" defaultValue="Inline md" />
      <Editable size="lg" variant="outline" label="lg" defaultValue="Inline lg" />
      <Editable size="xl" variant="outline" label="xl" defaultValue="Inline xl" />
    </div>
  );
}
TSX,
                    ],
                ],
                'props' => [
                    ['type', "'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'textarea' | 'select'", "'text'", 'Control rendered once inline edit mode activates.'],
                    ['trigger', "'click' | 'dblclick' | 'button'", "'click'", 'User interaction required to swap text for input.'],
                    ['actions / saveOnBlur / submitOnEnter', 'boolean', 'true / true / true', 'Save/Cancel action buttons and keyboard/blur commit flags.'],
                    ['onSave', '(value: string) => void | Promise<void>', '—', 'Async save hook showing saving feedback until promise resolves.'],
                    ['variant / size', 'EditableVariant / InputSize', "'ghost' / 'md'", 'Visual presentation and font/control size.'],
                ],
            ],

            'dynamic-form' => [
                'route' => 'docs.react.dynamic-form.index',
                'groupKey' => 'forms',
                'badges' => ['fields schema', 'renderItem', 'allowReorder', 'allowDuplicate', 'variant'],
                'sections' => [
                    [
                        'id' => 'overview',
                        'titleKey' => 'components.dynamic-form.sections.overview.title',
                        'descKey' => 'components.dynamic-form.sections.overview.desc',
                        'demo' => 'dynamic-form-overview',
                        'center' => false,
                        'code' => <<<'TSX'
import { DynamicForm } from 'vibeui';

export function DynamicFormOverview() {
  return (
    <DynamicForm
      label="Environment Variables"
      fields={[
        { name: 'key', label: 'Env Key', placeholder: 'RUST_LOG' },
        { name: 'value', label: 'Env Value', placeholder: 'info' },
      ]}
      defaultItems={[
        { id: '1', key: 'APP_ENV', value: 'production' },
        { id: '2', key: 'INERTIA_SSR', value: 'true' },
      ]}
      min={1}
      max={6}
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
                        'center' => false,
                        'previews' => array_map(
                            fn (string $v): array => [
                                'title' => sprintf('variant="%s"', $v),
                                'demo' => 'dynamic-form-variant-'.$v,
                                'code' => <<<TSX
import { DynamicForm } from 'vibeui';

export function DynamicForm{$v}({ fields }) {
  return <DynamicForm variant="{$v}" label="variant=&quot;{$v}&quot;" fields={fields} />;
}
TSX,
                            ],
                            ['card', 'bordered', 'table', 'ghost']
                        ),
                    ],
                ],
                'props' => [
                    ['items / defaultItems / onItemsChange', 'DynamicFormItem[]', '[]', 'Controlled or initial repeater array where each row has a unique id.'],
                    ['fields / renderItem', 'DynamicFormFieldSchema[] | render fn', '—', 'Declare automatic Inputs via fields schema or pass a custom row renderer.'],
                    ['min / max', 'number', '0 / —', 'Bounds row deletion and new row insertion.'],
                    ['allowReorder / allowDuplicate', 'boolean', 'true / true', 'Shows Move Up/Down and Clone Row triggers per item.'],
                    ['variant', "'card' | 'bordered' | 'table' | 'ghost'", "'card'", 'Visual container layout across rows.'],
                ],
            ],
        ];
    }
}
