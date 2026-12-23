import * as React from 'react';
import {
    Badge,
    Button,
    Checkbox,
    CheckboxGroup,
    DateTime,
    DynamicForm,
    Editor,
    Filepond,
    FormActions,
    FormSection,
    Input,
    InputCurrency,
    InputFile,
    InputGenerate,
    InputMultiple,
    InputNumber,
    InputOtp,
    InputPhone,
    InputQuantity,
    Modal,
    ModalContent,
    ModalDescription,
    ModalFooter,
    ModalHeader,
    ModalTitle,
    Radio,
    RadioGroup,
    Range,
    Select,
    SelectRemote,
    Sheet,
    SheetClose,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
    Switch,
    Textarea,
    TextareaPrompt,
    VibeForm,
    useFieldError,
    useFormStatus,
    useVibeFormDraft,
    useVibeToast,
} from '../index';
import { emitFormServerPayload } from '../../react-docs/components/FormServerPayloadModal';

const REACT_FORM_ACTION = '/docs/react/form';

export function FormDemo() {
    const [fullName, setFullName] = React.useState('Alex Morgan');
    const [email, setEmail] = React.useState('alex@company.com');

    return (
        <VibeForm
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Profile posted to Laravel FormController!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'Hero AJAX Form')}
            className="w-full max-w-md mx-auto space-y-4 p-4 sm:p-6"
        >
            <Input
                name="hero_name"
                label="Full Name"
                placeholder="Alex Morgan"
                required
                value={fullName}
                onChange={(e) => setFullName(e.currentTarget.value)}
            />
            <Input
                type="email"
                name="hero_email"
                label="Work Email"
                placeholder="alex@company.com"
                required
                value={email}
                onChange={(e) => setEmail(e.currentTarget.value)}
            />
            <FormActions>
                <Button type="submit" variant="primary">
                    Save &amp; Inspect Server Data
                </Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormBasicUsageDemo() {
    return (
        <VibeForm
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Contact message received by server!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'Basic Contact Form')}
            className="w-full max-w-md space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <Input name="full_name" label="Full Name" placeholder="Alex Morgan" defaultValue="Alex Morgan" required />
            <Input name="email" type="email" label="Work Email" placeholder="alex@company.com" defaultValue="alex@company.com" required />
            <Textarea name="message" label="Message" placeholder="Write your inquiry..." defaultValue="Interested in Vibe UI React forms." rows={3} />
            <FormActions>
                <Button type="reset" variant="secondary">Reset</Button>
                <Button type="submit" variant="primary">Send &amp; Inspect Server Data</Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormSessionStorageDemo() {
    return (
        <VibeForm
            id="checkout-session-form"
            saveToStorage
            storageType="session"
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Order submitted & session draft cleared!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'Session Storage Form')}
            className="w-full max-w-md space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div className="flex items-center justify-between">
                <span className="text-xs font-semibold text-foreground">Session Draft Recovery</span>
                <Badge variant="info" size="xs">sessionStorage</Badge>
            </div>
            <Input name="recipient" label="Recipient Name" placeholder="Type & reload tab to test draft recovery..." defaultValue="Alex Morgan" />
            <Input name="city" label="Shipping City" placeholder="Bandung / Jakarta" defaultValue="Bandung" />
            <FormActions>
                <Button type="reset" variant="secondary">Reset</Button>
                <Button type="submit" variant="primary">Submit &amp; Clear Draft</Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormLocalStorageDemo() {
    const toast = useVibeToast();
    const [draft, setDraft] = React.useState({
        title: 'Shipping Vibe UI Forms to Production',
        body: 'Draft survives browser restarts for 48 hours and clears cleanly on submit.',
    });
    const [restoredNotice, setRestoredNotice] = React.useState(false);

    const { clearDraft } = useVibeFormDraft({
        id: 'article-local-draft',
        storageType: 'local',
        expireHours: 48,
        values: draft,
        onRestore: (saved) => {
            setDraft((prev) => ({ ...prev, ...saved }));
            setRestoredNotice(true);
        },
    });

    return (
        <VibeForm
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Article posted to server & local draft cleared!' }}
            onSuccess={(data) => {
                clearDraft();
                setRestoredNotice(false);
                emitFormServerPayload(data, 'Local Storage Draft Form');
            }}
            className="w-full max-w-lg space-y-3 rounded-xl border border-border bg-card p-5"
        >
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-semibold text-foreground">Long-Lived Article Draft (48h TTL)</span>
                {restoredNotice ? <Badge variant="success" size="xs">Draft Restored</Badge> : <Badge variant="secondary" size="xs">localStorage</Badge>}
            </div>
            <Input
                name="draft_title"
                label="Article Headline"
                value={draft.title}
                onChange={(e) => setDraft((d) => ({ ...d, title: e.currentTarget.value }))}
                placeholder="Start typing a headline..."
            />
            <Textarea
                name="draft_body"
                label="Body Copy"
                rows={3}
                value={draft.body}
                onChange={(e) => setDraft((d) => ({ ...d, body: e.currentTarget.value }))}
                placeholder="Draft survives closing browser tabs for 48 hours..."
            />
            <FormActions>
                <Button
                    type="button"
                    variant="secondary"
                    onClick={() => {
                        clearDraft();
                        setDraft({ title: '', body: '' });
                        setRestoredNotice(false);
                        toast.info('Draft cleared from localStorage.');
                    }}
                >
                    Clear Draft
                </Button>
                <Button type="submit" variant="primary">
                    Publish &amp; Inspect Server Data
                </Button>
            </FormActions>
        </VibeForm>
    );
}

