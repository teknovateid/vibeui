import * as React from 'react';
import {
    Badge,
    Button,
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
    Checkbox,
    CheckboxGroup,
    CheckboxGroupAll,
    DateTime,
    DynamicForm,
    FormActions,
    Input,
    InputCurrency,
    InputFile,
    InputGenerate,
    InputMultiple,
    InputNumber,
    InputOtp,
    InputPhone,
    InputQuantity,
    InputTags,
    Radio,
    RadioGroup,
    Range,
    Select,
    SelectGroup,
    SelectOption,
    SelectRemote,
    Switch,
    SwitchGroup,
    SwitchGroupAll,
    VibeForm,
    normalizeInertiaError,
    useVibeToast,
    type ControlSize,
    type ControlVariant,
    type DynamicFormFieldSchema,
    type DynamicFormItem,
    type DynamicFormVariant,
    type InputFileVariant,
    type InputQuantityLayout,
    type InputSize,
    type InputVariant,
    type VibeSelectOption,
} from '../index';

export const INPUT_VARIANTS: InputVariant[] = ['default', 'primary', 'outline', 'filled', 'flush', 'ghost'];
export const INPUT_SIZES: InputSize[] = ['xs', 'sm', 'md', 'lg', 'xl'];
const CONTROL_VARIANTS: ControlVariant[] = ['primary', 'secondary', 'success', 'warning', 'danger', 'info'];
const CONTROL_SIZES: ControlSize[] = ['xs', 'sm', 'md', 'lg', 'xl'];

export function InputOverviewDemo() {
    return (
        <div className="w-full max-w-sm">
            <Input
                name="hero_email"
                type="email"
                label="Email Address"
                placeholder="name@company.com"
                info="We will never share your email with third parties."
            />
        </div>
    );
}

export function InputBasicUsageDemo() {
    return (
        <div className="w-full max-w-sm">
            <Input name="full_name" label="Full Name" placeholder="John Doe" />
        </div>
    );
}

export function InputVariantsDemo() {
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

export function InputSizesDemo() {
    return (
        <div className="w-full max-w-sm space-y-4">
            <Input size="xs" label="Extra Small (xs)" placeholder="h-7 text-xs" />
            <Input size="sm" label="Small (sm)" placeholder="h-8 text-xs" />
            <Input size="md" label="Medium (md - Default)" placeholder="h-9 text-sm" />
            <Input size="lg" label="Large (lg)" placeholder="h-10 text-sm" />
            <Input size="xl" label="Extra Large (xl)" placeholder="h-11 text-base" />
        </div>
    );
}

export function InputOtpOverviewDemo() {
    return (
        <div className="w-fit max-w-full">
            <InputOtp
                name="hero_otp"
                label="Security Verification Code"
                length={6}
                separator="-"
                useWebOtp
                info='Tip: Copy "829103" and paste directly into the first box.'
            />
        </div>
    );
}

export function InputOtpVariantsDemo() {
    return (
        <div className="w-fit max-w-full space-y-4">
            <InputOtp variant="primary" label="Primary (Default)" length={4} />
            <InputOtp variant="outline" label="Outline" length={4} />
            <InputOtp variant="filled" label="Filled" length={4} />
        </div>
    );
}

export function InputOtpSizesDemo() {
    return (
        <div className="w-fit max-w-full space-y-4">
            {INPUT_SIZES.map((sz) => (
                <InputOtp
                    key={sz}
                    size={sz}
                    length={4}
                    label={sz === 'md' ? 'size="md" (Default)' : `size="${sz}"`}
                />
            ))}
        </div>
    );
}

export function InputOtpMaskDemo() {
    return (
        <div className="w-fit max-w-full">
            <InputOtp
                name="security_pin"
                label="Enter Transaction PIN (6 Digits)"
                length={6}
                mask
                info="Typed digits are automatically hidden for screen privacy."
            />
        </div>
    );
}

export function InputCurrencyOverviewDemo() {
    return (
        <div className="w-full max-w-sm">
            <InputCurrency
                name="price_idr_hero"
                label="Product Selling Price"
                prefix="Rp"
                defaultValue="1500000"
                placeholder="0"
                info="Submitted server value: 1500000 (clean numeric)"
            />
        </div>
    );
}

export function InputCurrencyVariantsDemo() {
    return (
        <div className="w-full max-w-sm space-y-3">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
                <div key={v} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        variant=&quot;{v}&quot;
                    </span>
                    <InputCurrency variant={v} defaultValue={50000} />
                </div>
            ))}
        </div>
    );
}

export function InputCurrencySizesDemo() {
    return (
        <div className="w-full max-w-sm space-y-3">
            {([
                ['xs', 15000],
                ['sm', 25000],
                ['md', 50000],
                ['lg', 100000],
                ['xl', 250000],
            ] as const).map(([sz, val]) => (
                <div key={sz} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        size=&quot;{sz}&quot;
                    </span>
                    <InputCurrency size={sz} defaultValue={val} />
                </div>
            ))}
        </div>
    );
}

export function InputCurrencyDecimalsDemo() {
    return (
        <div className="w-full max-w-sm">
            <InputCurrency
                name="shipping_fee"
                label="Shipping Fee"
                prefix="Rp"
                precision={2}
                thousandSeparator="."
                decimalSeparator=","
                defaultValue="125500.75"
            />
        </div>
    );
}

export function InputCurrencyIntegerDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputCurrency
                name="int_price"
                label="Product Price (Integer)"
                prefix="Rp"
                integer
                defaultValue="150000.90"
                description="Truncates decimals to strict integer 150000."
            />
            <InputCurrency
                name="round_price"
                label="Rounded Total (Round)"
                prefix="Rp"
                integer
                round
                defaultValue="150000.90"
                description="Rounds decimals cleanly to 150001."
            />
        </div>
    );
}

export function InputNumberOverviewDemo() {
    return (
        <div className="w-full max-w-sm">
            <InputNumber
                name="hero_inventory_value"
                label="Total Inventory Value"
                defaultValue={1250000}
                stepper
                info="Displays formatted 1.250.000 while posting raw 1250000 by default."
            />
        </div>
    );
}

export function InputNumberBasicDemo() {
    return (
        <div className="w-full max-w-sm">
            <InputNumber name="total_visitors" label="Total Visitors" defaultValue={1250000} placeholder="0" />
        </div>
    );
}

export function InputNumberDataPostingDemo() {
    const [cleanVal, setCleanVal] = React.useState<number | null>(1500000);
    const [fmtVal, setFmtVal] = React.useState<number | null>(1500000);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <div className="rounded-xl border border-border bg-card p-4 space-y-3">
                <span className="text-xs font-semibold text-foreground block">Default: Clean Data</span>
                <InputNumber
                    name="inventory_stock"
                    label="Inventory Stock"
                    raw
                    value={cleanVal}
                    onValueChange={setCleanVal}
                />
                <div className="text-xs text-muted-foreground font-mono">
                    Value sent to server: <strong className="text-foreground">{cleanVal ?? 0}</strong>
                </div>
            </div>
            <div className="rounded-xl border border-border bg-card p-4 space-y-3">
                <span className="text-xs font-semibold text-foreground block">keepFormat: Formatted Data</span>
                <InputNumber
                    name="report_stock"
                    label="Report Stock"
                    keepFormat
                    value={fmtVal}
                    onValueChange={setFmtVal}
                />
                <div className="text-xs text-muted-foreground font-mono">
                    Value sent to server:{' '}
                    <strong className="text-foreground">
                        {fmtVal !== null ? fmtVal.toLocaleString('de-DE') : ''}
                    </strong>
                </div>
            </div>
        </div>
    );
}

export function InputNumberSuffixDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 w-full max-w-2xl">
            <InputNumber label="Item Weight" suffix="kg" defaultValue={25} />
            <InputNumber label="Unit Quantity" suffix="pcs" defaultValue={120} />
            <InputNumber label="Discount Percentage" suffix="%" min={0} max={100} defaultValue={15} />
        </div>
    );
}

export function InputNumberVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
                <InputNumber key={v} variant={v} stepper label={`variant="${v}"`} defaultValue={42} />
            ))}
        </div>
    );
}

export function InputNumberSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputNumber key={sz} size={sz} stepper label={`size="${sz}"`} defaultValue={16} />
            ))}
        </div>
    );
}

export function InputPhoneOverviewDemo() {
    return (
        <div className="w-full max-w-sm">
            <InputPhone
                name="whatsapp_hero"
                label="Active Mobile / WhatsApp"
                country="ID"
                info="Format adapts automatically as digits are typed."
            />
        </div>
    );
}

export function InputPhoneVariantsDemo() {
    return (
        <div className="w-full max-w-sm space-y-3">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
                <div key={v} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        variant=&quot;{v}&quot;
                    </span>
                    <InputPhone variant={v} defaultValue="081234567890" />
                </div>
            ))}
        </div>
    );
}

export function InputPhoneSizesDemo() {
    return (
        <div className="w-full max-w-sm space-y-3">
            {INPUT_SIZES.map((sz) => (
                <div key={sz} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        size=&quot;{sz}&quot;
                    </span>
                    <InputPhone size={sz} defaultValue="081234567890" />
                </div>
            ))}
        </div>
    );
}

export function InputQuantityOverviewDemo() {
    return (
        <div className="w-full max-w-xs">
            <InputQuantity
                name="qty_hero"
                label="Order Quantity"
                defaultValue={1}
                min={1}
                max={99}
                description="Minimum purchase of 1 unit and maximum of 99."
            />
        </div>
    );
}

export function InputQuantityVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {(['default', 'outline', 'filled', 'ghost', 'primary'] as const).map((v) => (
                <InputQuantity key={v} variant={v} label={`variant="${v}"`} defaultValue={2} />
            ))}
        </div>
    );
}

export function InputQuantitySizesDemo() {
    return (
        <div className="space-y-4 w-full max-w-sm">
            <InputQuantity size="xs" label="XS (28px)" defaultValue={1} />
            <InputQuantity size="sm" label="SM (32px)" defaultValue={2} />
            <InputQuantity size="md" label="MD (36px)" defaultValue={4} />
            <InputQuantity size="lg" label="LG (40px)" defaultValue={8} />
            <InputQuantity size="xl" label="XL (44px)" defaultValue={16} />
        </div>
    );
}

