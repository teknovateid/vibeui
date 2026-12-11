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
    Textarea,
    VibeForm,
    normalizeInertiaError,
    useVibeToast,
    type ControlSize,
    type ControlVariant,
    type DateTimeMode,
    type DynamicFormFieldSchema,
    type DynamicFormItem,
    type DynamicFormVariant,
    type InputFileVariant,
    type InputQuantityLayout,
    type InputSize,
    type InputVariant,
    type VibeSelectOption,
} from '../index';

const INPUT_VARIANTS: InputVariant[] = ['default', 'primary', 'outline', 'filled', 'flush', 'ghost'];
const INPUT_SIZES: InputSize[] = ['xs', 'sm', 'md', 'lg', 'xl'];
const CONTROL_VARIANTS: ControlVariant[] = ['primary', 'secondary', 'success', 'warning', 'danger', 'info'];
const CONTROL_SIZES: ControlSize[] = ['xs', 'sm', 'md', 'lg', 'xl'];

export function InputOverviewDemo() {
    const [url, setUrl] = React.useState('api.teknovate.id');
    const [secret, setSecret] = React.useState('axum-vibe-2026');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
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
                description="Built-in accessible visibility toggle."
            />
            <Input label="Validation State" defaultValue="invalid" error="Subdomain already reserved." />
            <Input label="Read-only Token" value="tok_live_readonly" disabled />
        </div>
    );
}

export function InputVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <Input key={v} variant={v} label={`variant="${v}"`} placeholder={`Type in ${v}...`} />
            ))}
        </div>
    );
}

export function InputSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <Input key={sz} size={sz} label={`size="${sz}"`} placeholder={`Field height ${sz}`} />
            ))}
        </div>
    );
}

export function InputOtpOverviewDemo() {
    const [code, setCode] = React.useState('482910');

    return (
        <div className="space-y-3 w-full max-w-md">
            <InputOtp
                label="6-Digit Verification Code"
                length={6}
                separator="–"
                separatorAt={3}
                useWebOtp
                value={code}
                onValueChange={setCode}
                description={`Current OTP: ${code || '(empty)'}`}
            />
            <InputOtp label="Masked PIN" length={4} mask defaultValue="1945" />
        </div>
    );
}

export function InputOtpVariantsDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            {(['default', 'primary', 'outline', 'filled'] as const).map((v) => (
                <InputOtp key={v} variant={v} length={4} label={`variant="${v}"`} defaultValue="12" />
            ))}
        </div>
    );
}

export function InputOtpSizesDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputOtp key={sz} size={sz} length={4} label={`size="${sz}"`} defaultValue="2048" />
            ))}
        </div>
    );
}

export function InputCurrencyOverviewDemo() {
    const [amount, setAmount] = React.useState<number | null>(1250000);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputCurrency
                label="Rupiah Budget"
                prefix="Rp"
                defaultValue={1250000}
                onValueChange={(_, numeric) => setAmount(numeric)}
                description={`Parsed numeric value: ${amount ?? 0}`}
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

export function InputCurrencyVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <InputCurrency key={v} variant={v} label={`variant="${v}"`} defaultValue={50000} />
            ))}
        </div>
    );
}

export function InputCurrencySizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputCurrency key={sz} size={sz} label={`size="${sz}"`} defaultValue={100000} />
            ))}
        </div>
    );
}

export function InputNumberOverviewDemo() {
    const [workers, setWorkers] = React.useState<number | null>(8);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputNumber
                label="Tokio Worker Threads"
                min={1}
                max={64}
                step={2}
                clamp
                stepper
                value={workers}
                onValueChange={setWorkers}
                description="Arrow Up/Down or stepper controls clamp within 1–64."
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

export function InputNumberVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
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
    const [phone, setPhone] = React.useState('+62 812-3456-7890');
    const [country, setCountry] = React.useState('ID');

    return (
        <div className="w-full max-w-md space-y-2">
            <InputPhone
                label="WhatsApp / Contact Number"
                country={country}
                onCountryChange={setCountry}
                value={phone}
                onValueChange={(formatted) => setPhone(formatted)}
                description={`Country: ${country} · Formatted: ${phone}`}
            />
        </div>
    );
}

export function InputPhoneVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <InputPhone key={v} variant={v} label={`variant="${v}"`} defaultValue="8123456789" />
            ))}
        </div>
    );
}

export function InputPhoneSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputPhone key={sz} size={sz} label={`size="${sz}"`} defaultValue="8123456789" />
            ))}
        </div>
    );
}

