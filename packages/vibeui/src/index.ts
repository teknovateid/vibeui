export { cn } from './lib/cn';
export {
    applyVibeChartTheme,
    getDefaultChartPalette,
    isVibeDarkActive,
    resolveVibeColor,
} from './lib/chart-theme';
export {
    parseNumericString,
    formatNumericDisplay,
    type NumericFormatOptions,
} from './lib/number-format';
export {
    generateQrMatrix,
    type QrErrorLevel,
} from './lib/qrcode-engine';

export { applyVibeColorMode, useVibeTheme, type VibeColorMode } from './hooks/useVibeTheme';
export {
    formatShortcutKeys,
    isApplePlatform,
    matchesShortcutCombo,
    parseShortcutCombo,
    useVibeShortcut,
    type VibeShortcutBinding,
} from './hooks/useVibeShortcut';
export { useDialogController, type UseDialogControllerOptions } from './hooks/useDialogController';

export { FieldLabel, FieldMessage, buildDescribedBy } from './components/Field';
export {
    Button,
    ButtonGroup,
    type ButtonProps,
    type ButtonGroupProps,
    type ButtonAnimation,
    type ButtonGroupOrientation,
    type ButtonGroupSize,
    type ButtonGroupVariant,
    type ButtonSize,
    type ButtonVariant,
} from './components/Button';
export {
    Badge,
    type BadgeProps,
    type BadgeAnimation,
    type BadgeSize,
    type BadgeVariant,
} from './components/Badge';
export {
    Card,
    CardHeader,
    CardTitle,
    CardDescription,
    CardContent,
    CardFooter,
    CardAlert,
    type CardProps,
    type CardVariant,
    type CardAlertAppearance,
    type CardAlertProps,
    type CardAlertSize,
    type CardAlertVariant,
} from './components/Card';
export {
    INPUT_SIZE_CONFIG,
    getInputVariantClasses,
    Input,
    type InputProps,
    type InputSize,
    type InputVariant,
} from './components/Input';
export { InputOtp, type InputOtpProps, type InputOtpVariant } from './components/InputOtp';
export { InputCurrency, type InputCurrencyProps } from './components/InputCurrency';
export { InputNumber, type InputNumberProps } from './components/InputNumber';
export { InputPhone, type InputPhoneProps, type PhoneCountryPreset } from './components/InputPhone';
export {
    InputQuantity,
    type InputQuantityProps,
    type InputQuantityLayout,
    type InputQuantityVariant,
} from './components/InputQuantity';
export {
    InputGenerate,
    type InputGenerateProps,
    type InputGenerateMode,
    type InputGenerateCharset,
} from './components/InputGenerate';
export { InputMultiple, type InputMultipleProps } from './components/InputMultiple';
export {
    InputFile,
    type InputFileProps,
    type InputFileVariant,
    type InputFileAspect,
} from './components/InputFile';
export { Range, type RangeProps } from './components/Range';
export { DateTime, type DateTimeProps, type DateTimeMode } from './components/DateTime';
export {
    Editable,
    type EditableProps,
    type EditableVariant,
    type EditableType,
    type EditableTrigger,
    type EditableOption,
} from './components/Editable';
export {
    DynamicForm,
    type DynamicFormProps,
    type DynamicFormVariant,
    type DynamicFormFieldSchema,
    type DynamicFormItem,
} from './components/DynamicForm';
export { Textarea, type TextareaProps, type TextareaSize, type TextareaVariant } from './components/Textarea';
export { Select, type SelectProps, type VibeSelectOption } from './components/Select';
export {
    Checkbox,
    CheckboxGroup,
    CheckboxGroupAll,
    type CheckboxProps,
    type CheckboxGroupProps,
    type CheckboxGroupAllProps,
    type ControlSize,
    type ControlVariant,
} from './components/Checkbox';
export { Radio, RadioGroup, type RadioProps, type RadioGroupProps } from './components/Radio';
export {
    Switch,
    SwitchGroup,
    SwitchGroupAll,
    type SwitchProps,
    type SwitchGroupProps,
    type SwitchGroupAllProps,
} from './components/Switch';
export type { ChoiceGroupOrientation, ChoiceGroupColumns } from './components/ChoiceGroup';
export {
    Modal,
    ModalHeader,
    ModalTitle,
    ModalDescription,
    ModalContent,
    ModalFooter,
    type ModalProps,
    type ModalSize,
    type ModalPosition,
    type ModalVariant,
} from './components/Modal';
export { Sheet, type SheetProps, type SheetPosition, type SheetSize, type SheetVariant } from './components/Sheet';
export {
    AlertProvider,
    AlertBanner,
    useVibeAlert,
    useOptionalVibeAlert,
    type AlertOptions,
    type AlertType,
    type AlertBannerProps,
} from './components/Alert';
export {
    ToastProvider,
    useVibeToast,
    useOptionalVibeToast,
    useInertiaFlashToast,
    type ToastInput,
    type ToastPosition,
    type ToastProviderProps,
    type ToastType,
    type InertiaFlashPayload,
} from './components/Toast';
export {
    Tabs,
    TabsList,
    TabsTrigger,
    TabsPanels,
    TabsPanel,
    type TabsProps,
    type TabsVariant,
    type TabsLayout,
    type TabsSize,
    type TabsListProps,
    type TabsTriggerProps,
    type TabsPanelsProps,
    type TabsPanelProps,
} from './components/Tabs';
export { ShortcutModal, type ShortcutItem, type ShortcutModalProps } from './components/ShortcutModal';
export {
    VibeForm,
    FormSection,
    FormActions,
    useFormErrors,
    useFieldError,
    normalizeInertiaError,
    type VibeFormProps,
    type FormSectionProps,
    type InertiaErrorsMap,
} from './components/Form';
export {
    Table,
    TableHeader,
    TableBody,
    TableFooter,
    TableRow,
    TableHead,
    TableCell,
    TableEmpty,
    TablePagination,
    type TableProps,
    type TableVariant,
    type TableHeaderProps,
    type TableRowProps,
    type TableHeadProps,
    type TableCellProps,
    type TableEmptyProps,
    type TablePaginationProps,
} from './components/Table';
export { DataTable } from './components/DataTable';
export { applyDataTableQuery, useDataTableState, type DataTableQueryResult, type UseDataTableStateOptions } from './components/datatable/query-engine';
export { computeDragRangeSelection, type ComputeDragRangeOptions, type ComputeDragRangeResult } from './components/datatable/useShiftDragRowSelection';
export type {
    DataTableProps,
    DataTableColumn,
    DataTableColumnSearchConfig,
    DataTableColumnSlotContext,
    DataTableEditableConfig,
    DataTableEditableType,
    DataTableFilter,
    DataTableFilterLayout,
    DataTableFilterOption,
    DataTableFilterValue,
    DataTableSelectFilter,
    DataTableMultiSelectFilter,
    DataTableTextFilter,
    DataTableDateFilter,
    DataTableDateRangeFilter,
    DataTableNumberRangeFilter,
    DataTableBooleanFilter,
    DataTableBulkAction,
    DataTableBulkActionHelpers,
    DataTableConfirmConfig,
    DataTableContextMenuEntry,
    DataTableConfigurableSlots,
    DataTableLabels,
    DataTableMode,
    DataTablePaginationMethod,
    DataTableSortDirection,
    DataTableSortRule,
    DataTableState,
    DataTableVariant,
    DataTableCollapseMode,
} from './components/datatable/types';
export { VibeChart, type VibeChartProps } from './components/Chart';
export {
    Clipboard,
    type ClipboardProps,
    type ClipboardBaseSize,
    type ClipboardBubblePosition,
    type ClipboardSize,
    type ClipboardVariant,
} from './components/Clipboard';