export function InputGenerateOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <InputGenerate
                name="referral_code_hero"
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

export function InputGenerateVariantsDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
                <div key={v} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        variant=&quot;{v}&quot;
                    </span>
                    <InputGenerate variant={v} defaultValue={`VIBE-${v.toUpperCase()}`} />
                </div>
            ))}
        </div>
    );
}

export function InputGenerateSizesDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            {INPUT_SIZES.map((sz) => (
                <div key={sz} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        size=&quot;{sz}&quot;
                    </span>
                    <InputGenerate size={sz} prefix={`${sz.toUpperCase()}-`} placeholder={`Size ${sz.toUpperCase()}`} />
                </div>
            ))}
        </div>
    );
}

export function InputMultipleOverviewDemo() {
    const [tags, setTags] = React.useState(['Laravel', 'React', 'Tailwind CSS']);

    return (
        <div className="w-full max-w-md">
            <InputMultiple
                name="skills_hero"
                label="Skills & Topics"
                placeholder="Type a topic and press comma or Enter..."
                value={tags}
                onValueChange={setTags}
            />
        </div>
    );
}

export function InputMultipleVariantsDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            {(['primary', 'outline', 'filled', 'flush', 'ghost'] as const).map((v) => (
                <div key={v} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        variant=&quot;{v}&quot;
                    </span>
                    <InputMultiple variant={v} defaultValue={['Tag 1', 'Tag 2']} />
                </div>
            ))}
        </div>
    );
}

export function InputMultipleSizesDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            {([
                ['xs', ['Laravel', 'PHP']],
                ['sm', ['Laravel', 'PHP']],
                ['md', ['Laravel', 'Tailwind']],
                ['lg', ['Laravel', 'React']],
                ['xl', ['Laravel', 'TypeScript']],
            ] as const).map(([sz, vals]) => (
                <div key={sz} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        size=&quot;{sz}&quot;
                    </span>
                    <InputMultiple size={sz} defaultValue={[...vals]} />
                </div>
            ))}
        </div>
    );
}

export function InputFileOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <InputFile
                name="resume_hero"
                label="Resume / CV Document"
                accept=".pdf,.docx"
                maxSize="5MB"
                hint="Supported: PDF, DOCX (Max. 5MB)"
            />
        </div>
    );
}

export function InputFileVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile variant="default" label='variant="default"' />
            <InputFile variant="dropzone" label='variant="dropzone"' />
            <InputFile variant="avatar" label='variant="avatar"' accept="image/*" />
            <InputFile variant="logo" label='variant="logo"' aspectRatio="horizontal" accept="image/*" />
        </div>
    );
}

export function InputFileSizesDemo() {
    return (
        <div className="w-full max-w-md space-y-3">
            {INPUT_SIZES.map((sz) => (
                <div key={sz} className="space-y-1">
                    <span className="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">
                        size=&quot;{sz}&quot;
                    </span>
                    <InputFile variant="default" size={sz} />
                </div>
            ))}
        </div>
    );
}

const RUNTIME_OPTIONS: VibeSelectOption[] = [
    { value: 'react-vite', label: 'React 19 + Vite', description: 'Modern SPA & SSR build pipeline' },
    { value: 'nextjs', label: 'Next.js App Router', description: 'Full-stack React Server & Client components' },
    { value: 'inertia-v3', label: 'Inertia v3 Protocol', description: 'Shared props & validation binding' },
    { value: 'tailwind-v4', label: 'Tailwind CSS v4', description: 'OKLCH design tokens & layers' },
];

export function SelectOverviewDemo() {
    const [framework, setFramework] = React.useState<string>('');

    return (
        <div className="w-full max-w-sm">
            <Select
                name="hero_framework"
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
        </div>
    );
}

export function SelectVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <Select key={v} variant={v} label={`variant="${v}"`} options={RUNTIME_OPTIONS} defaultValue="react-vite" />
            ))}
        </div>
    );
}

export function SelectSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <Select key={sz} size={sz} label={`size="${sz}"`} options={RUNTIME_OPTIONS} defaultValue="vite-plus" />
            ))}
        </div>
    );
}

export function CheckboxOverviewDemo() {
    return (
        <div className="w-full max-w-md">
            <Checkbox
                card
                name="hero_auto_backup"
                label="Enable automatic cloud backups"
                description="Encrypt and snapshot workspace files every 24 hours."
                defaultChecked
            />
        </div>
    );
}

export function CheckboxBasicUsageDemo() {
    return (
        <div className="w-full max-w-md">
            <Checkbox
                name="terms"
                label="Accept terms and service policy"
                description="Receive product release summaries and policy updates."
                defaultChecked
            />
        </div>
    );
}

export function CheckboxIndeterminateDemo() {
    const [checked, setChecked] = React.useState(false);
    const [indeterminate, setIndeterminate] = React.useState(true);

    return (
        <div className="w-full max-w-md space-y-2">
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
        </div>
    );
}

export function CheckboxVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Checkbox key={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function CheckboxSizesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-5">
            {CONTROL_SIZES.map((sz) => (
                <Checkbox key={sz} size={sz} label={`Size ${sz}`} defaultChecked />
            ))}
        </div>
    );
}

export function CheckboxGroupCheckAllDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
            <CheckboxGroup
                label="Key Tech Stack (checkAll)"
                description="Built-in checkAll toggles unlocked items in grid layout."
                checkAll
                checkAllLabel="Select all skills"
                orientation="grid"
                columns={2}
                defaultValue={['laravel', 'tailwind']}
            >
                <Checkbox value="laravel" label="Laravel & PHP" />
                <Checkbox value="tailwind" label="Tailwind CSS v4" />
                <Checkbox value="react" label="React 19" />
                <Checkbox value="typescript" label="TypeScript" />
            </CheckboxGroup>

            <CheckboxGroup
                label="Custom Trigger (<CheckboxGroupAll>)"
                description="Disabled items stay unchanged when toggling all."
            >
                <CheckboxGroupAll variant="success" label="Grant all optional scopes" />
                <div className="pl-6 space-y-2 border-l border-border/70">
                    <Checkbox label="Read workspace data" defaultChecked />
                    <Checkbox label="Write & deploy releases" />
                    <Checkbox label="Immutable audit log (Locked)" disabled defaultChecked />
                </div>
            </CheckboxGroup>
        </div>
    );
}

export function RadioOverviewDemo() {
    const [region, setRegion] = React.useState('sg');

    return (
        <div className="w-full max-w-md">
            <RadioGroup name="hero_region" legend="Deployment Region" value={region} onValueChange={setRegion}>
                <Radio value="sg" label="Singapore (ap-southeast-1)" />
                <Radio value="jp" label="Tokyo (ap-northeast-1)" />
            </RadioGroup>
        </div>
    );
}

export function RadioBasicUsageDemo() {
    const [plan, setPlan] = React.useState('monthly');

    return (
        <div className="w-full max-w-md">
            <RadioGroup
                name="billing_demo"
                legend="Subscription Plan"
                description="Choose a billing cadence matching your team schedule."
                value={plan}
                onValueChange={setPlan}
            >
                <Radio value="monthly" label="Monthly Billing" />
                <Radio value="yearly" label="Yearly Billing (Save 20%)" />
                <Radio value="lifetime" label="Lifetime License" />
            </RadioGroup>
        </div>
    );
}

export function RadioVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Radio key={v} name={`radio-variant-${v}`} value={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function RadioSizesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-5">
            {CONTROL_SIZES.map((sz) => (
                <Radio key={sz} name={`radio-size-${sz}`} value={sz} size={sz} label={`Size ${sz}`} defaultChecked />
            ))}
        </div>
    );
}

export function SwitchOverviewDemo() {
    const [alerts, setAlerts] = React.useState(true);

    return (
        <div className="w-full max-w-md">
            <Switch
                name="hero_deploy_alerts"
                label="Real-time deployment alerts"
                description="Notify the team immediately whenever a production build completes."
                checked={alerts}
                onCheckedChange={setAlerts}
            />
        </div>
    );
}

export function SwitchBasicUsageDemo() {
    return (
        <div className="w-full max-w-md">
            <Switch
                name="airplane_mode"
                label="Airplane Mode"
                description="Disable all wireless radios and background network sync."
                defaultChecked
            />
        </div>
    );
}

export function SwitchVariantsDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Switch key={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function SwitchSizesDemo() {
    return (
        <div className="flex flex-wrap items-center justify-center gap-5">
            {CONTROL_SIZES.map((sz) => (
                <Switch key={sz} size={sz} label={`Size ${sz}`} defaultChecked />
            ))}
        </div>
    );
}

export function RangeOverviewDemo() {
    const [budget, setBudget] = React.useState<number | [number, number]>(350);

    return (
        <div className="w-full max-w-md">
            <Range
                name="hero_cloud_budget"
                label="Monthly Cloud Budget"
                showValue
                valuePrefix="$"
                min={50}
                max={1000}
                step={25}
                value={budget}
                onValueChange={setBudget}
            />
        </div>
    );
}

export function RangeBasicUsageDemo() {
    const [volume, setVolume] = React.useState<number | [number, number]>(60);
    const [priceRange, setPriceRange] = React.useState<number | [number, number]>([200, 800]);

    return (
        <div className="space-y-6 w-full max-w-md">
            <Range
                name="volume"
                label="Master Volume"
                description="Adjust audio output volume proportionally."
                value={volume}
                onValueChange={setVolume}
            />
            <Range
                name="price_window"
                label="Dual-Thumb Price Window"
                min={100}
                max={1000}
                step={50}
                valuePrefix="$"
                value={priceRange}
                onValueChange={setPriceRange}
            />
        </div>
    );
}

export function RangeValueDisplayDemo() {
    return (
        <div className="space-y-6 w-full max-w-md">
            <Range label="Monthly Allocation Budget" min={0} max={1000} step={25} defaultValue={350} valuePrefix="$" showValue />
            <Range label="Target Progress" min={0} max={100} defaultValue={75} valueSuffix="%" showValue variant="success" />
        </div>
    );
}

export function RangeVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            {CONTROL_VARIANTS.map((v) => (
                <Range key={v} variant={v} label={`variant="${v}"`} defaultValue={60} showValue valueSuffix="%" />
            ))}
        </div>
    );
}