export function InputQuantityOverviewDemo() {
    const [qty, setQty] = React.useState(3);

    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full max-w-2xl">
            <InputQuantity label="Split Layout" layout="split" unit="seats" min={1} max={20} value={qty} onValueChange={setQty} />
            <InputQuantity label="Grouped Layout" layout="grouped" min={0} allowZero defaultValue={2} />
            <InputQuantity label="Stacked Layout" layout="stacked" min={1} defaultValue={5} />
        </div>
    );
}

export function InputQuantityVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {(['default', 'primary', 'outline', 'filled', 'ghost'] as const).map((v) => (
                <InputQuantity key={v} variant={v} label={`variant="${v}"`} defaultValue={2} />
            ))}
        </div>
    );
}

export function InputQuantitySizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-sm">
            {INPUT_SIZES.map((sz) => (
                <InputQuantity key={sz} size={sz} label={`size="${sz}"`} defaultValue={4} />
            ))}
        </div>
    );
}

export function InputGenerateOverviewDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputGenerate
                label="API Client Secret"
                generator="random"
                prefix="sk_vibe_"
                length={16}
                copyable
                description="Random cryptographic token with prefix & copy action."
            />
            <InputGenerate
                label="UUID v4 Resource Key"
                generator="uuid"
                uppercase={false}
                copyable
                description="Instant standards-compliant UUID generator."
            />
            <InputGenerate
                label="Structured Coupon Pattern"
                generator="pattern"
                pattern="VIBE-@#@#-####"
                description="Custom character pattern (@ = alpha, # = digit, * = alphanumeric)."
            />
            <InputGenerate
                label="Workspace Slug"
                generator="slug"
                description="Human-readable memorable slug preset."
            />
        </div>
    );
}

export function InputGenerateVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <InputGenerate key={v} variant={v} label={`variant="${v}"`} defaultValue="vibe-key-2026" />
            ))}
        </div>
    );
}

export function InputGenerateSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputGenerate key={sz} size={sz} label={`size="${sz}"`} defaultValue={`key-${sz}-01`} />
            ))}
        </div>
    );
}

export function InputMultipleOverviewDemo() {
    const [tags, setTags] = React.useState(['axum', 'inertia-v3', 'react-19']);

    return (
        <div className="w-full max-w-lg space-y-2">
            <InputMultiple
                label="Allowed CORS Origins / Tags"
                value={tags}
                onValueChange={setTags}
                maxItems={6}
                placeholder="Type keyword & press Enter or comma..."
                description="Supports delimiter keys, paste splitting, Backspace removal, and maxItems limit."
            />
            <div className="flex flex-wrap gap-1.5">
                <Badge variant="outline" size="xs" className="font-mono">Count: {tags.length}/6</Badge>
            </div>
        </div>
    );
}

export function InputMultipleVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <InputMultiple key={v} variant={v} label={`variant="${v}"`} defaultValue={['rust', 'tsx']} />
            ))}
        </div>
    );
}

export function InputMultipleSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-lg">
            {INPUT_SIZES.map((sz) => (
                <InputMultiple key={sz} size={sz} label={`size="${sz}"`} defaultValue={[sz, 'vibeui']} />
            ))}
        </div>
    );
}

export function InputFileOverviewDemo() {
    const [count, setCount] = React.useState(0);

    return (
        <div className="w-full max-w-xl space-y-3">
            <InputFile
                variant="dropzone"
                label="Upload Release Assets"
                accept="image/*,.pdf"
                multiple
                maxFiles={4}
                preview
                onFilesChange={(files) => setCount(files.length)}
                description={`Drag & drop files or click to browse · Selected: ${count}`}
            />
        </div>
    );
}

export function InputFileVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile variant="default" label="variant=&quot;default&quot;" />
            <InputFile variant="dropzone" label="variant=&quot;dropzone&quot;" />
            <InputFile variant="avatar" label="variant=&quot;avatar&quot;" />
            <InputFile variant="logo" label="variant=&quot;logo&quot;" aspectRatio="horizontal" />
        </div>
    );
}

export function InputFileSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <InputFile key={sz} variant="default" size={sz} label={`size="${sz}"`} />
            ))}
        </div>
    );
}

export function TextareaOverviewDemo() {
    const [bio, setBio] = React.useState('Building reactive Inertia v3 interfaces powered by Rust + Axum.');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Textarea
                label="Release Notes (Auto-Resize)"
                autoResize
                showCount
                maxLength={180}
                value={bio}
                onChange={(e) => setBio(e.currentTarget.value)}
                description="Uses CSS field-sizing: content with live character counter."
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

export function TextareaVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <Textarea key={v} variant={v} rows={2} label={`variant="${v}"`} placeholder={`${v} textarea...`} />
            ))}
        </div>
    );
}

