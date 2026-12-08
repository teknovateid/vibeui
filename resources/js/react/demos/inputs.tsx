import * as React from 'react';
import {
    Badge,
    Button,
    Checkbox,
    CheckboxGroup,
    DateTime,
    DynamicForm,
    Editable,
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
    Switch,
    Textarea,
    type ControlSize,
    type ControlVariant,
    type DateTimeMode,
    type DynamicFormFieldSchema,
    type DynamicFormVariant,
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
                pattern="VIBE-XXXX-9999"
                description="Custom character pattern (X = alpha, 9 = digit)."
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
    const [allChecked, setAllChecked] = React.useState(false);
    const [items, setItems] = React.useState({ api: true, ssr: false });
    const indeterminate = (items.api && !items.ssr) || (!items.api && items.ssr);

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
            <CheckboxGroup legend="Capabilities (Indeterminate + Group)">
                <Checkbox
                    label="Select all modules"
                    checked={items.api && items.ssr ? true : allChecked}
                    indeterminate={indeterminate}
                    onCheckedChange={(checked) => {
                        setAllChecked(checked);
                        setItems({ api: checked, ssr: checked });
                    }}
                />
                <div className="pl-5 space-y-2">
                    <Checkbox
                        label="Axum REST Endpoints"
                        description="Serve typed JSON & OpenAPI schemas"
                        checked={items.api}
                        onCheckedChange={(checked) => setItems((s) => ({ ...s, api: checked }))}
                    />
                    <Checkbox
                        label="React Server Rendering"
                        checked={items.ssr}
                        onCheckedChange={(checked) => setItems((s) => ({ ...s, ssr: checked }))}
                    />
                </div>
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
        <div className="flex flex-wrap items-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Checkbox key={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function CheckboxSizesDemo() {
    return (
        <div className="flex flex-wrap items-center gap-5">
            {CONTROL_SIZES.map((sz) => (
                <Checkbox key={sz} size={sz} label={`Size ${sz}`} defaultChecked />
            ))}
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
        <div className="flex flex-wrap items-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Radio key={v} name={`radio-variant-${v}`} value={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function RadioSizesDemo() {
    return (
        <div className="flex flex-wrap items-center gap-5">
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
        <div className="flex flex-wrap items-center gap-4">
            {CONTROL_VARIANTS.map((v) => (
                <Switch key={v} variant={v} label={v} defaultChecked />
            ))}
        </div>
    );
}

export function SwitchSizesDemo() {
    return (
        <div className="flex flex-wrap items-center gap-5">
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
    multiple: { label: 'Multiple Dates (type="multiple")', initial: ['2026-12-09', '2026-12-12'] },
    time: { label: 'Time Picker (type="time")', initial: '14:30' },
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

export function EditableOverviewDemo() {
    const [title, setTitle] = React.useState('Vibe UI React Documentation');
    const [status, setStatus] = React.useState('published');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <Editable
                label="Click to Edit Text"
                value={title}
                onValueChange={setTitle}
                actions
                description="Press Enter or click Save to commit."
            />
            <Editable
                label="Inline Select"
                type="select"
                value={status}
                onValueChange={setStatus}
                options={[
                    { value: 'draft', label: 'Draft' },
                    { value: 'published', label: 'Published' },
                    { value: 'archived', label: 'Archived' },
                ]}
            />
        </div>
    );
}

export function EditableVariantsDemo() {
    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-2xl">
            {(['ghost', 'outline', 'underline', 'flush'] as const).map((v) => (
                <Editable key={v} variant={v} label={`variant="${v}"`} defaultValue={`Editable in ${v} mode`} />
            ))}
        </div>
    );
}

export function EditableSizesDemo() {
    return (
        <div className="space-y-3 w-full max-w-md">
            {INPUT_SIZES.map((sz) => (
                <Editable key={sz} size={sz} variant="outline" label={`size="${sz}"`} defaultValue={`Inline size ${sz}`} />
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