export function RangeSizesDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            {CONTROL_SIZES.map((sz) => (
                <Range key={sz} size={sz} label={`size="${sz}"`} defaultValue={50} />
            ))}
        </div>
    );
}

const DYNAMIC_HERO_SCHEMA: DynamicFormFieldSchema[] = [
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
];

export function DynamicFormOverviewDemo() {
    return (
        <DynamicForm
            className="w-full max-w-2xl"
            name="skills"
            label="Technical Skills"
            min={1}
            max={5}
            fields={DYNAMIC_HERO_SCHEMA}
            defaultItems={[
                { id: 'skill-1', skill: 'React 19', level: 'senior' },
                { id: 'skill-2', skill: 'TypeScript', level: 'mid' },
            ]}
            allowReorder
            allowDuplicate
        />
    );
}

export function DynamicFormBasicDemo() {
    return (
        <DynamicForm
            className="w-full max-w-2xl"
            name="experiences"
            label="Work Experience"
            description="Add one or more work history records."
            min={1}
            max={5}
            addText="Add Experience"
            variant="card"
            allowReorder
            allowDuplicate
            schema={[
                { name: 'company', label: 'Company', placeholder: 'Acme Corp', required: true },
                { name: 'position', label: 'Role / Title', placeholder: 'Web Developer', required: true },
                {
                    name: 'type',
                    label: 'Employment Type',
                    type: 'select',
                    placeholder: 'Select type...',
                    options: [
                        { value: 'fulltime', label: 'Full-time' },
                        { value: 'contract', label: 'Contract' },
                        { value: 'freelance', label: 'Freelance / Remote' },
                    ],
                },
                { name: 'start_date', label: 'Start Date', type: 'date-time', placeholder: 'Pick a date...' },
                { name: 'notes', label: 'Responsibilities', type: 'textarea', rows: 2, colSpan: 2, placeholder: 'Describe key responsibilities...' },
            ]}
        />
    );
}

export function DynamicFormPrepopulatedDemo() {
    return (
        <DynamicForm
            className="w-full max-w-2xl"
            name="careers"
            label="Career History (Pre-populated Edit Mode)"
            addText="Add Career Entry"
            variant="card"
            defaultItems={[
                {
                    id: 'car-101',
                    company: 'Teknovate Solution',
                    position: 'Senior Frontend Engineer',
                    type: 'fulltime',
                    start_date: '2023-02-15',
                    notes: 'Led component architecture using TypeScript and Tailwind CSS.',
                },
                {
                    id: 'car-102',
                    company: 'Inovasi Digital Labs',
                    position: 'UI/UX Engineer',
                    type: 'contract',
                    start_date: '2022-06-01',
                    notes: 'Built accessible design system primitives.',
                },
            ]}
            schema={[
                { name: 'company', label: 'Company', required: true },
                { name: 'position', label: 'Role', required: true },
                {
                    name: 'type',
                    label: 'Type',
                    type: 'select',
                    options: [
                        { value: 'fulltime', label: 'Full-time' },
                        { value: 'contract', label: 'Contract' },
                        { value: 'freelance', label: 'Freelance' },
                    ],
                },
                { name: 'start_date', label: 'Start Date', type: 'date-time' },
                { name: 'notes', label: 'Notes', type: 'textarea', rows: 2, colSpan: 2 },
            ]}
        />
    );
}

export function DynamicFormTableOrderDemo() {
    return (
        <DynamicForm
            className="w-full max-w-3xl"
            name="order_items"
            label="Order Line Items"
            variant="table"
            addText="Add Line Item"
            min={1}
            defaultItems={[{ id: 'ord-1', item_name: 'Cloud Workstation', category: 'hw', qty: '2', due_date: '2026-12-20' }]}
            schema={[
                { name: 'item_name', label: 'Product / Service', placeholder: 'Product or service name', required: true },
                {
                    name: 'category',
                    label: 'Category',
                    type: 'select',
                    placeholder: 'Choose category...',
                    options: [
                        { value: 'hw', label: 'Hardware' },
                        { value: 'sw', label: 'Software' },
                        { value: 'srv', label: 'Support Plan' },
                    ],
                },
                { name: 'qty', label: 'Qty', type: 'number', placeholder: 'Qty', defaultValue: '1' },
                { name: 'due_date', label: 'Ship Date', type: 'date-time', placeholder: 'Delivery date' },
            ]}
        />
    );
}

export function DynamicFormSchemaModeDemo() {
    return (
        <DynamicForm
            className="w-full max-w-2xl"
            name="education"
            label="Education History"
            addText="Add Education"
            variant="bordered"
            schema={[
                { name: 'institution', label: 'Institution / University', required: true },
                {
                    name: 'degree',
                    label: 'Degree Level',
                    type: 'select',
                    options: [
                        { value: 's1', label: "Bachelor's Degree" },
                        { value: 's2', label: "Master's Degree" },
                        { value: 'd3', label: 'Associate Diploma' },
                    ],
                },
                { name: 'graduation_date', label: 'Graduation Date', type: 'date-time' },
                { name: 'achievements', label: 'Honors / Activities', type: 'textarea', rows: 2, colSpan: 2 },
            ]}
        />
    );
}

export function DynamicFormSelectRemoteDemo() {
    const [tasks, setTasks] = React.useState<DynamicFormItem[]>([
        { id: 'task-1', title: 'Audit accessibility contrast', assignee: '', priority: 'high', due_date: '' },
    ]);

    return (
        <DynamicForm
            className="w-full max-w-2xl"
            name="project_tasks"
            label="Project Task Assignments"
            description="Combine API-driven <SelectRemote> pickers inside dynamic rows."
            min={1}
            max={5}
            addText="Add Task"
            items={tasks}
            onItemsChange={setTasks}
            createItem={() => ({ id: `task-${Date.now()}`, title: '', assignee: '', priority: 'medium', due_date: '' })}
            renderItem={(item, _idx, updateItem) => (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Input
                        label="Task Title"
                        placeholder="Deploy release tag..."
                        required
                        value={String(item.title ?? '')}
                        onChange={(e) => updateItem({ title: e.currentTarget.value })}
                    />
                    <SelectRemote
                        label="Assignee (API Search)"
                        placeholder="Search team member..."
                        api="/docs/select/api"
                        clearable
                        value={String(item.assignee ?? '')}
                        onValueChange={(v) => updateItem({ assignee: Array.isArray(v) ? v[0] ?? '' : String(v ?? '') })}
                    />
                    <Select
                        label="Priority"
                        placeholder="Select priority..."
                        value={String(item.priority ?? 'medium')}
                        onValueChange={(v) => updateItem({ priority: String(v ?? 'medium') })}
                        options={[
                            { value: 'low', label: 'Low' },
                            { value: 'medium', label: 'Medium' },
                            { value: 'high', label: 'High' },
                            { value: 'urgent', label: 'Urgent' },
                        ]}
                    />
                    <DateTime
                        label="Due Date"
                        placeholder="Select deadline..."
                        value={String(item.due_date ?? '')}
                        onValueChange={(v) => updateItem({ due_date: Array.isArray(v) ? v[0] ?? '' : String(v ?? '') })}
                    />
                </div>
            )}
        />
    );
}

export function DynamicFormVariantDemo({ variant }: { variant: DynamicFormVariant }) {
    return (
        <DynamicForm
            className="w-full max-w-xl"
            variant={variant}
            label={`variant="${variant}"`}
            fields={[{ name: 'header', label: 'Header', placeholder: 'X-Custom' }]}
            defaultItems={[{ id: `${variant}-1`, header: 'X-Vibe-Version' }]}
            allowReorder={false}
        />
    );
}

function FormTestCard({
    title,
    description,
    submitLabel = 'Submit Payload',
    onSubmitPayload,
    payload,
    children,
}: {
    title: string;
    description: string;
    submitLabel?: string;
    onSubmitPayload: () => void;
    payload: string | null;
    children: React.ReactNode;
}) {
    return (
        <VibeForm
            onSubmit={(e) => {
                e.preventDefault();
                onSubmitPayload();
            }}
            className="w-full max-w-xl mx-auto"
        >
            <Card>
                <CardHeader>
                    <CardTitle>{title}</CardTitle>
                    <CardDescription>{description}</CardDescription>
                </CardHeader>
                <CardContent className="space-y-4">
                    {children}
                    {payload ? (
                        <pre className="rounded-lg border border-border bg-muted/40 p-3 text-xs font-mono text-foreground overflow-x-auto">
                            {payload}
                        </pre>
                    ) : null}
                </CardContent>
                <CardFooter>
                    <FormActions className="w-full pt-0">
                        <Button type="submit" variant="primary">
                            {submitLabel}
                        </Button>
                    </FormActions>
                </CardFooter>
            </Card>
        </VibeForm>
    );
}

export function InputAddonsDemo() {
    const SearchSvg = (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
        </svg>
    );
    const MailSvg = (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <rect width="20" height="16" x="2" y="4" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
        </svg>
    );

    return (
        <div className="w-full max-w-sm space-y-4">
            <Input label="Search" leadingIcon={SearchSvg} placeholder="Search documents..." />
            <Input type="email" label="Email" trailingIcon={MailSvg} placeholder="name@email.com" />
            <Input label="Website URL" placeholder="example" prefix="https://" suffix=".com" />
            <Input label="Monthly Price" type="number" placeholder="99" prefix="$" suffix="/month" />
            <Input type="password" label="Account Password" viewable defaultValue="secret-token-2026" />
        </div>
    );
}

export function InputPillDemo() {
    const SearchSvg = (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.3-4.3" />
        </svg>
    );

    return (
        <div className="w-full max-w-sm space-y-4">
            <Input className="rounded-full" label="Search" leadingIcon={SearchSvg} placeholder="Search articles..." />
            <Input className="rounded-full" variant="filled" label="Filled Pill" placeholder="Rounded filled..." />
            <Input className="rounded-full" variant="outline" label="Outline Pill" placeholder="Rounded outline..." />
        </div>
    );
}

export function InputHelpersDemo() {
    return (
        <div className="w-full max-w-sm">
            <Input
                name="work_email"
                type="email"
                label="Work Email"
                description="Please use your active company email address."
                info="Used only for account notifications."
                placeholder="work@company.com"
            />
        </div>
    );
}