export function TextareaSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <Textarea key={sz} size={sz} rows={2} label={`size="${sz}"`} placeholder={`Textarea size ${sz}`} />
            ))}
        </div>
    );
}

const RUNTIME_OPTIONS: VibeSelectOption[] = [
    { value: 'rust-axum', label: 'Laravel Rust + Axum', description: 'Zero-GC backend with Tera shell' },
    { value: 'vite-plus', label: 'Vite Plus (vp dev)', description: 'Fast React 19 bundler & typechecker' },
    { value: 'inertia-v3', label: 'Inertia v3 Protocol', description: 'Shared props & validation binding' },
    { value: 'tailwind-v4', label: 'Tailwind CSS v4', description: 'OKLCH design tokens & layers' },
];

export function SelectOverviewDemo() {
    const [single, setSingle] = React.useState<string>('rust-axum');
    const [multi, setMulti] = React.useState<string[]>(['rust-axum', 'inertia-v3']);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Select
                label="Target Runtime (Searchable)"
                searchable
                clearable
                options={RUNTIME_OPTIONS}
                value={single}
                onValueChange={(v) => setSingle(String(v ?? ''))}
                description="Arrow keys, Enter, and Escape work out of the box."
            />
            <Select
                label="Supported Packages (Multiple)"
                searchable
                multiple
                clearable
                options={RUNTIME_OPTIONS}
                value={multi}
                onValueChange={(v) => setMulti(Array.isArray(v) ? v : [])}
                description="Removable tag pills in trigger bar."
            />
        </div>
    );
}

export function SelectVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <Select key={v} variant={v} label={`variant="${v}"`} options={RUNTIME_OPTIONS} defaultValue="rust-axum" />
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
    const [items, setItems] = React.useState<string[]>(['api']);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
            <CheckboxGroup
                legend="Capabilities (Check All + Indeterminate)"
                checkAll
                checkAllLabel="Select all modules"
                value={items}
                onValueChange={setItems}
            >
                <Checkbox
                    value="api"
                    label="Axum REST Endpoints"
                    description="Serve typed JSON & OpenAPI schemas"
                />
                <Checkbox
                    value="ssr"
                    label="React Server Rendering"
                />
                <Checkbox
                    value="audit"
                    label="Immutable Audit Policy"
                    disabled
                    defaultChecked
                />
            </CheckboxGroup>
            <div className="space-y-2.5">
                <Checkbox card label="Card Checkbox — Audit Logs" description="Retain immutable 90-day event history." defaultChecked />
                <Checkbox card label="Card Checkbox — Auto Scale" description="Scale Rust pods automatically under burst load." />
            </div>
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
    const [plan, setPlan] = React.useState('pro');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
            <RadioGroup legend="Release Channel (Horizontal)" orientation="horizontal" defaultValue="stable">
                <Radio value="stable" label="Stable" />
                <Radio value="canary" label="Canary" />
                <Radio value="nightly" label="Nightly" />
            </RadioGroup>
            <RadioGroup legend="Deployment Tier (Card)" value={plan} onValueChange={setPlan}>
                <Radio card value="starter" label="Starter Node" description="1 vCPU · 1GB RAM · Free preview" />
                <Radio card value="pro" label="Production Cluster" description="8 vCPU · High-availability failover" />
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
    const [maintenance, setMaintenance] = React.useState(false);

    return (
        <div className="space-y-4 w-full max-w-md">
            <Switch
                label="Zero-Downtime Maintenance Mode"
                description="Serves cached Edge HTML while database migrations run."
                checked={maintenance}
                onCheckedChange={setMaintenance}
            />
            <Switch label="Left Label Placement" labelPlacement="left" defaultChecked />
            <Switch label="Justified Full Row Control" labelPlacement="justify" defaultChecked />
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
    const [volume, setVolume] = React.useState<number | [number, number]>(65);
    const [budget, setBudget] = React.useState<number | [number, number]>([25, 80]);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
            <Range
                label="Target CPU Utilization"
                min={0}
                max={100}
                step={5}
                value={volume}
                onValueChange={setVolume}
                showValue
                valueSuffix="%"
                marks={['0%', '25%', '50%', '75%', '100%']}
            />
            <Range
                label="Dual-Thumb Price Filter"
                min={10}
                max={200}
                step={5}
                value={budget}
                onValueChange={setBudget}
                showValue
                valuePrefix="$"
            />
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

export function DateTimeOverviewDemo() {
    const [val, setVal] = React.useState<string | string[]>('2026-12-09');

    return (
        <div className="w-full max-w-sm">
            <DateTime
                type="single"
                label="Release Window"
                presets
                clearable
                value={val}
                onValueChange={setVal}
                description="Works natively as controlled value/onValueChange or uncontrolled Inertia input."
            />
        </div>
    );
}

const DATE_MODE_DEFAULTS: Record<DateTimeMode, { label: string; initial: string | string[]; presets?: boolean }> = {
    single: { label: 'Single Date (type="single")', initial: '2026-12-09', presets: true },
    datetime: { label: 'Date & Time (type="datetime")', initial: '2026-12-09 14:30' },
    range: { label: 'Date Range (type="range")', initial: ['2026-12-09', '2026-12-16'], presets: true },
    'datetime-range': { label: 'DateTime Range (type="datetime-range")', initial: ['2026-12-09 09:00', '2026-12-12 17:00'], presets: true },
    multiple: { label: 'Multiple Dates (type="multiple")', initial: ['2026-12-09', '2026-12-12'] },
    time: { label: 'Time Picker (type="time")', initial: '14:30' },
    'time-range': { label: 'Time Range (type="time-range")', initial: ['09:00', '17:00'] },
    month: { label: 'Month Picker (type="month")', initial: '2026-12' },
};

export function DateTimeModeDemo({ mode }: { mode: DateTimeMode }) {
    const cfg = DATE_MODE_DEFAULTS[mode];
    const [val, setVal] = React.useState<string | string[]>(cfg.initial);

    return (
        <div className="w-full max-w-sm">
            <DateTime
                type={mode}
                label={cfg.label}
                presets={cfg.presets}
                clearable
                value={val}
                onValueChange={setVal}
            />
        </div>
    );
}

export function DateTimeVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 w-full max-w-3xl">
            {INPUT_VARIANTS.map((v) => (
                <DateTime key={v} variant={v} label={`variant="${v}"`} defaultValue="2026-12-09" />
            ))}
        </div>
    );
}

