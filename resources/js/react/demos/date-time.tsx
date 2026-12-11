import * as React from 'react';
import {
    Badge,
    Button,
    ButtonGroup,
    DateTime,
    FormActions,
    VibeForm,
    useVibeToast,
    type DateTimeMode,
} from '../index';
import { INPUT_SIZES, INPUT_VARIANTS } from './inputs';

export function DateTimeOverviewDemo() {
    const [range, setRange] = React.useState<string | string[]>(['2026-12-09', '2026-12-16']);

    return (
        <div className="w-full max-w-md">
            <DateTime
                type="range"
                name="hero_campaign_schedule"
                label="Campaign Schedule"
                presets
                dualMonth
                clearable
                value={range}
                onValueChange={setRange}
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

export function DateTimeFastJumpDemo() {
    return (
        <div className="flex flex-col items-center w-full space-y-2">
            <p className="text-xs text-muted-foreground text-center">
                Click the header month name (Jan–Dec) or year label to jump rapidly across decades.
            </p>
            <DateTime inline defaultValue="1998-07-14" label="Birthdate Fast-Jump Calendar" />
        </div>
    );
}

export function DateTimePresetsDualDemo() {
    const [range, setRange] = React.useState<string | string[]>(['2026-12-09', '2026-12-22']);

    return (
        <div className="w-full max-w-xl space-y-3">
            <DateTime
                type="range"
                label="Dual-Month Range + Quick Presets"
                presets
                dualMonth
                clearable
                value={range}
                onValueChange={setRange}
                startPlaceholder="Check-in"
                endPlaceholder="Check-out"
                description={`Selected: ${Array.isArray(range) ? range.join(' → ') : range}`}
            />
        </div>
    );
}

export function DateTimeTimeControlsDemo() {
    const [stepped, setStepped] = React.useState<string | string[]>('14:30:15');
    const [hour12, setHour12] = React.useState<string | string[]>('09:15');

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <DateTime
                type="time"
                label="24h Time + Seconds + Steps"
                showSeconds
                minuteStep={15}
                secondStep={5}
                time24
                value={stepped}
                onValueChange={setStepped}
                description="Supports HH:MM:SS with configurable minuteStep/secondStep."
            />
            <DateTime
                type="time"
                label="12-Hour AM/PM Display"
                time24={false}
                value={hour12}
                onValueChange={setHour12}
                description={`Native ISO value: ${String(hour12)}`}
            />
        </div>
    );
}

export function DateTimeConstraintsDemo() {
    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 w-full max-w-2xl">
            <DateTime
                label="Business Weekdays Only + Bounds"
                minDate="2026-12-01"
                maxDate="2026-12-31"
                disabledDaysOfWeek={[0, 6]}
                disabledDates={['2026-12-25']}
                firstDayOfWeek={1}
                markers={{ '2026-12-24': 'primary', '2026-12-31': 'warning' }}
                defaultValue="2026-12-09"
                description="Weekends & Dec 25 blocked; highlighted dot markers active."
            />
            <DateTime
                type="range"
                label="Minimum 2-Day Stay (Max 7 Days)"
                minRange={2}
                maxRange={7}
                defaultValue={['2026-12-10', '2026-12-14']}
                description="Enforces minRange={2} and maxRange={7} automatically."
            />
        </div>
    );
}

export function DateTimeLocalizationDemo() {
    const [lang, setLang] = React.useState<'id' | 'en'>('id');

    return (
        <div className="w-full max-w-md space-y-3">
            <ButtonGroup>
                <Button size="xs" variant={lang === 'id' ? 'primary' : 'secondary'} onClick={() => setLang('id')}>
                    locale=&quot;id&quot;
                </Button>
                <Button size="xs" variant={lang === 'en' ? 'primary' : 'secondary'} onClick={() => setLang('en')}>
                    locale=&quot;en&quot;
                </Button>
            </ButtonGroup>
            <DateTime
                key={lang}
                type="datetime"
                locale={lang}
                presets
                label={lang === 'id' ? 'Jadwal Rilis (Bahasa Indonesia)' : 'Release Schedule (English)'}
                defaultValue="2026-12-09 10:30"
                timeLabel={lang === 'id' ? 'Jam Server' : 'Server Time'}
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
    const [windowRange, setWindowRange] = React.useState<string | string[]>(['2026-12-21', '2026-12-24']);
    const [payload, setPayload] = React.useState<string | null>(null);

    return (
        <VibeForm
            onSubmit={(e) => {
                e.preventDefault();
                setPayload(JSON.stringify({ deploy_at: deployDate, window_start: windowRange[0], window_end: windowRange[1] }, null, 2));
                toast.success('Scheduled deployment window.');
            }}
            className="w-full max-w-lg space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div className="flex items-center justify-between">
                <span className="text-sm font-semibold">Maintenance Form Inputs</span>
                <Badge variant="outline" size="xs" className="font-mono">startName / endName</Badge>
            </div>
            <DateTime name="deploy_at" label="Target Release Time" type="datetime" time24 clearable value={deployDate} onValueChange={setDeployDate} />
            <DateTime type="range" startName="window_start" endName="window_end" label="Maintenance Window" value={windowRange} onValueChange={setWindowRange} />
            {payload ? (
                <pre className="rounded-lg border border-border bg-muted/40 p-3 text-xs font-mono overflow-x-auto">{payload}</pre>
            ) : null}
            <FormActions>
                <Button type="submit" variant="primary" size="sm">Schedule Window</Button>
            </FormActions>
        </VibeForm>
    );
}