export function InputValidationDemo() {
    return (
        <div className="w-full max-w-sm space-y-4">
            <Input
                name="password"
                type="password"
                label="Password"
                defaultValue="12345"
                error="Input validation failed. Please review your entry."
            />
            <Input
                name="phone_err"
                label="Phone Number"
                error="Input validation failed. Please review your entry."
                placeholder="+1 (555) 000-0000"
            />
        </div>
    );
}

export function InputStatesDemo() {
    return (
        <div className="w-full max-w-sm space-y-4">
            <Input label="Disabled Account ID" defaultValue="USR-994821" disabled />
            <Input label="Readonly Reference Code" defaultValue="VIBE-REF-2025" readOnly />
        </div>
    );
}

export function InputInertiaDemo() {
    const [email, setEmail] = React.useState('team@teknovate.id');
    const [errors, setErrors] = React.useState<Record<string, string | string[]>>({
        email: ['This email is already taken on backend.'],
    });

    return (
        <div className="w-full max-w-sm space-y-3">
            <Input
                name="email"
                type="email"
                label="Work Email"
                value={email}
                onChange={(e) => setEmail(e.currentTarget.value)}
                error={normalizeInertiaError(errors, 'email')}
            />
            <div className="flex gap-2">
                <Button variant="secondary" onClick={() => setErrors({})}>
                    Clear Errors
                </Button>
                <Button
                    variant="secondary"
                    onClick={() => setErrors({ email: ['422 Validation Error from Backend.'] })}
                >
                    Trigger 422 Error
                </Button>
            </div>
        </div>
    );
}

export function InputFormTestDemo() {
    const toast = useVibeToast();
    const [username, setUsername] = React.useState('johndoe');
    const [email, setEmail] = React.useState('john@example.com');
    const [password, setPassword] = React.useState('secret123');
    const [phone, setPhone] = React.useState('812-9876-5432');
    const [budget, setBudget] = React.useState('25.000.000');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Account Registration Form"
            description="Test submitting standard inputs, password, prefix, and combined add-ons inside <VibeForm>."
            submitLabel="Submit Account Data"
            payload={payload}
            onSubmitPayload={() => {
                const json = JSON.stringify({ username, email, password, phone, budget }, null, 2);
                setPayload(json);
                toast.success('Account payload captured cleanly.');
            }}
        >
            <Input name="username" label="Username" placeholder="johndoe" required value={username} onChange={(e) => setUsername(e.currentTarget.value)} />
            <Input name="email" type="email" label="Email Address" placeholder="john@example.com" required value={email} onChange={(e) => setEmail(e.currentTarget.value)} />
            <Input name="password" type="password" label="Password" viewable value={password} onChange={(e) => setPassword(e.currentTarget.value)} />
            <Input name="phone" label="Phone Number" prefix="+62" placeholder="812-3456-7890" value={phone} onChange={(e) => setPhone(e.currentTarget.value)} />
            <Input name="budget" label="Monthly Budget" prefix="Rp" suffix=",00" placeholder="10.000.000" value={budget} onChange={(e) => setBudget(e.currentTarget.value)} />
        </FormTestCard>
    );
}

export function InputOtpModesDemo() {
    const toast = useVibeToast();
    const [status, setStatus] = React.useState<string>('');

    return (
        <div className="w-fit max-w-full">
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    toast.success('Pairing code auto-submitted cleanly.');
                }}
            >
                <InputOtp
                    name="pairing_code"
                    label="Pairing Code"
                    length={8}
                    alphanumeric
                    autoSubmit
                    separator="-"
                    onComplete={(val) => setStatus(`Auto-submitted code: ${val}`)}
                    description={status || 'Supports A–Z and 0–9 characters with auto-submit upon entry.'}
                />
            </form>
        </div>
    );
}

export function InputOtpStatesDemo() {
    return (
        <div className="space-y-4 w-fit max-w-full">
            <InputOtp label="Invalid Code" length={4} defaultValue="12" error="OTP code expired. Request a new one." />
            <InputOtp label="Disabled Slots" length={4} defaultValue="9090" disabled />
        </div>
    );
}

export function InputOtpFormTestDemo() {
    const toast = useVibeToast();
    const [otp, setOtp] = React.useState('');
    const [pin, setPin] = React.useState('');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="OTP Verification Form"
            description="Enter both a 6-digit verification code and 4-digit masked PIN."
            submitLabel="Verify & Inspect Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ verification_code: otp, security_pin: pin }, null, 2));
                toast.success(`OTP submitted (${otp.length}/6 digits)`);
            }}
        >
            <InputOtp name="verification_code" label="Verification Code" length={6} separator="-" value={otp} onValueChange={setOtp} />
            <InputOtp name="security_pin" label="4-Digit PIN" length={4} mask value={pin} onValueChange={setPin} />
        </FormTestCard>
    );
}

export function InputCurrencyFormatsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputCurrency
                label="Monthly Subscription (USD)"
                prefix="$"
                suffix="USD"
                thousandSeparator=","
                decimalSeparator="."
                precision={2}
                defaultValue="1499.95"
            />
            <InputCurrency
                label="Credit Adjustment (EUR)"
                prefix="€"
                thousandSeparator="."
                decimalSeparator=","
                precision={2}
                allowNegative
                defaultValue="-245.50"
            />
        </div>
    );
}

export function InputCurrencyCallbackDemo() {
    const [raw, setRaw] = React.useState('1500000');
    const [numeric, setNumeric] = React.useState<number | null>(1500000);

    return (
        <div className="w-full max-w-sm space-y-3">
            <InputCurrency
                name="demo_price"
                label="Enter Test Amount"
                prefix="Rp"
                defaultValue={1500000}
                onValueChange={(nextRaw, nextNum) => {
                    setRaw(nextRaw);
                    setNumeric(nextNum);
                }}
            />
            <div className="rounded-lg border border-border bg-muted/30 p-3 text-xs space-y-1">
                <div className="text-muted-foreground">
                    Submitted Server Value: <span className="font-mono font-semibold text-foreground">{raw || '(empty)'}</span>
                </div>
                <div className="text-muted-foreground">
                    Parsed JS Numeric: <span className="font-mono font-semibold text-foreground">{String(numeric)}</span>
                </div>
            </div>
        </div>
    );
}

export function InputCurrencyFormTestDemo() {
    const toast = useVibeToast();
    const [budget, setBudget] = React.useState<number | null>(15000000);
    const [price, setPrice] = React.useState<number | null>(250000.5);
    const [usd, setUsd] = React.useState<number | null>(4999);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Finance & Budget Form"
            description="Submitted amounts arrive clean without prefix or separator symbols."
            submitLabel="Send & Inspect Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ project_budget: budget, unit_price: price, budget_usd: usd }, null, 2));
                toast.success('Submitted clean numeric currency fields.');
            }}
        >
            <InputCurrency
                name="project_budget"
                label="Project Budget"
                prefix="Rp"
                defaultValue={15000000}
                onValueChange={(_raw, num) => setBudget(num)}
            />
            <InputCurrency
                name="unit_price"
                label="Unit Price"
                prefix="Rp"
                precision={2}
                thousandSeparator="."
                decimalSeparator=","
                defaultValue="250000.50"
                onValueChange={(_raw, num) => setPrice(num)}
            />
            <InputCurrency
                name="budget_usd"
                label="Budget (USD)"
                prefix="$"
                suffix="USD"
                thousandSeparator=","
                decimalSeparator="."
                defaultValue={4999}
                onValueChange={(_raw, num) => setUsd(num)}
            />
        </FormTestCard>
    );
}

export function InputNumberPrecisionDemo() {
    return (
        <div className="w-full max-w-sm">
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
        </div>
    );
}

export function InputNumberBoundsDemo() {
    const [val, setVal] = React.useState<number | null>(10);

    return (
        <div className="w-full max-w-sm space-y-2">
            <InputNumber
                name="box_count"
                label="Box Count (Min 1, Max 50, Step 5)"
                min={1}
                max={50}
                step={5}
                clamp
                stepper
                keyboard
                value={val}
                onValueChange={setVal}
            />
            <Badge variant="outline" className="font-mono">Current: {String(val)}</Badge>
        </div>
    );
}

export function InputNumberFormTestDemo() {
    const toast = useVibeToast();
    const [cleanStock, setCleanStock] = React.useState<number | null>(1500000);
    const [reportMetric, setReportMetric] = React.useState<number | null>(2500);
    const [orderQty, setOrderQty] = React.useState<number | null>(15);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Input Number Form Test"
            description="Compare clean raw numeric outputs, keepFormat strings, and clamped steppers."
            submitLabel="Submit Form & Inspect Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(
                    JSON.stringify(
                        {
                            inventory_stock: cleanStock,
                            report_metric: reportMetric !== null ? reportMetric.toLocaleString('de-DE') : '',
                            order_quantity: orderQty,
                        },
                        null,
                        2,
                    ),
                );
                toast.success('Submitted numeric form payload.');
            }}
        >
            <InputNumber
                name="inventory_stock"
                label="Inventory Stock (Default: Clean Raw Data)"
                value={cleanStock}
                onValueChange={setCleanStock}
            />
            <InputNumber
                name="report_metric"
                label="Report Metric (keepFormat: Preserves Separators)"
                keepFormat
                value={reportMetric}
                onValueChange={setReportMetric}
            />
            <InputNumber
                name="order_quantity"
                label="Order Quantity (Stepper Min 1, Max 100, Step 5)"
                min={1}
                max={100}
                step={5}
                stepper
                clamp
                value={orderQty}
                onValueChange={setOrderQty}
            />
        </FormTestCard>
    );
}

export function InputPhoneCountriesDemo() {
    const [country, setCountry] = React.useState('SG');

    return (
        <div className="w-full max-w-md space-y-4">
            <InputPhone
                country="NONE"
                mask="(021) ####-####"
                label="Company Office Phone"
                defaultValue="0215550199"
                description='Set country="NONE" and custom mask for regional landlines.'
            />
            <div className="space-y-2 pt-2 border-t border-border/60">
                <div className="flex flex-wrap gap-1.5">
                    {(['ID', 'US', 'SG', 'MY', 'GB', 'JP'] as const).map((c) => (
                        <Button key={c} variant={country === c ? 'primary' : 'secondary'} onClick={() => setCountry(c)}>
                            {c}
                        </Button>
                    ))}
                </div>
                <InputPhone
                    label={`Controlled Country (${country})`}
                    country={country}
                    onCountryChange={setCountry}
                    defaultValue="81234567"
                />
            </div>
        </div>
    );
}