export function DateTimeSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <DateTime key={sz} size={sz} label={`size="${sz}"`} defaultValue="2026-12-09" />
            ))}
        </div>
    );
}

const DYNAMIC_SCHEMA: DynamicFormFieldSchema[] = [
    { name: 'key', label: 'Env Key', placeholder: 'RUST_LOG' },
    { name: 'value', label: 'Env Value', placeholder: 'info,axum=debug' },
];

export function DynamicFormOverviewDemo() {
    return (
        <DynamicForm
            className="w-full max-w-2xl"
            label="Environment Variables"
            description="Add, duplicate, reorder, or remove configuration rows dynamically."
            fields={DYNAMIC_SCHEMA}
            defaultItems={[
                { id: 'row-1', key: 'APP_ENV', value: 'production' },
                { id: 'row-2', key: 'INERTIA_SSR', value: 'true' },
            ]}
            min={1}
            max={6}
            allowReorder
            allowDuplicate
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
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Input label="Leading Icon" leadingIcon={SearchSvg} placeholder="Search invoices..." />
            <Input label="Trailing Icon" trailingIcon={MailSvg} placeholder="you@teknovate.id" />
            <Input label="Domain Affix" prefix="https://" suffix=".vibeui.dev" defaultValue="acme" />
            <Input type="password" label="Viewable Password" viewable defaultValue="rust-inertia-2026" />
        </div>
    );
}

export function InputPillDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5 w-full max-w-3xl">
            <Input className="rounded-full" variant="default" label="Default Pill" placeholder="Search..." />
            <Input className="rounded-full" variant="filled" label="Filled Pill" placeholder="Rounded filter..." />
            <Input className="rounded-full" variant="outline" label="Outline Pill" prefix="@" defaultValue="teknovate" />
        </div>
    );
}

export function InputHelpersDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Input
                label="Workspace Slug"
                required
                description="Used in public API paths and tenant webhooks."
                placeholder="acme-cloud"
            />
            <Input
                label="Webhook Callback"
                info="Optional HMAC-SHA256 header"
                description="Must respond within 3,000ms with HTTP 2xx."
                placeholder="https://api.example.com/hooks"
            />
        </div>
    );
}

export function InputValidationDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5 w-full max-w-3xl">
            <Input variant="default" label="Default Error" defaultValue="root" error="Reserved username." />
            <Input variant="filled" label="Filled Error" defaultValue="http://bad" error="HTTPS is required." />
            <Input variant="flush" label="Boolean Invalid" defaultValue="invalid" error />
        </div>
    );
}

