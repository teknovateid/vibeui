import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { INPUT_SIZE_CONFIG, getInputVariantClasses, type InputSize, type InputVariant } from './Input';

export interface PhoneCountryPreset {
    code: string;
    dial: string;
    name: string;
    mask: string;
    placeholder: string;
}

const PHONE_COUNTRIES: PhoneCountryPreset[] = [
    { code: 'ID', dial: '62', name: 'Indonesia', mask: '###-####-####', placeholder: '812-3456-7890' },
    { code: 'US', dial: '1', name: 'United States', mask: '(###) ###-####', placeholder: '(555) 234-5678' },
    { code: 'SG', dial: '65', name: 'Singapore', mask: '#### ####', placeholder: '8123 4567' },
    { code: 'MY', dial: '60', name: 'Malaysia', mask: '##-### ####', placeholder: '12-345 6789' },
    { code: 'GB', dial: '44', name: 'United Kingdom', mask: '#### ######', placeholder: '7911 123456' },
    { code: 'JP', dial: '81', name: 'Japan', mask: '##-####-####', placeholder: '90-1234-5678' },
];

export interface InputPhoneProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    country?: string;
    onCountryChange?: (countryCode: string) => void;
    value?: string;
    defaultValue?: string;
    onValueChange?: (formatted: string, rawDigits: string) => void;
    size?: InputSize;
    variant?: InputVariant;
    clean?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}

function applyMask(digits: string, mask: string): string {
    if (!digits) return '';
    let result = '';
    let idx = 0;
    for (let i = 0; i < mask.length && idx < digits.length; i++) {
        if (mask[i] === '#') {
            result += digits[idx++];
        } else {
            result += mask[i];
        }
    }
    if (idx < digits.length) result += digits.slice(idx);
    return result;
}

export function InputPhone({
    id,
    name,
    label,
    description,
    info,
    error,
    country = 'ID',
    onCountryChange,
    value,
    defaultValue = '',
    onValueChange,
    size = 'md',
    variant = 'primary',
    clean = false,
    disabled = false,
    readOnly = false,
    required = false,
    wrapperClassName,
    className,
}: InputPhoneProps) {
    const reactId = React.useId();
    const inputId = id ?? name ?? `vibe-phone-${reactId}`;
    const hasError = Boolean(error);
    const sc = INPUT_SIZE_CONFIG[size] ?? INPUT_SIZE_CONFIG.md;
    const describedBy = buildDescribedBy(inputId, { error, description, info });

    const [selectedCountry, setSelectedCountry] = React.useState(country);
    React.useEffect(() => {
        setSelectedCountry(country);
    }, [country]);

    const preset = PHONE_COUNTRIES.find((c) => c.code === selectedCountry) ?? PHONE_COUNTRIES[0];
    const [uncontrolledDigits, setUncontrolledDigits] = React.useState(() => defaultValue.replace(/\D/g, ''));

    const digits = (value !== undefined ? value : uncontrolledDigits).replace(/\D/g, '');
    const formattedLocal = applyMask(digits, preset.mask);
    const fullFormatted = digits ? `+${preset.dial} ${formattedLocal}` : '';
    const submittedValue = clean ? `${preset.dial}${digits}` : fullFormatted;

    return (
        <div className={cn('vibe-input-phone w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={inputId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${inputId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={submittedValue} /> : null}

            <div
                className={cn(
                    'vibe-input-control relative w-full flex items-center overflow-hidden transition-colors duration-150',
                    variant === 'flush' ? `${sc.heightText} rounded-none` : `${sc.heightText} ${sc.radius}`,
                    getInputVariantClasses(variant, hasError),
                    disabled && 'opacity-50 pointer-events-none bg-muted/40',
                    className,
                )}
            >
                <label className="sr-only" htmlFor={`${inputId}-country`}>
                    Country code
                </label>
                <select
                    id={`${inputId}-country`}
                    value={preset.code}
                    disabled={disabled || readOnly}
                    onChange={(e) => {
                        const nextCode = e.currentTarget.value;
                        setSelectedCountry(nextCode);
                        onCountryChange?.(nextCode);
                    }}
                    className={cn(
                        'h-full bg-transparent border-r border-border/70 px-2.5 text-muted-foreground font-medium focus:outline-none cursor-pointer',
                        sc.affixText,
                    )}
                >
                    {PHONE_COUNTRIES.map((c) => (
                        <option key={c.code} value={c.code}>
                            {c.code} +{c.dial}
                        </option>
                    ))}
                </select>

                <input
                    id={inputId}
                    type="tel"
                    inputMode="tel"
                    autoComplete="tel-national"
                    disabled={disabled}
                    readOnly={readOnly}
                    required={required}
                    placeholder={preset.placeholder}
                    value={formattedLocal}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    onChange={(e) => {
                        const raw = e.currentTarget.value.replace(/\D/g, '').slice(0, 14);
                        if (value === undefined) setUncontrolledDigits(raw);
                        const nextFmt = raw ? `+${preset.dial} ${applyMask(raw, preset.mask)}` : '';
                        onValueChange?.(nextFmt, `${preset.dial}${raw}`);
                    }}
                    className={cn(
                        'w-full flex-1 min-w-0 h-full bg-transparent border-0 px-3 focus:outline-none focus:ring-0 tabular-nums',
                        sc.inputFont,
                        hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground',
                    )}
                />
            </div>

            <FieldMessage id={inputId} error={error} info={info} />
        </div>
    );
}