export function InputPhoneCleanDemo() {
    const [cleanMode, setCleanMode] = React.useState<boolean | 'local' | 'intl'>('intl');
    const [cleanPrefix, setCleanPrefix] = React.useState(true);
    const [formatted, setFormatted] = React.useState('+62 812-3456-7890');
    const [digits, setDigits] = React.useState('6281234567890');

    return (
        <div className="w-full max-w-md space-y-3">
            <div className="flex flex-wrap gap-1.5">
                {(['intl', 'local', true] as const).map((mode) => (
                    <Button
                        key={String(mode)}
                        variant={cleanMode === mode ? 'primary' : 'secondary'}
                        onClick={() => setCleanMode(mode)}
                    >
                        {mode === true ? 'clean={true}' : `clean="${mode}"`}
                    </Button>
                ))}
                <Button
                    variant={cleanPrefix ? 'primary' : 'secondary'}
                    onClick={() => setCleanPrefix((p) => !p)}
                >
                    {`cleanPrefix=${cleanPrefix ? 'true' : 'false'}`}
                </Button>
            </div>
            <InputPhone
                label="WhatsApp Number (Clean)"
                clean={cleanMode}
                cleanPrefix={cleanPrefix}
                defaultValue="81234567890"
                onValueChange={(fmt, raw) => {
                    setFormatted(fmt);
                    setDigits(raw);
                }}
            />
            <div className="rounded-lg border border-border bg-muted/30 p-3 text-xs font-mono space-y-1">
                <div>formatted: &quot;{formatted}&quot;</div>
                <div>Submitted / Clean digits: &quot;{digits}&quot;</div>
            </div>
        </div>
    );
}

export function InputPhoneFormTestDemo() {
    const toast = useVibeToast();
    const [idPhone, setIdPhone] = React.useState('+62 812-3456-7890');
    const [cleanPhone, setCleanPhone] = React.useState('6281234567890');
    const [intlPhone, setIntlPhone] = React.useState('(555) 234-5678');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Contact Details Form"
            description="Indonesian, clean-digits, and custom international mask formats."
            submitLabel="Save & Inspect Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ id_phone: idPhone, clean_phone: cleanPhone, us_phone: intlPhone }, null, 2));
                toast.success('Submitted phone formats cleanly.');
            }}
        >
            <InputPhone name="id_phone" label="Indonesia Phone (Formatted)" country="ID" defaultValue="81234567890" onValueChange={(fmt) => setIdPhone(fmt)} />
            <InputPhone name="clean_phone" label="Clean Phone (Digits Only)" country="ID" clean defaultValue="81234567890" onValueChange={(_f, raw) => setCleanPhone(raw)} />
            <InputPhone name="us_phone" label="Custom International Mask" country="US" defaultValue="5552345678" onValueChange={(fmt) => setIntlPhone(fmt)} />
        </FormTestCard>
    );
}

export function InputQuantityLayoutGapDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <InputQuantity label="Standard Gap Buttons" layout="gap" min={0} defaultValue={2} />
            <InputQuantity label="Pill & Circular Buttons" layout="gap" className="rounded-full" min={0} defaultValue={3} />
        </div>
    );
}

export function InputQuantityLayoutSubtleDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <InputQuantity label="Subtle Controls" layout="subtle" min={0} defaultValue={2} />
            <InputQuantity label="Subtle Pill Controls" layout="subtle" className="rounded-full" min={0} defaultValue={4} />
        </div>
    );
}

export function InputQuantityLayoutDemo({ layout }: { layout: InputQuantityLayout }) {
    const [qty, setQty] = React.useState(3);
    return (
        <div className="w-full max-w-xs">
            <InputQuantity label={`layout="${layout}"`} layout={layout} unit="units" value={qty} onValueChange={setQty} />
        </div>
    );
}

export function InputQuantityUnitsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <InputQuantity label="Order Count" unit="pcs" min={1} defaultValue={5} />
            <InputQuantity label="Coffee Beans Weight" unit="kg" step={0.5} min={0.5} defaultValue={1.5} />
        </div>
    );
}

export function InputQuantityBoundsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <InputQuantity
                label="Warehouse Inventory"
                min={0}
                max={100}
                step={5}
                longPress
                defaultValue={10}
                description="Press and hold + or - for rapid stepping."
            />
            <InputQuantity label="Out of Stock" disabled defaultValue={0} />
            <InputQuantity label="Locked Allocation" readOnly defaultValue={8} />
            <InputQuantity
                label="Exceeded Limit"
                defaultValue={12}
                error="Maximum limit of 10 portions per order exceeded."
            />
        </div>
    );
}

export function InputQuantityCasesDemo() {
    const [coffeeQty, setCoffeeQty] = React.useState(2);
    const [guests, setGuests] = React.useState(2);

    return (
        <div className="w-full max-w-lg space-y-3">
            <div className="flex items-center justify-between gap-4 rounded-xl border border-border bg-card p-3.5">
                <div>
                    <div className="text-sm font-medium text-foreground">Iced Caramel Macchiato</div>
                    <div className="text-xs text-muted-foreground">Large Size • Extra Shot</div>
                </div>
                <div className="w-36 shrink-0">
                    <InputQuantity size="sm" layout="gap" min={1} max={20} value={coffeeQty} onValueChange={setCoffeeQty} />
                </div>
            </div>
            <div className="flex items-center justify-between gap-4 rounded-xl border border-border bg-card p-3.5">
                <div>
                    <div className="text-sm font-medium text-foreground">Adult Guests</div>
                    <div className="text-xs text-muted-foreground">Ages 13 and older</div>
                </div>
                <div className="w-40 shrink-0">
                    <InputQuantity size="sm" layout="subtle" unit="Guests" min={1} max={12} value={guests} onValueChange={setGuests} />
                </div>
            </div>
        </div>
    );
}

export function InputQuantityFormTestDemo() {
    const toast = useVibeToast();
    const [qty, setQty] = React.useState(4);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Cart Line Allocation"
            description={`Estimated subtotal: $${qty * 29}`}
            submitLabel="Update Cart"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ quantity: qty, subtotal_usd: qty * 29 }, null, 2));
                toast.success('Updated cart quantity.');
            }}
        >
            <InputQuantity name="qty" label="Seat Licenses" min={1} max={100} unit="seats" value={qty} onValueChange={setQty} />
        </FormTestCard>
    );
}

export function InputGenerateModesDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputGenerate label="Product SKU Number" generator="pattern" pattern="PRD-####-@@" defaultValue="PRD-4821-XK" />
            <InputGenerate label="License Activation Serial" generator="random" length={12} chunk={4} separator="-" defaultValue="A9F2-K7P4-M3R8" />
            <InputGenerate label="Idempotency Request Key (UUID v4)" generator="uuid" uppercase={false} defaultValue="550e8400-e29b-41d4-a716-446655440000" />
            <InputGenerate label="URL Slug" generator="slug" defaultValue="vibe-react-release" />
        </div>
    );
}

export function InputGenerateAffixesDemo() {
    const [generatedCount, setGeneratedCount] = React.useState(0);

    return (
        <div className="w-full max-w-lg space-y-2">
            <InputGenerate
                label="Secret Signing Key (autoGenerate)"
                autoGenerate
                leadingIcon={
                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                    </svg>
                }
                prefix="whsec_"
                suffix=".live"
                length={16}
                copyable
                onGenerate={() => setGeneratedCount((c) => c + 1)}
                description={`Regenerated ${generatedCount} times in this session.`}
            />
        </div>
    );
}

export function InputGenerateFormTestDemo() {
    const toast = useVibeToast();
    const [token, setToken] = React.useState('sk_test_4f91b8e2');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Provision API Secret"
            description="Generate, copy, and persist token metadata."
            submitLabel="Save Key"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ token }, null, 2));
                toast.success('API secret registered.');
            }}
        >
            <InputGenerate name="token" label="Client Key" prefix="sk_live_" length={16} value={token} onValueChange={setToken} />
        </FormTestCard>
    );
}

export function InputMultipleDelimitersDemo() {
    return (
        <div className="w-full max-w-lg space-y-3">
            <InputTags
                label="API Keys / Service Tokens"
                description="Type or paste keys delimited by '|' (pipe)."
                placeholder="Type token and press | or Enter..."
                delimiters={['Enter', '|']}
                separator="|"
                copyable
                clearable
                postFormat="string"
                defaultValue={['key_live_101', 'key_live_202']}
            />
        </div>
    );
}

export function InputMultipleCycleDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputMultiple
                label="Product Categories / Labels (Color Cycle)"
                placeholder="Type category..."
                badgeVariant="cycle"
                defaultValue={['Electronics', 'Wearables', 'Audio', 'Smart Home']}
            />
            <InputMultiple
                label="Primary Badges"
                placeholder="Add label..."
                badgeVariant="primary"
                defaultValue={['Production', 'Edge CDN']}
            />
        </div>
    );
}

export function InputMultipleLimitsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputMultiple
                label="Favorite Tags (Max 4)"
                max={4}
                min={1}
                allowDuplicates={false}
                info="Up to 4 items may be added; duplicates are rejected automatically."
                defaultValue={['TypeScript', 'React', 'vibeui']}
            />
            <InputMultiple
                label="Tech Stack Serialization (postFormat='json')"
                postFormat="json"
                clearable
                defaultValue={['laravel', 'react', 'typescript']}
                info='Hidden form input serializes JSON array ["laravel","react","typescript"].'
            />
        </div>
    );
}

export function InputMultipleFormTestDemo() {
    const toast = useVibeToast();
    const [skills, setSkills] = React.useState(['Laravel', 'React', 'Tailwind']);
    const [tokens, setTokens] = React.useState(['pk_live_alpha', 'pk_live_beta']);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Input Multiple Form Test"
            description="Submit chips with comma and pipe separators to inspect serialized output."
            submitLabel="Submit Form & Inspect Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ skills: skills.join(','), tokens: tokens.join('|') }, null, 2));
                toast.success('Submitted multi-tag form payload.');
            }}
        >
            <InputMultiple name="skills" label="Skills & Tags (Comma Separator)" value={skills} onValueChange={setSkills} />
            <InputMultiple name="tokens" label="API Tokens (Pipe Separator |)" separator="|" delimiters={['Enter', '|']} value={tokens} onValueChange={setTokens} />
        </FormTestCard>
    );
}