export function InputStatesDemo() {
    const [mirror, setMirror] = React.useState('Vibe UI React');

    return (
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3.5 w-full max-w-3xl">
            <Input label="Disabled Field" defaultValue="locked-tenant" disabled />
            <Input label="Read-Only Field" value="prod_eu_central_01" readOnly />
            <Input
                label={`Controlled (${mirror.length} chars)`}
                value={mirror}
                onChange={(e) => setMirror(e.currentTarget.value)}
            />
        </div>
    );
}

export function InputInertiaDemo() {
    const [email, setEmail] = React.useState('team@teknovate.id');
    const [errors, setErrors] = React.useState<Record<string, string | string[]>>({
        email: ['This email is already taken on backend.'],
    });

    return (
        <div className="w-full max-w-md space-y-3">
            <Input
                name="email"
                type="email"
                label="Work Email"
                value={email}
                onChange={(e) => setEmail(e.currentTarget.value)}
                error={normalizeInertiaError(errors, 'email')}
            />
            <div className="flex gap-2">
                <Button size="xs" variant="secondary" onClick={() => setErrors({})}>
                    Clear Errors
                </Button>
                <Button
                    size="xs"
                    variant="secondary"
                    onClick={() => setErrors({ email: ['422 Unprocessable Entity from Axum.'] })}
                >
                    Trigger 422 Error
                </Button>
            </div>
        </div>
    );
}

export function InputFormTestDemo() {
    const toast = useVibeToast();
    const [name, setName] = React.useState('Fahril Dev');
    const [email, setEmail] = React.useState('fahril@teknovate.id');
    const [website, setWebsite] = React.useState('vibeui.dev');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Account Profile Submission"
            description="Submits multiple bound <Input> controls inside <VibeForm>."
            submitLabel="Save Account"
            payload={payload}
            onSubmitPayload={() => {
                const json = JSON.stringify({ name, email, website: `https://${website}` }, null, 2);
                setPayload(json);
                toast.success('Account payload captured cleanly.');
            }}
        >
            <Input name="name" label="Full Name" required value={name} onChange={(e) => setName(e.currentTarget.value)} />
            <Input name="email" type="email" label="Email Address" value={email} onChange={(e) => setEmail(e.currentTarget.value)} />
            <Input name="website" label="Domain" prefix="https://" value={website} onChange={(e) => setWebsite(e.currentTarget.value)} />
        </FormTestCard>
    );
}

export function InputOtpModesDemo() {
    const [verified, setVerified] = React.useState<string>('Pending');

    return (
        <div className="space-y-4 w-full max-w-md">
            <InputOtp
                label="Alphanumeric License Token"
                length={6}
                alphanumeric
                separator="-"
                separatorAt={3}
                defaultValue="VB92KX"
                onComplete={(val) => setVerified(`Completed: ${val}`)}
                description={verified}
            />
            <InputOtp label="Masked Security PIN" length={4} mask defaultValue="2026" />
        </div>
    );
}

export function InputOtpStatesDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            <InputOtp label="Invalid Code" length={4} defaultValue="12" error="OTP code expired. Request a new one." />
            <InputOtp label="Disabled Slots" length={4} defaultValue="9090" disabled />
        </div>
    );
}

export function InputOtpFormTestDemo() {
    const toast = useVibeToast();
    const [otp, setOtp] = React.useState('482910');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="2FA Challenge Verification"
            description="Verify segmented 6-digit OTP payload."
            submitLabel="Verify Code"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ otp }, null, 2));
                toast.success(`Verified OTP ${otp}`);
            }}
        >
            <InputOtp name="otp" label="Authenticator Code" length={6} separator="–" separatorAt={3} value={otp} onValueChange={setOtp} />
        </FormTestCard>
    );
}

export function InputCurrencyFormatsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputCurrency label="IDR Rupiah" prefix="Rp" thousandSeparator="." decimalSeparator="," precision={0} defaultValue={2500000} />
            <InputCurrency label="US Dollar" prefix="$" thousandSeparator="," decimalSeparator="." precision={2} defaultValue={1499.95} />
            <InputCurrency label="Euro Net" prefix="€" thousandSeparator="." decimalSeparator="," precision={2} allowNegative defaultValue={-420.5} />
            <InputCurrency label="Tax Credit (Required)" prefix="Rp" required error="Amount cannot be zero." defaultValue={0} />
        </div>
    );
}