export {
    Avatar,
    AvatarGroup,
    type AvatarProps,
    type AvatarGroupProps,
    type AvatarSize,
    type AvatarShape,
    type AvatarColor,
    type AvatarIndicator,
} from './components/Avatar';
export {
    Swipe,
    type SwipeProps,
    type SwipeSize,
    type SwipeVariant,
} from './components/Swipe';
export {
    Dropdown,
    DropdownTrigger,
    DropdownMenu,
    DropdownItem,
    DropdownLabel,
    DropdownSeparator,
    handleMenuKeyDown,
    type DropdownContextValue,
    type DropdownProps,
    type DropdownMenuProps,
    type DropdownMenuVariant,
    type DropdownItemProps,
} from './components/Dropdown';
export {
    ContextMenu,
    ContextMenuTrigger,
    ContextMenuContent,
    ContextMenuItem,
    ContextMenuLabel,
    ContextMenuSeparator,
    type ContextMenuProps,
} from './components/ContextMenu';
export { Separator, type SeparatorProps } from './components/Separator';
export {
    Slider,
    type SliderProps,
    type SliderVariant,
    type SliderGap,
} from './components/Slider';
export { VibeImage, type VibeImageProps } from './components/Image';
export { Skeleton, type SkeletonProps, type SkeletonVariant } from './components/Skeleton';
export { Empty, type EmptyProps, type EmptyVariant, type EmptySize } from './components/Empty';
export { Stat, type StatProps, type StatVariant, type StatTrend } from './components/Stat';
export {
    Header,
    type HeaderProps,
    type HeaderVariant,
    type HeaderSize,
} from './components/Header';
export {
    Nav,
    NavLabel,
    NavGroup,
    NavItem,
    type NavProps,
    type NavLabelProps,
    type NavGroupProps,
    type NavItemProps,
    type NavVariant,
    type NavDensity,
} from './components/Nav';
export {
    Breadcrumb,
    type BreadcrumbProps,
    type BreadcrumbItemData,
    type BreadcrumbSeparatorType,
} from './components/Breadcrumb';
export { Grid, GridItem, type GridProps, type GridItemProps } from './components/Grid';
export { GridList, type GridListProps } from './components/GridList';
export {
    Accordion,
    AccordionItem,
    type AccordionProps,
    type AccordionItemProps,
    type AccordionVariant,
    type AccordionSize,
} from './components/Accordion';
export {
    Stepper,
    type StepperProps,
    type StepperStepItem,
    type StepperVariant,
    type StepperSize,
    type StepperOrientation,
} from './components/Stepper';
export {
    Highlight,
    registerVibeHighlightEngine,
    type HighlightProps,
    type HighlightTheme,
    type HljsLike,
} from './components/Highlight';
export { Todo, type TodoProps, type TodoTask } from './components/Todo';
export { QrCode, type QrCodeProps } from './components/QrCode';
export {
    ShowModal,
    ShowList,
    type ShowFieldItem,
    type ShowModalProps,
    type ShowListProps,
} from './components/Show';

export {
    SidebarLayout,
    type SidebarLayoutProps,
    type SidebarShell,
    type VibeNavItem,
    type VibeNavGroup,
} from './layouts/SidebarLayout';
export { TopbarLayout, type TopbarLayoutProps } from './layouts/TopbarLayout';
