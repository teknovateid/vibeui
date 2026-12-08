export { cn } from './lib/cn';
export {
    applyVibeChartTheme,
    getDefaultChartPalette,
    isVibeDarkActive,
    resolveVibeColor,
} from './lib/chart-theme';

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
export { Input, type InputProps, type InputSize, type InputVariant } from './components/Input';
export { Textarea, type TextareaProps, type TextareaSize, type TextareaVariant } from './components/Textarea';
export { Select, type SelectProps, type VibeSelectOption } from './components/Select';
export { Checkbox, CheckboxGroup, type CheckboxProps, type CheckboxGroupProps, type ControlSize, type ControlVariant } from './components/Checkbox';
export { Radio, RadioGroup, type RadioProps, type RadioGroupProps } from './components/Radio';
export { Switch, type SwitchProps } from './components/Switch';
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
    type AlertOptions,
    type AlertType,
    type AlertBannerProps,
} from './components/Alert';
export {
    ToastProvider,
    useVibeToast,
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
export { VibeChart, type VibeChartProps } from './components/Chart';
export {
    Clipboard,
    type ClipboardProps,
    type ClipboardBaseSize,
    type ClipboardBubblePosition,
    type ClipboardSize,
    type ClipboardVariant,
} from './components/Clipboard';

export { SidebarLayout, type SidebarLayoutProps, type VibeNavItem, type VibeNavGroup } from './layouts/SidebarLayout';
export { TopbarLayout, type TopbarLayoutProps } from './layouts/TopbarLayout';