export function InputCurrencyCallbackDemo() {
    const [raw, setRaw] = React.useState('1500000.50');
    const [numeric, setNumeric] = React.useState<number | null>(1500000.5);

    return (
        <div className="w-full max-w-md space-y-3">
            <InputCurrency
                label="Settlement Amount"
                prefix="$"
                thousandSeparator=","
                decimalSeparator="."
                precision={2}
                defaultValue={1500000.5}
                onValueChange={(nextRaw, nextNum) => {
                    setRaw(nextRaw);
                    setNumeric(nextNum);
                }}
            />
            <div className="rounded-lg border border-border bg-muted/30 p-3 text-xs font-mono space-y-1">
                <div>raw string: &quot;{raw}&quot;</div>
                <div>numeric JS float: {String(numeric)}</div>
            </div>
        </div>
    );
}

export function InputCurrencyFormTestDemo() {
    const toast = useVibeToast();
    const [budget, setBudget] = React.useState<number | null>(4500000);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Invoice Line Settlement"
            description="Submits unformatted numeric value to Axum JSON handler."
            submitLabel="Create Invoice"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ total_idr: budget }, null, 2));
                toast.success('Submitted raw currency float.');
            }}
        >
            <InputCurrency
                name="budget"
                label="Monthly Cap"
                prefix="Rp"
                defaultValue={4500000}
                onValueChange={(_raw, num) => setBudget(num)}
            />
        </FormTestCard>
    );
}

export function InputNumberPrecisionDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputNumber label="Decimal Rate" precision={2} decimalSeparator="." thousandSeparator="," step={0.25} suffix="%" defaultValue={12.5} stepper />
            <InputNumber label="Negative Offset" allowNegative min={-100} max={100} defaultValue={-15} stepper />
            <InputNumber label="Package Weight" suffix="kg" precision={1} decimalSeparator="." defaultValue={24.5} />
            <InputNumber label="Invalid Count" error="Exceeds regional limit." defaultValue={999} />
        </div>
    );
}

export function InputNumberBoundsDemo() {
    const [val, setVal] = React.useState<number | null>(25);

    return (
        <div className="w-full max-w-md space-y-2">
            <InputNumber
                label="Worker Pool Threads (min: 2, max: 64, clamp)"
                min={2}
                max={64}
                step={2}
                clamp
                stepper
                keyboard
                value={val}
                onValueChange={setVal}
                description="Press ArrowUp / ArrowDown or edit manually — values clamp automatically."
            />
            <Badge variant="outline" className="font-mono">Current: {String(val)}</Badge>
        </div>
    );
}

export function InputNumberFormTestDemo() {
    const toast = useVibeToast();
    const [replicas, setReplicas] = React.useState<number | null>(3);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Cluster Scaling Limits"
            description="Submit clamped integer bounds."
            submitLabel="Apply Scaling"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ replicas }, null, 2));
                toast.success('Updated replica count.');
            }}
        >
            <InputNumber name="replicas" label="Replicas" min={1} max={16} stepper clamp value={replicas} onValueChange={setReplicas} />
        </FormTestCard>
    );
}

export function InputPhoneCountriesDemo() {
    const [country, setCountry] = React.useState('SG');

    return (
        <div className="w-full max-w-md space-y-3">
            <div className="flex flex-wrap gap-1.5">
                {(['ID', 'US', 'SG', 'MY', 'GB', 'JP'] as const).map((c) => (
                    <Button key={c} size="xs" variant={country === c ? 'primary' : 'secondary'} onClick={() => setCountry(c)}>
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
    );
}

export function InputPhoneCleanDemo() {
    const [formatted, setFormatted] = React.useState('812-3456-7890');
    const [digits, setDigits] = React.useState('81234567890');

    return (
        <div className="w-full max-w-md space-y-3">
            <InputPhone
                label="Phone Output Inspection"
                clean
                defaultValue="81234567890"
                onValueChange={(fmt, raw) => {
                    setFormatted(fmt);
                    setDigits(raw);
                }}
            />
            <div className="rounded-lg border border-border bg-muted/30 p-3 text-xs font-mono space-y-1">
                <div>formatted: &quot;{formatted}&quot;</div>
                <div>rawDigits: &quot;{digits}&quot;</div>
            </div>
        </div>
    );
}

export function InputPhoneFormTestDemo() {
    const toast = useVibeToast();
    const [phone, setPhone] = React.useState('6281234567890');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Contact Verification"
            description="Submits normalized dial digits alongside country selection."
            submitLabel="Send SMS Code"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ phone }, null, 2));
                toast.success('Verification SMS dispatched.');
            }}
        >
            <InputPhone name="phone" label="Mobile Number" country="ID" defaultValue="81234567890" onValueChange={(_f, raw) => setPhone(raw)} />
        </FormTestCard>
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