export function InputFileVariantDemo({ variant }: { variant: InputFileVariant }) {
    const labelMap: Record<InputFileVariant, string> = {
        default: 'Inline Document Upload',
        dropzone: 'Upload Supporting Document',
        avatar: 'Account Profile Photo',
        logo: 'Primary Brand Logo',
    };
    const hintMap: Record<InputFileVariant, string> = {
        default: 'Supported: PDF, DOCX (Max. 5MB)',
        dropzone: 'PNG, JPG, WebP, or PDF up to 10MB',
        avatar: 'Recommended 1:1 photo',
        logo: 'Transparent SVG or PNG recommended 512x128px (Max 2MB)',
    };

    return (
        <div className="w-full max-w-md">
            <InputFile
                variant={variant}
                aspectRatio={variant === 'logo' ? 'horizontal' : 'auto'}
                label={labelMap[variant]}
                hint={hintMap[variant]}
                accept={variant === 'avatar' || variant === 'logo' ? 'image/*' : undefined}
            />
        </div>
    );
}

export function InputFileLogosDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile
                variant="logo"
                aspectRatio="horizontal"
                label="Primary Brand Logo"
                accept="image/*,.svg"
                hint="Transparent SVG or PNG recommended 512x128px (Max 2MB)"
                description="Displayed across navigation bars and printed invoices."
            />
            <InputFile
                variant="logo"
                aspectRatio="square"
                label="App Icon (Favicon)"
                accept="image/*,.svg"
                hint="Recommended 1:1 ratio (min. 512x512px)"
            />
        </div>
    );
}

export function InputFileMultiDemo() {
    const toast = useVibeToast();

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile
                variant="dropzone"
                label="Product Photo Gallery"
                multiple
                maxFiles={6}
                maxSize="5MB"
                animation="pop"
                accept="image/*"
                hint="Upload up to 6 product images (PNG, JPG, WebP)"
            />
            <InputFile
                variant="logo"
                aspectRatio="video"
                label="Current Company Logo"
                existingUrl="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&q=80"
                removeText="Remove asset"
                onRemoveExisting={() => toast.info('Existing asset removed.')}
                hint="Click Replace to upload a new asset or Remove to clear"
            />
        </div>
    );
}

export function InputFileStatesDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile label="Locked Attachment" disabled />
            <InputFile
                label="Profile Photo"
                error="Please upload a valid PNG or JPG file under 2MB."
            />
        </div>
    );
}

export function InputFileFormTestDemo() {
    const toast = useVibeToast();
    const [files, setFiles] = React.useState<File[]>([]);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Release Asset Upload"
            description="Inspect selected File objects before uploading FormData."
            submitLabel="Queue Upload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(
                    JSON.stringify(
                        files.map((f) => ({ name: f.name, size: f.size, type: f.type })),
                        null,
                        2,
                    ),
                );
                toast.info(`Prepared ${files.length} file(s) for upload.`);
            }}
        >
            <InputFile name="assets" variant="dropzone" multiple onFilesChange={setFiles} label="Upload Files" />
        </FormTestCard>
    );
}

const GROUPED_SELECT_OPTIONS: VibeSelectOption[] = [
    { value: 'vite', label: 'Vite', description: 'Fast frontend build tool', group: 'Tooling' },
    { value: 'postgres', label: 'PostgreSQL', description: 'Relational SQL datastore', group: 'Backend' },
    { value: 'react', label: 'React 19', description: 'Inertia v3 SPA runtime', group: 'Frontend' },
    { value: 'legacy', label: 'Legacy Engine (Deprecated)', group: 'Frontend', disabled: true },
];

export function SelectBasicDemo() {
    const [role, setRole] = React.useState<string | string[]>('');
    return (
        <div className="w-full max-w-sm">
            <Select name="role" label="Account Role" placeholder="Select account role..." value={role} onValueChange={setRole}>
                <SelectOption value="admin">Administrator</SelectOption>
                <SelectOption value="editor">Editor</SelectOption>
                <SelectOption value="author">Author</SelectOption>
                <SelectOption value="subscriber">Subscriber</SelectOption>
            </Select>
        </div>
    );
}

export function SelectPreselectedDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            <Select name="status" label="Account Status" defaultValue="active">
                <SelectOption value="draft">Draft</SelectOption>
                <SelectOption value="active">Active</SelectOption>
                <SelectOption value="archived">Archived</SelectOption>
            </Select>

            <Select name="backend" label="Backend Skills" multiple>
                <SelectOption value="php" selected>PHP</SelectOption>
                <SelectOption value="laravel" selected>Laravel</SelectOption>
                <SelectOption value="nodejs">Node.js</SelectOption>
            </Select>
        </div>
    );
}

export function SelectLabelInfoDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            <Select
                label="Subscription Plan"
                description="Choose the tier that matches your workspace volume."
                placeholder="Select plan..."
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
                placeholder="Select timezone..."
                defaultValue="asia-jakarta"
                options={[
                    { value: 'asia-jakarta', label: 'Asia/Jakarta (WIB)' },
                    { value: 'asia-singapore', label: 'Asia/Singapore (SGT)' },
                    { value: 'utc', label: 'UTC (+00:00)' },
                ]}
            />
        </div>
    );
}

export function SelectSearchableDemo() {
    const [country, setCountry] = React.useState<string | string[]>('id');
    return (
        <div className="w-full max-w-sm">
            <Select
                name="country"
                label="Country of Residence"
                placeholder="Search and choose country..."
                searchPlaceholder="Type country name..."
                searchable
                clearable
                value={country}
                onValueChange={setCountry}
                options={[
                    { value: 'id', label: 'Indonesia' },
                    { value: 'my', label: 'Malaysia' },
                    { value: 'sg', label: 'Singapore' },
                    { value: 'th', label: 'Thailand' },
                    { value: 'ph', label: 'Philippines' },
                    { value: 'vn', label: 'Vietnam' },
                    { value: 'jp', label: 'Japan' },
                ]}
            />
        </div>
    );
}

export function SelectGroupingDemo() {
    const [val, setVal] = React.useState<string | string[]>('vite');
    return (
        <div className="w-full max-w-sm">
            <Select
                label="Primary Skill"
                placeholder="Select skill..."
                searchable
                value={val}
                onValueChange={setVal}
                emptyText="No matching runtime module."
            >
                <SelectGroup label="Frontend">
                    <SelectOption value="vue" description="Progressive Framework">Vue.js</SelectOption>
                    <SelectOption value="react" description="Declarative UI Library">React 19</SelectOption>
                    <SelectOption value="svelte" description="Compiler-driven UI">Svelte</SelectOption>
                </SelectGroup>
                <SelectGroup label="Backend & Build">
                    <SelectOption value="vite" description="Fast frontend build tool">Vite</SelectOption>
                    <SelectOption value="laravel" description="The PHP Framework for Web Artisans">Laravel</SelectOption>
                    <SelectOption value="postgres" description="Relational SQL datastore">PostgreSQL</SelectOption>
                </SelectGroup>
            </Select>
        </div>
    );
}

const RICH_MEMBER_OPTIONS: VibeSelectOption[] = [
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
    {
        value: 'alex',
        label: 'Alex Johnson',
        description: 'Full Stack Developer',
        icon: (
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
                <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                <path d="m2 17 10 5 10-5" />
                <path d="m2 12 10 5 10-5" />
            </svg>
        ),
    },
];

export function SelectAvatarsIconsDemo() {
    const [assignee, setAssignee] = React.useState<string | string[]>('sarah');
    return (
        <div className="w-full max-w-sm">
            <Select
                name="assignee"
                label="Select Assignee"
                placeholder="Choose staff member..."
                searchable
                clearable
                options={RICH_MEMBER_OPTIONS}
                value={assignee}
                onValueChange={setAssignee}
            />
        </div>
    );
}

export function SelectKeyboardDemo() {
    return (
        <div className="w-full max-w-sm">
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
                    { value: 'fedora', label: 'Fedora Workstation' },
                    { value: 'arch', label: 'Arch Linux' },
                ]}
            />
        </div>
    );
}

export function SelectMultiBasicDemo() {
    const [skills, setSkills] = React.useState<string | string[]>(['php', 'laravel']);
    return (
        <div className="w-full max-w-md">
            <Select
                name="skills"
                label="Technical Skills"
                placeholder="Select multiple skills..."
                multiple
                keyboard
                value={skills}
                onValueChange={setSkills}
                options={[
                    { value: 'php', label: 'PHP' },
                    { value: 'laravel', label: 'Laravel' },
                    { value: 'react', label: 'React' },
                    { value: 'tailwind', label: 'Tailwind CSS' },
                    { value: 'typescript', label: 'TypeScript' },
                ]}
            />
        </div>
    );
}

export function SelectMultiSearchableDemo() {
    const [stack, setStack] = React.useState<string | string[]>(['docker', 'postgres']);
    return (
        <div className="w-full max-w-md">
            <Select
                name="tech_stack"
                label="Infrastructure & Tools"
                placeholder="Search and choose tools..."
                searchPlaceholder="Type to filter tools..."
                multiple
                searchable
                clearable
                keyboard
                value={stack}
                onValueChange={setStack}
                options={[
                    { value: 'docker', label: 'Docker' },
                    { value: 'k8s', label: 'Kubernetes' },
                    { value: 'redis', label: 'Redis Cache' },
                    { value: 'postgres', label: 'PostgreSQL' },
                    { value: 'aws', label: 'Amazon Web Services' },
                    { value: 'gcp', label: 'Google Cloud Platform' },
                ]}
            />
        </div>
    );
}