function DeepCompanyInput() {
    const error = useFieldError('company');
    const { processing } = useFormStatus();
    const [company, setCompany] = React.useState('PT Teknovate Digital');

    return (
        <Input
            name="company"
            label="Organization Name (reads useFieldError)"
            placeholder="PT Teknovate Digital"
            value={company}
            disabled={processing}
            onChange={(e) => setCompany(e.currentTarget.value)}
            error={error}
            description="Reads errors & processing state automatically from nearest VibeForm context."
        />
    );
}

export function FormSectionsDemo() {
    const [errors, setErrors] = React.useState<Record<string, string | string[]>>({});
    const [digest, setDigest] = React.useState(true);

    return (
        <VibeForm
            errors={errors}
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Workspace settings saved on server!' }}
            onSuccess={(data) => {
                setErrors({});
                emitFormServerPayload(data, 'Sections & Context Form');
            }}
            className="w-full rounded-xl border border-border bg-card p-5"
        >
            <FormSection
                title="Tenant Identity"
                description="Rendered in a responsive two-column FormSection layout."
            >
                <DeepCompanyInput />
            </FormSection>
            <FormSection
                title="Notifications"
                description="Supports Laravel string[] arrays or scalar error strings automatically."
            >
                <Checkbox
                    name="security_advisories"
                    value="1"
                    label="Receive security advisories"
                    checked={digest}
                    onCheckedChange={setDigest}
                />
            </FormSection>
            <FormActions>
                <Button
                    type="button"
                    variant="secondary"
                    onClick={() => setErrors({ company: ['Organization domain is required for SSO.'] })}
                >
                    Simulate 422 Error
                </Button>
                <Button type="button" variant="secondary" onClick={() => setErrors({})}>
                    Clear Errors
                </Button>
                <Button type="submit" variant="primary" onClick={() => setErrors({})}>
                    Save &amp; Inspect Server Data
                </Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormCardModalDemo() {
    const [modalOpen, setModalOpen] = React.useState(false);
    const [sheetOpen, setSheetOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="secondary" onClick={() => setModalOpen(true)}>Open Modal Form</Button>
            <Button variant="secondary" onClick={() => setSheetOpen(true)}>Open Slide-Over Form</Button>

            <Modal open={modalOpen} onOpenChange={setModalOpen} size="md">
                <VibeForm
                    ajax
                    action={REACT_FORM_ACTION}
                    method="POST"
                    status="toast"
                    delay={0}
                    statusMessages={{ success: 'Project created via modal form.' }}
                    onSuccess={(data) => {
                        setModalOpen(false);
                        emitFormServerPayload(data, 'Modal Dialog Form');
                    }}
                >
                    <ModalHeader>
                        <ModalTitle>Create Workspace</ModalTitle>
                        <ModalDescription>Submit right inside a Top-Layer modal dialog.</ModalDescription>
                    </ModalHeader>
                    <ModalContent className="space-y-4">
                        <Input name="workspace" label="Workspace Name" placeholder="Core Infrastructure" defaultValue="Core Infrastructure" required />
                        <Input name="slug" label="Slug" placeholder="core-infra" defaultValue="core-infra" />
                    </ModalContent>
                    <ModalFooter>
                        <Button type="button" variant="secondary" onClick={() => setModalOpen(false)}>Cancel</Button>
                        <Button type="submit" variant="primary">Create Workspace</Button>
                    </ModalFooter>
                </VibeForm>
            </Modal>

            <Sheet open={sheetOpen} onOpenChange={setSheetOpen} position="right" size="sm" showClose={false}>
                <VibeForm
                    ajax
                    action={REACT_FORM_ACTION}
                    method="POST"
                    status="toast"
                    delay={0}
                    statusMessages={{ success: 'Invitation sent to server.' }}
                    className="flex flex-col flex-1 min-h-0"
                    onSuccess={(data) => {
                        setSheetOpen(false);
                        emitFormServerPayload(data, 'Slide-Over Sheet Form');
                    }}
                >
                    <SheetHeader>
                        <div className="min-w-0">
                            <SheetTitle>Invite Team Member</SheetTitle>
                            <SheetDescription>Side drawer workflow with form submit footer.</SheetDescription>
                        </div>
                        <SheetClose className="shrink-0">Close</SheetClose>
                    </SheetHeader>
                    <SheetContent className="space-y-4">
                        <Input name="invite_email" type="email" label="Email Address" placeholder="dev@teknovate.id" defaultValue="dev@teknovate.id" required />
                        <Textarea name="invite_note" label="Welcome Message" rows={3} placeholder="Welcome to the engineering workspace..." defaultValue="Welcome aboard!" />
                    </SheetContent>
                    <SheetFooter>
                        <Button type="button" variant="secondary" onClick={() => setSheetOpen(false)}>Close</Button>
                        <Button type="submit" variant="primary">Send Invite</Button>
                    </SheetFooter>
                </VibeForm>
            </Sheet>
        </div>
    );
}

export function FormNotificationsConfirmDemo() {
    const [mode, setMode] = React.useState<'toast' | 'alert'>('toast');

    return (
        <div className="w-full max-w-md space-y-4 rounded-xl border border-border bg-card p-5">
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-semibold">Status Feedback Mode</span>
                <div className="flex gap-1.5">
                    <Button variant={mode === 'toast' ? 'primary' : 'secondary'} onClick={() => setMode('toast')}>
                        toast
                    </Button>
                    <Button variant={mode === 'alert' ? 'primary' : 'secondary'} onClick={() => setMode('alert')}>
                        alert modal
                    </Button>
                </div>
            </div>
            <VibeForm
                ajax
                action={REACT_FORM_ACTION}
                method="POST"
                status={mode}
                delay={0}
                confirmSubmit={{
                    title: 'Deploy Configuration?',
                    message: 'Updated rate-limit rules will take effect across edge nodes immediately.',
                    confirmText: 'Yes, Deploy Now',
                    cancelText: 'Cancel',
                }}
                statusMessages={{ success: 'Edge policy posted to server successfully!' }}
                onSuccess={(data) => emitFormServerPayload(data, 'Confirmed Policy Form')}
                className="space-y-3"
            >
                <Input name="rate_limit" label="Max Requests / Min" defaultValue="1200" />
                <FormActions>
                    <Button type="submit" variant="primary">Apply with Confirm</Button>
                </FormActions>
            </VibeForm>
        </div>
    );
}

export function FormAllInputsDemo() {
    return (
        <VibeForm
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'All input fields received by Laravel server!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'All Inputs & Textareas')}
            className="w-full space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <Input name="full_name" label="Full Name (Input)" defaultValue="Alex Morgan" required />
                <InputPhone name="phone" label="Phone Number (InputPhone)" defaultValue="+62 812-3456-7890" />
                <InputCurrency name="budget" label="Project Budget (InputCurrency)" prefix="Rp" defaultValue={12500000} />
                <InputNumber name="seats" label="Team Seats (InputNumber)" defaultValue={15} min={1} max={500} />
                <InputQuantity name="quantity" label="License Quantity (InputQuantity)" defaultValue={3} min={1} max={99} />
                <InputGenerate name="access_code" label="Access Code (InputGenerate)" generator="random" defaultValue="VIBE-2026" />
                <InputOtp name="verification_otp" label="Verification OTP (InputOtp)" length={6} defaultValue="482910" />
                <InputMultiple
                    name="tags"
                    label="Tech Stack Tags (InputMultiple)"
                    postFormat="array"
                    defaultValue={['React', 'TypeScript', 'Tailwind']}
                />
                <div className="md:col-span-2">
                    <Textarea
                        name="summary"
                        label="Project Summary (Textarea)"
                        rows={2}
                        defaultValue="Complete Vibe UI form payload test with specialized inputs."
                    />
                </div>
                <div className="md:col-span-2">
                    <TextareaPrompt
                        name="ai_prompt"
                        label="AI Prompt Composer (TextareaPrompt)"
                        rows={2}
                        defaultValue="Summarize all submitted form fields cleanly."
                    />
                </div>
            </div>
            <FormActions>
                <Button type="reset" variant="secondary">Reset</Button>
                <Button type="submit" variant="primary">Submit &amp; Inspect Server Data</Button>
            </FormActions>
        </VibeForm>
    );
}

const DEPARTMENT_OPTIONS = [
    { value: 'engineering', label: 'Engineering' },
    { value: 'design', label: 'Product Design' },
    { value: 'ops', label: 'Operations' },
];

const SKILL_OPTIONS = [
    { value: 'react', label: 'React' },
    { value: 'typescript', label: 'TypeScript' },
    { value: 'laravel', label: 'Laravel' },
    { value: 'tailwind', label: 'Tailwind CSS' },
];

export function FormAllSelectionDemo() {
    return (
        <VibeForm
            ajax
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            statusMessages={{ success: 'Selection, choices & schedule received by server!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'Select, Remote, Choices & DateTime')}
            className="w-full space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <Select
                    name="department"
                    label="Department (Select)"
                    defaultValue="engineering"
                    options={DEPARTMENT_OPTIONS}
                />
                <Select
                    name="skills"
                    label="Skills (Multi Select)"
                    multiple
                    defaultValue={['react', 'laravel']}
                    options={SKILL_OPTIONS}
                />
                <SelectRemote
                    name="assignee_id"
                    label="Assignee (SelectRemote API)"
                    api="/docs/react/select/api"
                    defaultValue="13"
                    initialLabel="Alanna Schimmel"
                    placeholder="Search user from server..."
                    clearable
                />
                <DateTime
                    name="launch_date"
                    label="Launch Date (DateTime)"
                    defaultValue="2026-12-20"
                    clearable
                />
                <div className="md:col-span-2">
                    <DateTime
                        type="range"
                        startName="sprint_start"
                        endName="sprint_end"
                        label="Sprint Window (DateTime Range)"
                        defaultValue={['2026-12-16', '2026-12-23']}
                    />
                </div>
                <CheckboxGroup label="Notification Channels (CheckboxGroup)" orientation="horizontal">
                    <Checkbox name="channels[]" value="email" label="Email" defaultChecked />
                    <Checkbox name="channels[]" value="slack" label="Slack" defaultChecked />
                    <Checkbox name="channels[]" value="webhook" label="Webhook" />
                </CheckboxGroup>
                <RadioGroup name="priority" label="Priority Level (RadioGroup)" defaultValue="high" orientation="horizontal">
                    <Radio value="low" label="Low" />
                    <Radio value="medium" label="Medium" />
                    <Radio value="high" label="High" />
                </RadioGroup>
                <div className="flex items-center pt-1">
                    <Switch
                        name="publish_now"
                        value="1"
                        label="Publish Immediately (Switch)"
                        description="Activate release right after server confirmation."
                        defaultChecked
                    />
                </div>
                <Range
                    name="confidence_score"
                    label="Confidence Score (Range)"
                    min={0}
                    max={100}
                    step={5}
                    defaultValue={80}
                    showValue
                    valueSuffix="%"
                />
            </div>
            <FormActions>
                <Button type="reset" variant="secondary">Reset</Button>
                <Button type="submit" variant="primary">Submit &amp; Inspect Server Data</Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormAllRichMediaDemo() {
    const [pondFiles, setPondFiles] = React.useState<File[]>([]);

    return (
        <VibeForm
            ajax
            encType="multipart/form-data"
            action={REACT_FORM_ACTION}
            method="POST"
            status="toast"
            delay={0}
            beforeRequest={({ formData }) => {
                if (pondFiles.length > 0 && !formData.has('attachments[]')) {
                    pondFiles.forEach((file) => formData.append('attachments[]', file));
                }
            }}
            statusMessages={{ success: 'Files, rich HTML & milestones received by server!' }}
            onSuccess={(data) => emitFormServerPayload(data, 'Filepond, InputFile, Editor & DynamicForm')}
            className="w-full space-y-5 rounded-xl border border-border bg-card p-5"
        >
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <InputFile
                    name="cover_image"
                    label="Cover Image (InputFile)"
                    accept="image/*"
                />
                <Filepond
                    name="attachments"
                    label="Attachments (Filepond)"
                    multiple
                    maxFiles={3}
                    maxFileSize="5MB"
                    onFilesChange={setPondFiles}
                />
            </div>

            <Editor
                name="article_html"
                label="Rich Content (Editor)"
                height={200}
                defaultValue="<p>Formatted <strong>HTML content</strong> posted directly to Laravel.</p>"
            />

            <DynamicForm
                name="milestones"
                label="Project Milestones (DynamicForm)"
                variant="card"
                min={1}
                max={4}
                fields={[
                    { name: 'title', label: 'Milestone', placeholder: 'Phase 1 Launch' },
                    { name: 'owner', label: 'Owner', placeholder: 'Alex Morgan' },
                    {
                        name: 'status',
                        label: 'Status',
                        type: 'select',
                        options: [
                            { value: 'planned', label: 'Planned' },
                            { value: 'active', label: 'In Progress' },
                            { value: 'done', label: 'Done' },
                        ],
                    },
                ]}
                defaultItems={[
                    { id: 'm-1', title: 'Core Release', owner: 'Alex Morgan', status: 'active' },
                ]}
            />

            <FormActions>
                <Button type="reset" variant="secondary">Reset</Button>
                <Button type="submit" variant="primary">Submit &amp; Inspect Server Data</Button>
            </FormActions>
        </VibeForm>
    );
}