export function InputQuantityBoundsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-xl">
            <InputQuantity label="Step by 5 (min 0, allowZero)" min={0} max={50} step={5} allowZero defaultValue={0} />
            <InputQuantity label="Error State" error="Stock exhausted in warehouse." defaultValue={12} />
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
            <InputGenerate label="UUID v4" generator="uuid" defaultValue="550e8400-e29b-41d4-a716-446655440000" />
            <InputGenerate label="License Pattern" generator="pattern" pattern="VIBE-@#@#-####" uppercase defaultValue="VIBE-K9P2-4081" />
            <InputGenerate label="Hex API Token" generator="random" charset="hex" length={16} chunk={4} separator="-" defaultValue="a4f9-91c2-0e4b-77aa" />
            <InputGenerate label="URL Slug" generator="slug" defaultValue="vibe-rust-release" />
        </div>
    );
}

export function InputGenerateAffixesDemo() {
    const [generatedCount, setGeneratedCount] = React.useState(0);

    return (
        <div className="w-full max-w-lg space-y-2">
            <InputGenerate
                label="Secret Signing Key"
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
            <InputMultiple
                label="Custom Delimiters (Enter, comma, semicolon)"
                delimiters={['Enter', ',', ';']}
                separator=";"
                defaultValue={['alpha@vibe.test', 'beta@vibe.test']}
                description="Paste comma-separated emails or type ';' to commit pills."
            />
        </div>
    );
}

export function InputMultipleLimitsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputMultiple label="Max 3 Tags (No Duplicates)" maxItems={3} allowDuplicates={false} defaultValue={['rust', 'react', 'vibeui']} />
            <InputMultiple label="Invalid Domain Tags" error="Remove wildcard * origin before saving." defaultValue={['https://*', 'https://app.vibe.dev']} />
        </div>
    );
}

export function InputMultipleFormTestDemo() {
    const toast = useVibeToast();
    const [origins, setOrigins] = React.useState(['https://vibeui.dev', 'http://localhost:5173']);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="CORS Allowlist Config"
            description="Submit tag arrays cleanly."
            submitLabel="Save Origins"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ allowed_origins: origins }, null, 2));
                toast.success('Saved CORS allowlist.');
            }}
        >
            <InputMultiple name="origins" label="Allowed Origins" value={origins} onValueChange={setOrigins} />
        </FormTestCard>
    );
}

export function InputFileVariantDemo({ variant }: { variant: InputFileVariant }) {
    return (
        <div className="w-full max-w-md">
            <InputFile
                variant={variant}
                aspectRatio={variant === 'logo' ? 'horizontal' : 'auto'}
                label={`variant="${variant}"`}
                accept={variant === 'avatar' || variant === 'logo' ? 'image/*' : undefined}
                description={`Native ${variant} upload interface.`}
            />
        </div>
    );
}

export function InputFileMultiDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <InputFile
                variant="logo"
                aspectRatio="video"
                label="Cover Video Poster (16:9)"
                existingUrl="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&q=80"
                description="Pass existingUrl to pre-populate edit forms."
            />
            <InputFile
                variant="dropzone"
                label="Multi-file Attachments (max 2MB)"
                multiple
                maxFiles={3}
                maxSize={2}
                error="One file exceeds maximum quota."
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

export function TextareaHelpersDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Textarea label="Required Summary" required info="Visible on public changelog" placeholder="Write summary..." />
            <Textarea label="Validation Error" defaultValue="Too short" error="Minimum 20 characters required." />
            <Textarea label="Read-only Policy" readOnly defaultValue="Read-only legal disclaimer text." />
            <Textarea label="Disabled Textarea" disabled placeholder="Disabled state" />
        </div>
    );
}

export function TextareaFormTestDemo() {
    const toast = useVibeToast();
    const [notes, setNotes] = React.useState('Investigating latency spike on us-east edge worker.');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Support Incident Report"
            description="Auto-resize + live character count form."
            submitLabel="Submit Incident"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ notes, length: notes.length }, null, 2));
                toast.success('Incident notes captured.');
            }}
        >
            <Textarea name="notes" label="Incident Description" autoResize showCount maxLength={240} value={notes} onChange={(e) => setNotes(e.currentTarget.value)} />
        </FormTestCard>
    );
}