export function SelectMultiClearDemo() {
    const [roles, setRoles] = React.useState<string | string[]>(['ai', 'cloud']);
    return (
        <div className="w-full max-w-md">
            <Select
                label="Topics of Interest (Min 2, Max 4)"
                placeholder="Choose between 2 and 4 topics..."
                info="Pills lock at minimum 2, and remaining options disable once 4 are selected."
                multiple
                clearable
                searchable
                min={2}
                max={4}
                options={[
                    { value: 'ai', label: 'Artificial Intelligence' },
                    { value: 'cloud', label: 'Cloud Computing' },
                    { value: 'cyber', label: 'Cyber Security' },
                    { value: 'data', label: 'Data Science' },
                    { value: 'devops', label: 'DevOps & CI/CD' },
                ]}
                value={roles}
                onValueChange={setRoles}
            />
        </div>
    );
}

export function SelectMultiSeparatorDemo() {
    const [tags, setTags] = React.useState<string | string[]>('laravel,react');
    const serialized = Array.isArray(tags) ? tags.join(',') : tags;
    return (
        <div className="w-full max-w-md space-y-2.5">
            <Select
                name="tech_tags"
                label="Technology Tags (Serialized with Comma)"
                placeholder="Choose tags..."
                multiple
                separator=","
                clearable
                value={tags}
                onValueChange={setTags}
                options={[
                    { value: 'laravel', label: 'Laravel' },
                    { value: 'react', label: 'React' },
                    { value: 'tailwind', label: 'Tailwind CSS' },
                    { value: 'vite', label: 'Vite' },
                ]}
            />
            <p className="text-xs text-muted-foreground font-mono">
                Hidden input payload: <span className="text-foreground font-semibold">{JSON.stringify(serialized)}</span>
            </p>
        </div>
    );
}

export function SelectMultiBadgesDemo() {
    const [cycleVal, setCycleVal] = React.useState<string | string[]>(['ai', 'cloud', 'devops', 'security']);
    return (
        <div className="w-full max-w-lg space-y-4">
            <Select
                label="Topic Badges (Color Cycle)"
                multiple
                badgeVariant="cycle"
                value={cycleVal}
                onValueChange={setCycleVal}
                options={[
                    { value: 'ai', label: 'Artificial Intelligence' },
                    { value: 'cloud', label: 'Cloud Computing' },
                    { value: 'devops', label: 'DevOps & CI/CD' },
                    { value: 'security', label: 'Cyber Security' },
                    { value: 'blockchain', label: 'Blockchain' },
                ]}
            />
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <Select
                    label="Badge Primary"
                    multiple
                    badgeVariant="primary"
                    defaultValue={['laravel', 'tailwind']}
                    options={[
                        { value: 'laravel', label: 'Laravel' },
                        { value: 'tailwind', label: 'Tailwind CSS' },
                        { value: 'react', label: 'React' },
                    ]}
                />
                <Select
                    label="Badge Outline"
                    multiple
                    badgeVariant="outline"
                    defaultValue={['api', 'graphql']}
                    options={[
                        { value: 'api', label: 'REST API' },
                        { value: 'graphql', label: 'GraphQL' },
                        { value: 'grpc', label: 'gRPC' },
                    ]}
                />
            </div>
        </div>
    );
}

export function SelectRemoteBasicDemo() {
    return (
        <div className="w-full max-w-sm">
            <SelectRemote
                name="demo_user_id"
                label="Select User from API"
                placeholder="Search user name or email..."
                api="/docs/react/select/api"
                clearable
            />
        </div>
    );
}

export function SelectRemoteEditDemo() {
    return (
        <div className="w-full max-w-sm">
            <SelectRemote
                name="demo_lead_id"
                label="Project Lead (Saved Record)"
                placeholder="Search and replace project lead..."
                api="/docs/react/select/api"
                defaultValue="13"
                initialLabel="Alanna Schimmel"
                clearable
            />
        </div>
    );
}

export function SelectRemoteMultiDemo() {
    return (
        <div className="w-full max-w-md">
            <SelectRemote
                name="demo_assigned_members"
                label="Assigned Team Members"
                placeholder="Search and add members..."
                api="/docs/react/select/api"
                multiple
                max={4}
                clearable
            />
        </div>
    );
}

const REMOTE_COLLABORATORS: VibeSelectOption[] = [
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

export function SelectRemoteEditMultiDemo() {
    return (
        <div className="w-full max-w-md">
            <SelectRemote
                name="demo_project_collaborators"
                label="Project Collaborators (Saved Records)"
                placeholder="Search and add collaborators..."
                api="/docs/react/select/api"
                multiple
                initialOptions={REMOTE_COLLABORATORS}
                badgeVariant="cycle"
                clearable
            />
        </div>
    );
}

export function SelectStatesDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 w-full max-w-3xl">
            <Select label="Required Selector" required error="Please pick a deployment region." options={GROUPED_SELECT_OPTIONS} placeholder="Choose region..." />
            <Select label="Disabled Selector" disabled defaultValue="react" options={GROUPED_SELECT_OPTIONS} />
            <Select
                label="Server Allocation"
                placeholder="Choose server..."
                options={[
                    { value: 'sg1', label: 'Singapore Node 1', description: 'Low latency, ready' },
                    { value: 'us1', label: 'US East Node 1', description: 'At capacity (Maintenance)', disabled: true },
                ]}
            />
        </div>
    );
}

export function SelectFormTestDemo() {
    const toast = useVibeToast();
    const [role, setRole] = React.useState<string | string[]>('editor');
    const [leadId, setLeadId] = React.useState<string | string[]>('');
    const [department, setDepartment] = React.useState<string | string[]>('engineering');
    const [frameworks, setFrameworks] = React.useState<string | string[]>(['laravel', 'react', 'tailwind']);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Role Assignment & Team Skills"
            description="Submits single, searchable, remote, and multi-select values inside VibeForm."
            submitLabel="Submit Select Payload"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ role, lead_developer_id: leadId || null, department, frameworks }, null, 2));
                toast.success('Submitted select values.');
            }}
        >
            <div className="space-y-4">
                <Select
                    name="role"
                    label="User Role"
                    value={role}
                    onValueChange={setRole}
                    options={[
                        { value: 'superadmin', label: 'Super Administrator' },
                        { value: 'editor', label: 'Lead Content Editor' },
                        { value: 'developer', label: 'Full-stack Developer' },
                    ]}
                />
                <SelectRemote
                    name="lead_developer_id"
                    label="Lead Developer (API Remote)"
                    placeholder="Search user database..."
                    api="/docs/react/select/api"
                    value={leadId}
                    onValueChange={setLeadId}
                    clearable
                />
                <Select
                    name="department"
                    label="Company Department"
                    searchable
                    value={department}
                    onValueChange={setDepartment}
                    options={[
                        { value: 'engineering', label: 'Technology & Engineering' },
                        { value: 'design', label: 'UI/UX & Product Design' },
                        { value: 'marketing', label: 'Digital Marketing' },
                        { value: 'finance', label: 'Finance & Accounting' },
                    ]}
                />
                <Select
                    name="frameworks"
                    label="Framework Skills (Multiple)"
                    multiple
                    searchable
                    clearable
                    value={frameworks}
                    onValueChange={setFrameworks}
                    options={[
                        { value: 'laravel', label: 'Laravel Framework' },
                        { value: 'react', label: 'React 19' },
                        { value: 'tailwind', label: 'Tailwind CSS' },
                        { value: 'typescript', label: 'TypeScript / Vite' },
                    ]}
                />
            </div>
        </FormTestCard>
    );
}

export function CheckboxCardsDemo() {
    const [addons, setAddons] = React.useState<string[]>(['ssl']);
    const toggleAddon = (k: string, checked: boolean) => {
        setAddons((prev) => (checked ? [...prev, k] : prev.filter((x) => x !== k)));
    };

    return (
        <div className="space-y-4 w-full max-w-2xl">
            <CheckboxGroup legend="Horizontal Notification Channels" orientation="horizontal">
                <Checkbox label="Email" defaultChecked />
                <Checkbox label="Slack" defaultChecked />
                <Checkbox label="Webhook" />
            </CheckboxGroup>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <Checkbox card label="Auto TLS Certificates" description="Provision ZeroSSL on custom domains" checked={addons.includes('ssl')} onCheckedChange={(c) => toggleAddon('ssl', c)} />
                <Checkbox card hideIndicator label="Dedicated Worker (Hidden Checkmark)" description="Minimal full-border highlight selection" checked={addons.includes('worker')} onCheckedChange={(c) => toggleAddon('worker', c)} />
            </div>
        </div>
    );
}

export function CheckboxValidationDemo() {
    return (
        <CheckboxGroup legend="Required Compliance Acknowledgements" error="Accept at least one compliance agreement.">
            <Checkbox label="GDPR Data Processing" info="EU tenants" />
            <Checkbox label="Locked Audit Archive" disabled defaultChecked />
        </CheckboxGroup>
    );
}

export function CheckboxFormTestDemo() {
    const toast = useVibeToast();
    const [read, setRead] = React.useState(true);
    const [write, setWrite] = React.useState(false);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="API Key Scopes"
            description="Capture multiple checkbox permissions."
            submitLabel="Update Scopes"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ read, write }, null, 2));
                toast.success('Updated API scopes.');
            }}
        >
            <CheckboxGroup legend="Token Scopes">
                <Checkbox label="Read Resources" checked={read} onCheckedChange={setRead} />
                <Checkbox label="Mutate State" checked={write} onCheckedChange={setWrite} />
            </CheckboxGroup>
        </FormTestCard>
    );
}

export function RadioCardsDemo() {
    const [plan, setPlan] = React.useState('pro');

    return (
        <div className="space-y-4 w-full max-w-2xl">
            <RadioGroup legend="Horizontal Preferences" orientation="horizontal" defaultValue="daily">
                <Radio value="realtime" label="Real-time" />
                <Radio value="daily" label="Daily Digest" />
                <Radio value="weekly" label="Weekly" />
            </RadioGroup>
            <RadioGroup legend="Selectable Plan Cards" value={plan} onValueChange={setPlan}>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <Radio card value="starter" label="Starter" description="Up to 3 team seats" />
                    <Radio card hideIndicator value="pro" label="Pro Scale (Hide Dot)" description="Unlimited SSR & analytics" />
                </div>
            </RadioGroup>
        </div>
    );
}

export function RadioValidationDemo() {
    return (
        <RadioGroup legend="Region Placement" error="Select a primary database region.">
            <Radio value="sin" label="Singapore (ap-southeast-1)" />
            <Radio value="fra" label="Frankfurt (Maintenance)" disabled />
        </RadioGroup>
    );
}

