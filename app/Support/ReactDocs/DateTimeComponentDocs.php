<?php

namespace App\Support\ReactDocs;

final class DateTimeComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.date-time.index',
            'groupKey' => 'forms',
            'secondaryBadge' => '<DateTime>',
            'installSlug' => 'date-time',
            'heroPreview' => [
                'minHeight' => '240px',
                'demo' => 'date-time-overview',
                'code' => <<<'TSX'
import { useState } from 'react';
import { DateTime } from '@teknovate/vibeui';

export function DateTimeOverview() {
  const [range, setRange] = useState<string | string[]>(['2026-12-09', '2026-12-16']);
  return <DateTime type="range" name="campaign_schedule" label="Campaign Schedule" presets dualMonth clearable value={range} onValueChange={setRange} />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.date-time.usage.desc',
                'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function Example() {
  return <DateTime label="Schedule Date" name="publish_at" defaultValue="2026-12-09" />;
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'modes',
                    'titleKey' => 'components.date-time.sections.modes.title',
                    'descKey' => 'components.date-time.sections.modes.desc',
                    'previews' => [
                        ['title' => 'type="single"', 'minHeight' => '220px', 'demo' => 'date-time-mode-single', 'code' => '<DateTime type="single" label="Single Date" defaultValue="2026-12-09" />'],
                        ['title' => 'type="datetime"', 'minHeight' => '220px', 'demo' => 'date-time-mode-datetime', 'code' => '<DateTime type="datetime" label="Date & Time" defaultValue="2026-12-09 14:30" />'],
                        ['title' => 'type="range"', 'minHeight' => '220px', 'demo' => 'date-time-mode-range', 'code' => '<DateTime type="range" label="Date Range" defaultValue={["2026-12-09", "2026-12-16"]} />'],
                        ['title' => 'type="datetime-range"', 'minHeight' => '220px', 'demo' => 'date-time-mode-datetime-range', 'code' => '<DateTime type="datetime-range" label="DateTime Range" defaultValue={["2026-12-09 09:00", "2026-12-12 17:00"]} />'],
                        ['title' => 'type="multiple"', 'minHeight' => '220px', 'demo' => 'date-time-mode-multiple', 'code' => '<DateTime type="multiple" label="Multiple Dates" defaultValue={["2026-12-09", "2026-12-12"]} />'],
                        ['title' => 'type="time"', 'minHeight' => '220px', 'demo' => 'date-time-mode-time', 'code' => '<DateTime type="time" label="Time Picker" defaultValue="14:30" />'],
                        ['title' => 'type="time-range"', 'minHeight' => '220px', 'demo' => 'date-time-mode-time-range', 'code' => '<DateTime type="time-range" label="Time Range" defaultValue={["09:00", "17:00"]} />'],
                        ['title' => 'type="month"', 'minHeight' => '220px', 'demo' => 'date-time-mode-month', 'code' => '<DateTime type="month" label="Billing Period" defaultValue="2026-12" />'],
                    ],
                ],
                [
                    'id' => 'fast-jump',
                    'titleKey' => 'components.date-time.sections.fast_jump.title',
                    'descKey' => 'components.date-time.sections.fast_jump.desc',
                    'demo' => 'date-time-fast-jump',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function BirthdateFastJump() {
  return <DateTime inline defaultValue="1998-07-14" label="Birthdate Fast-Jump Calendar" />;
}
TSX,
                ],
                [
                    'id' => 'presets-dual',
                    'titleKey' => 'components.date-time.sections.presets_dual.title',
                    'descKey' => 'components.date-time.sections.presets_dual.desc',
                    'minHeight' => '260px',
                    'demo' => 'date-time-presets-dual',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function DualMonthRangePicker() {
  return (
    <DateTime
      type="range"
      label="Dual-Month Range + Quick Presets"
      presets
      dualMonth
      clearable
      startPlaceholder="Check-in"
      endPlaceholder="Check-out"
      defaultValue={['2026-12-09', '2026-12-22']}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'time-controls',
                    'titleKey' => 'components.date-time.sections.time_controls.title',
                    'descKey' => 'components.date-time.sections.time_controls.desc',
                    'minHeight' => '220px',
                    'demo' => 'date-time-time-controls',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function SteppedTimePickers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <DateTime type="time" label="24h + Seconds" showSeconds minuteStep={15} secondStep={5} time24 defaultValue="14:30:15" />
      <DateTime type="time" label="12-Hour Format" time24={false} defaultValue="09:15" />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'constraints',
                    'titleKey' => 'components.date-time.sections.constraints.title',
                    'descKey' => 'components.date-time.sections.constraints.desc',
                    'minHeight' => '240px',
                    'demo' => 'date-time-constraints',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function ConstrainedBookingPickers() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <DateTime
        label="Business Days & Event Markers"
        minDate="2026-12-01"
        maxDate="2026-12-31"
        disabledDaysOfWeek={[0, 6]}
        disabledDates={['2026-12-25']}
        firstDayOfWeek={1}
        markers={{ '2026-12-24': 'primary', '2026-12-31': 'warning' }}
      />
      <DateTime type="range" label="2–7 Day Window" minRange={2} maxRange={7} defaultValue={['2026-12-10', '2026-12-14']} />
    </div>
  );
}
TSX,
                ],
                [
                    'id' => 'localization',
                    'titleKey' => 'components.date-time.sections.localization.title',
                    'descKey' => 'components.date-time.sections.localization.desc',
                    'minHeight' => '220px',
                    'demo' => 'date-time-localization',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

export function LocalizedDateTime() {
  return (
    <DateTime
      type="datetime"
      locale="id"
      presets
      label="Jadwal Rilis"
      timeLabel="Jam Server"
      defaultValue="2026-12-09 10:30"
    />
  );
}
TSX,
                ],
                [
                    'id' => 'variants',
                    'titleKey' => 'components.date-time.sections.variants.title',
                    'descKey' => 'components.date-time.sections.variants.desc',
                    'demo' => 'date-time-variants',
                    'code' => <<<'TSX'
import { DateTime } from '@teknovate/vibeui';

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
import { DateTime } from '@teknovate/vibeui';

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
import { DateTime } from '@teknovate/vibeui';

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
import { Button, DateTime, FormActions, VibeForm, useVibeToast } from '@teknovate/vibeui';

export function ScheduleForm() {
  const toast = useVibeToast();
  const [at, setAt] = useState<string | string[]>('2026-12-20 09:00');
  return (
    <VibeForm onSubmit={(e) => { e.preventDefault(); toast.success('Scheduled'); }}>
      <DateTime name="deploy_at" label="Target Release Time" type="datetime" time24 clearable value={at} onValueChange={setAt} />
      <DateTime type="range" startName="window_start" endName="window_end" label="Maintenance Window" defaultValue={['2026-12-21', '2026-12-24']} />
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
                ['startName', 'string', '—', 'components.date-time.props.startName'],
                ['endName', 'string', '—', 'components.date-time.props.endName'],
                ['type', "'single' | 'multiple' | 'range' | 'datetime' | 'datetime-range' | 'time' | 'time-range' | 'month'", "'single'", 'components.date-time.props.type'],
                ['mode', 'DateTimeMode', '—', 'components.date-time.props.mode'],
                ['value', 'string | string[]', '—', 'components.date-time.props.value'],
                ['defaultValue', 'string | string[]', "''", 'components.date-time.props.defaultValue'],
                ['onValueChange', '(value: string | string[]) => void', '—', 'components.date-time.props.onValueChange'],
                ['placeholder', 'string', '—', 'components.date-time.props.placeholder'],
                ['startPlaceholder', 'string', '—', 'components.date-time.props.startPlaceholder'],
                ['endPlaceholder', 'string', '—', 'components.date-time.props.endPlaceholder'],
                ['startLabel', 'string', '—', 'components.date-time.props.startLabel'],
                ['endLabel', 'string', '—', 'components.date-time.props.endLabel'],
                ['startTimeLabel', 'string', '—', 'components.date-time.props.startTimeLabel'],
                ['endTimeLabel', 'string', '—', 'components.date-time.props.endTimeLabel'],
                ['timeLabel', 'string', '—', 'components.date-time.props.timeLabel'],
                ['format', 'string', '—', 'components.date-time.props.format'],
                ['displayFormat', 'string', '—', 'components.date-time.props.displayFormat'],
                ['locale', 'string', "'en'", 'components.date-time.props.locale'],
                ['minDate', 'string', '—', 'components.date-time.props.minDate'],
                ['maxDate', 'string', '—', 'components.date-time.props.maxDate'],
                ['min', 'string', '—', 'components.date-time.props.min'],
                ['max', 'string', '—', 'components.date-time.props.max'],
                ['minRange', 'number', '—', 'components.date-time.props.minRange'],
                ['maxRange', 'number', '—', 'components.date-time.props.maxRange'],
                ['minTime', 'string', '—', 'components.date-time.props.minTime'],
                ['maxTime', 'string', '—', 'components.date-time.props.maxTime'],
                ['minuteStep', 'number', '1', 'components.date-time.props.minuteStep'],
                ['secondStep', 'number', '1', 'components.date-time.props.secondStep'],
                ['showSeconds', 'boolean', 'false', 'components.date-time.props.showSeconds'],
                ['time24', 'boolean', 'true', 'components.date-time.props.time24'],
                ['clearable', 'boolean', 'true', 'components.date-time.props.clearable'],
                ['allowClear', 'boolean', '—', 'components.date-time.props.allowClear'],
                ['defaultOpen', 'boolean', 'false', 'components.date-time.props.defaultOpen'],
                ['presets', 'boolean', 'false', 'components.date-time.props.presets'],
                ['dualMonth', 'boolean', 'false', 'components.date-time.props.dualMonth'],
                ['firstDayOfWeek', '0 | 1', '1', 'components.date-time.props.firstDayOfWeek'],
                ['disabledDates', 'string[]', '[]', 'components.date-time.props.disabledDates'],
                ['disabledDaysOfWeek', 'number[]', '[]', 'components.date-time.props.disabledDaysOfWeek'],
                ['markers', 'Record<string, string>', '{}', 'components.date-time.props.markers'],
                ['inline', 'boolean', 'false', 'components.date-time.props.inline'],
                ['placement', "'auto' | 'bottom' | 'top'", "'auto'", 'components.date-time.props.placement'],
                ['variant', "'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost'", "'primary'", 'components.date-time.props.variant'],
                ['size', "'xs' | 'sm' | 'md' | 'lg' | 'xl'", "'md'", 'components.date-time.props.size'],
                ['label', 'ReactNode', '—', 'components.date-time.props.label'],
                ['description', 'ReactNode', '—', 'components.date-time.props.description'],
                ['info', 'ReactNode', '—', 'components.date-time.props.info'],
                ['error', 'string | boolean | null', 'null', 'components.date-time.props.error'],
                ['errorName', 'string', '—', 'components.date-time.props.errorName'],
                ['disabled', 'boolean', 'false', 'components.date-time.props.disabled'],
                ['readOnly', 'boolean', 'false', 'components.date-time.props.readOnly'],
                ['required', 'boolean', 'false', 'components.date-time.props.required'],
                ['wrapperClassName', 'string', '—', 'components.date-time.props.wrapperClassName'],
                ['className', 'string', '—', 'components.date-time.props.className'],
            ],
        ];
    }
}