const GROUPED_SELECT_OPTIONS: VibeSelectOption[] = [
    { value: 'axum', label: 'Axum Web', description: 'Async Rust HTTP router', group: 'Backend' },
    { value: 'sqlx', label: 'SQLx Postgres', description: 'Compile-time checked queries', group: 'Backend' },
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
    const [val, setVal] = React.useState<string | string[]>('axum');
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
                <SelectGroup label="Backend">
                    <SelectOption value="axum" description="Async Rust HTTP router">Axum Web</SelectOption>
                    <SelectOption value="laravel" description="The PHP Framework for Web Artisans">Laravel</SelectOption>
                    <SelectOption value="sqlx" description="Compile-time checked queries">SQLx Postgres</SelectOption>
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
                    { value: 'rust', label: 'Rust' },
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
                        { value: 'rust', label: 'Rust / Axum' },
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
            <Switch label="Justified Full-Width Row" description="Ideal for mobile preference lists." labelPlacement="justify" defaultChecked />
        </div>
    );
}

export function SwitchThumbStatesDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            <Switch label="Custom Thumb Badge" thumbContent={<span className="text-[8px] font-bold">ON</span>} defaultChecked />
            <Switch label="Compliance Lock Required" error="Must enable hardware 2FA." />
            <Switch label="Disabled Toggle" disabled defaultChecked />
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
                    <div className="divide-y divide-border/70 [&>*]:py-3 [&>*:last-child]:pb-0">
                        <Switch labelPlacement="justify" label="Daily Session Audits" description="Alert on unfamiliar logins" defaultChecked />
                        <Switch labelPlacement="justify" label="API Token Creation" description="Notify when keys are created" />
                        <Switch labelPlacement="justify" label="Hardware 2FA (Locked)" description="Managed by organization" defaultChecked disabled />
                    </div>
                </SwitchGroup>
            </Card>
        </div>
    );
}

export function RangeMarksAffixesDemo() {
    const [v1, setV1] = React.useState<number | [number, number]>(60);
    const [v2, setV2] = React.useState<number | [number, number]>([200, 800]);

    return (
        <div className="space-y-6 w-full max-w-lg">
            <Range
                label="CPU Throttle Limit"
                min={0}
                max={100}
                step={25}
                valueSuffix="%"
                marks={['0%', '25%', '50%', '75%', '100%']}
                strict
                value={v1}
                onValueChange={setV1}
            />
            <Range
                label="Monthly Price Window"
                min={100}
                max={1000}
                step={50}
                valuePrefix="$"
                marks
                value={v2}
                onValueChange={setV2}
            />
        </div>
    );
}

export function RangeStatesDemo() {
    return (
        <div className="space-y-4 w-full max-w-md">
            <Range label="Invalid Quota Range" defaultValue={95} error="Allocation cannot exceed 90% in shared tier." />
            <Range label="Locked Quota" defaultValue={50} disabled />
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

export function DateTimeFeaturesDemo() {
    return (
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full max-w-3xl">
            <DateTime
                label="Quick Presets & Bounds"
                type="single"
                presets
                clearable
                minDate="2026-01-01"
                maxDate="2026-12-31"
                defaultValue="2026-12-09"
                description="Pick Today, Tomorrow, or clamp within 2026."
            />
            <DateTime
                label="Inline Embedded Calendar"
                type="single"
                inline
                defaultValue="2026-12-15"
            />
        </div>
    );
}

export function DateTimeFormTestDemo() {
    const toast = useVibeToast();
    const [deployDate, setDeployDate] = React.useState<string | string[]>('2026-12-20 09:00');
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <FormTestCard
            title="Schedule Maintenance Window"
            description="Submits ISO date/datetime value cleanly."
            submitLabel="Schedule Window"
            payload={payload}
            onSubmitPayload={() => {
                setPayload(JSON.stringify({ deploy_at: deployDate }, null, 2));
                toast.success('Scheduled deployment window.');
            }}
        >
            <DateTime name="deploy_at" label="Target Release Time" type="datetime" time24 clearable value={deployDate} onValueChange={setDeployDate} />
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
            label="Collapsible Contacts (min: 0, max: 3)"
            min={0}
            max={3}
            collapsible
            allowDuplicate
            allowReorder
            addText="Add Emergency Contact"
            emptyTitle="No Contacts Yet"
            emptyDescription="Remove rows to see the built-in Empty state card."
            fields={[{ name: 'email', label: 'Notification Email', type: 'email', placeholder: 'oncall@vibe.dev' }]}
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