export function RadioFormTestDemo() {
    const toast = useVibeToast();
    const [tier, setTier] = React.useState('growth');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Plan Checkout"
            description="Submit selected RadioGroup tier."
            submitLabel="Confirm Plan"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ selected_tier: tier }, null, 2));
                toast.success(`Selected ${tier} plan.`);
            }}
        >
            <RadioGroup value={tier} onValueChange={setTier} legend="Billing Tier">
                <Radio value="starter" label="Starter ($19/mo)" />
                <Radio value="growth" label="Growth ($49/mo)" />
            </RadioGroup>
        </FormTestCard>
    );
}

export function SwitchPlacementDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            <Switch label="Right Label (Default)" labelPlacement="right" defaultChecked />
            <Switch label="Left Label Alignment" labelPlacement="left" defaultChecked />
            <Card className="w-full divide-y divide-border space-y-4">
                <Switch
                    labelPlacement="justify"
                    label="Push Notifications"
                    description="Receive browser alerts whenever a message arrives."
                    defaultChecked
                />
                <div className="pt-4">
                    <Switch
                        labelPlacement="justify"
                        variant="success"
                        label="Automatic Dark Theme"
                        description="Follow OS dark mode schedule automatically."
                    />
                </div>
            </Card>
        </div>
    );
}

export function SwitchThumbIconsDemo() {
    return (
        <div className="flex flex-col gap-4 w-full max-w-md">
            <Switch
                name="theme_mode_demo"
                size="lg"
                label="Dark Appearance"
                description="Use reduced-glare palette across all workspaces."
                defaultChecked
                thumbContent={
                    <svg className="text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.5} strokeLinecap="round" strokeLinejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                }
            />
            <Switch
                name="security_pin_demo"
                size="md"
                variant="success"
                label="Vault Lock"
                description="Require passkey confirmation on sensitive exports."
                defaultChecked
                thumbContent={
                    <svg className="text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.5} strokeLinecap="round" strokeLinejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                }
            />
        </div>
    );
}

export function SwitchStatesDemo() {
    return (
        <div className="flex flex-col gap-4 w-full max-w-md">
            <Switch disabled label="Disabled (Off)" description="Requires upgraded workspace plan." />
            <Switch disabled defaultChecked label="Disabled (On)" description="Locked on by organization policy." />
            <Switch label="Terms & Compliance Agreement" error="Please enable this toggle before continuing." description="Mandatory audit acknowledgment." />
        </div>
    );
}

export function SwitchFormTestDemo() {
    const toast = useVibeToast();
    const [audit, setAudit] = React.useState(true);
    const [beta, setBeta] = React.useState(false);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Workspace Feature Flags"
            description="Submits switch boolean toggles."
            submitLabel="Save Flags"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ audit_logging: audit, beta_ui: beta }, null, 2));
                toast.success('Feature flags saved.');
            }}
        >
            <Switch name="audit" label="Enable Audit Stream" labelPlacement="justify" checked={audit} onCheckedChange={setAudit} />
            <Switch name="beta" label="Opt-in UI Previews" labelPlacement="justify" checked={beta} onCheckedChange={setBeta} />
        </FormTestCard>
    );
}

export function SwitchGroupDemo() {
    return (
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full max-w-3xl">
            <SwitchGroup
                label="Notification Channels (checkAll)"
                description="Turn all active delivery channels ON or OFF together."
                checkAll
                checkAllLabel="Enable all channels"
                orientation="grid"
                columns={2}
                defaultValue={['email', 'push']}
            >
                <Switch value="email" label="Email" />
                <Switch value="push" label="Push" />
                <Switch value="sms" label="SMS Alerts" />
                <Switch value="webhook" label="Webhooks" />
            </SwitchGroup>

            <Card className="w-full">
                <SwitchGroup>
                    <div className="pb-3 border-b border-border">
                        <SwitchGroupAll
                            variant="success"
                            labelPlacement="justify"
                            label="Enable all security guards"
                            description="Toggle all optional safeguards in one action"
                        />
                    </div>
                    <div className="divide-y divide-border/70 *:py-3 [&>*:last-child]:pb-0">
                        <Switch labelPlacement="justify" label="Daily Session Audits" description="Alert on unfamiliar logins" defaultChecked />
                        <Switch labelPlacement="justify" label="API Token Creation" description="Notify when keys are created" />
                        <Switch labelPlacement="justify" label="Hardware 2FA (Locked)" description="Managed by organization" defaultChecked disabled />
                    </div>
                </SwitchGroup>
            </Card>
        </div>
    );
}

export function RangeStepsDemo() {
    const [cpu, setCpu] = React.useState<number | [number, number]>(60);

    return (
        <div className="w-full max-w-md">
            <Range
                label="CPU Throttle Limit"
                description="Moves strictly in 10% increments between min and max."
                min={0}
                max={100}
                step={10}
                minLabel="0%"
                maxLabel="100%"
                valueSuffix="%"
                value={cpu}
                onValueChange={setCpu}
            />
        </div>
    );
}

export function RangeMarksContinuousDemo() {
    const [ram, setRam] = React.useState<number | [number, number]>(3);

    return (
        <div className="w-full max-w-md">
            <Range
                label="Allocated Container RAM"
                description="Click landmarks or slide smoothly to pick intermediate sizes like 3 GB."
                min={1}
                max={8}
                step={1}
                marks={{ 2: '2 GB', 4: '4 GB', 6: '6 GB', 8: '8 GB' }}
                valueSuffix=" GB"
                value={ram}
                onValueChange={setRam}
                showValue
            />
        </div>
    );
}

export function RangeCheckpointsDemo() {
    const [tier, setTier] = React.useState<number | [number, number]>(20);

    return (
        <div className="w-full max-w-md">
            <Range
                label="Cloud Storage Tier"
                description="Snaps strictly to discrete provisioned plans (`strict`)."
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
                valueSuffix=" GB"
                value={tier}
                onValueChange={setTier}
                showValue
            />
        </div>
    );
}

export function RangeCheckpointsFlexibleDemo() {
    const [profile, setProfile] = React.useState<number | [number, number]>(2);

    return (
        <div className="w-full max-w-md">
            <Range
                label="Bandwidth Priority Profile"
                description="Use checkpoints as visual anchors while allowing fractional adjustments (`strict={false}`)."
                min={0}
                max={4}
                step={0.5}
                marks={['Eco', 'Light', 'Normal', 'High', 'Max']}
                strict={false}
                value={profile}
                onValueChange={setProfile}
                showValue
                variant="info"
            />
        </div>
    );
}

export function RangeAutoMarksDemo() {
    const [rating, setRating] = React.useState<number | [number, number]>(4);

    return (
        <div className="w-full max-w-md">
            <Range
                label="Customer Satisfaction Score"
                min={1}
                max={5}
                step={1}
                marks
                value={rating}
                onValueChange={setRating}
                showValue
                valueSuffix=" ★"
            />
        </div>
    );
}

export function RangeStatesDemo() {
    return (
        <div className="space-y-6 w-full max-w-md">
            <Range label="Telemetry Sensor" defaultValue={50} valueSuffix="%" info="Optimal operating range stays between 40% and 60%." />
            <Range label="Read-Only Baseline" defaultValue={73} readOnly valueSuffix=" GB" />
            <Range label="Locked Quota" defaultValue={25} disabled valueSuffix=" Mbps" />
            <Range label="Invalid Quota Range" defaultValue={85} valueSuffix="%" error="Allocation cannot exceed 80% in shared tier." />
        </div>
    );
}

export function RangeFormTestDemo() {
    const toast = useVibeToast();
    const [windowRange, setWindowRange] = React.useState<number | [number, number]>([25, 75]);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Concurrency Thresholds"
            description="Submit single or dual-thumb range tuple."
            submitLabel="Apply Filter"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ concurrency_range: windowRange }, null, 2));
                toast.success('Updated threshold filter.');
            }}
        >
            <Range name="concurrency" label="Target Utilization" valueSuffix="%" value={windowRange} onValueChange={setWindowRange} />
        </FormTestCard>
    );
}

export function DynamicFormCustomRenderDemo() {
    const [rules, setRules] = React.useState<DynamicFormItem[]>([
        { id: 'r-1', method: 'POST', path: '/api/webhooks/stripe' },
    ]);

    return (
        <DynamicForm
            className="w-full max-w-2xl"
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

export function DynamicFormControlsDemo() {
    return (
        <DynamicForm
            className="w-full max-w-xl"
            label="Rich Schema & Controls (min: 0, max: 3)"
            min={0}
            max={3}
            collapsible
            confirmDelete
            confirmDeleteTitle="Remove escalation channel?"
            dragHandle="visible"
            allowDuplicate
            allowReorder
            addText="Add Escalation Channel"
            emptyTitle="No Channels Configured"
            emptyDescription="Remove rows to see the built-in Empty state card."
            fields={[
                { name: 'email', label: 'Notification Email', type: 'email', placeholder: 'oncall@vibe.dev', required: true },
                {
                    name: 'channel',
                    label: 'Severity',
                    type: 'select',
                    defaultValue: 'critical',
                    options: [
                        { value: 'critical', label: 'Critical (P1)' },
                        { value: 'high', label: 'High (P2)' },
                    ],
                },
                { name: 'notes', label: 'Runbook Notes', type: 'textarea', rows: 2, colSpan: 2, placeholder: 'Escalation instructions...' },
                { name: 'active', label: 'Enabled on holidays', type: 'checkbox', defaultValue: true },
            ]}
            defaultItems={[]}
        />
    );
}

export function DynamicFormTestDemo() {
    const toast = useVibeToast();
    const [items, setItems] = React.useState<DynamicFormItem[]>([
        { id: 'h-1', header: 'Authorization', value: 'Bearer vibe_tok' },
    ]);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Webhook Custom Headers"
            description="Submits repeatable items array as JSON."
            submitLabel="Deploy Webhook"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ headers: items }, null, 2));
                toast.success(`Submitted ${items.length} header row(s).`);
            }}
        >
            <DynamicForm
                items={items}
                onItemsChange={setItems}
                fields={[
                    { name: 'header', label: 'Header Name' },
                    { name: 'value', label: 'Header Value' },
                ]}
            />
        </FormTestCard>
    );
}
