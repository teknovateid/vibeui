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
    FormActions,
    FormSection,
    Input,
    Modal,
    ModalFooter,
    Select,
    Sheet,
    SheetFooter,
    Textarea,
    VibeForm,
    normalizeInertiaError,
    useFieldError,
    useFormStatus,
    useVibeFormDraft,
    useVibeToast,
} from '../index';

export function FormDemo() {
    const toast = useVibeToast();
    const [fullName, setFullName] = React.useState('');
    const [email, setEmail] = React.useState('');
    const [processing, setProcessing] = React.useState(false);

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        setProcessing(true);
        window.setTimeout(() => {
            setProcessing(false);
            toast.success('Saved!');
        }, 400);
    };

    return (
        <VibeForm
            status
            processing={processing}
            onSubmit={handleSubmit}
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
            <Button type="submit" variant="primary" loading={processing}>
                Save Profile
            </Button>
        </VibeForm>
    );
}

export function FormBasicUsageDemo() {
    const toast = useVibeToast();

    return (
        <VibeForm
            onSubmit={(e) => {
                e.preventDefault();
                toast.success('Contact message sent.');
            }}
            className="w-full max-w-md space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <Input name="full_name" label="Full Name" placeholder="Alex Morgan" required />
            <Input name="email" type="email" label="Work Email" placeholder="alex@company.com" required />
            <Textarea name="message" label="Message" placeholder="Write your inquiry..." rows={3} />
            <FormActions>
                <Button type="submit" variant="primary">Send Message</Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormSessionStorageDemo() {
    const toast = useVibeToast();

    return (
        <VibeForm
            id="checkout-session-form"
            saveToStorage
            storageType="session"
            onSubmit={(e) => {
                e.preventDefault();
                toast.success('Order saved — session draft cleared automatically.');
            }}
            className="w-full max-w-md space-y-4 rounded-xl border border-border bg-card p-5"
        >
            <div className="flex items-center justify-between">
                <span className="text-xs font-semibold text-foreground">Session Draft Recovery</span>
                <Badge variant="info" size="xs">sessionStorage</Badge>
            </div>
            <Input name="recipient" label="Recipient Name" placeholder="Type & reload tab to test draft recovery..." />
            <Input name="city" label="Shipping City" placeholder="Bandung / Jakarta" />
            <FormActions>
                <Button type="submit" variant="primary">Complete Order</Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormLocalStorageDemo() {
    const toast = useVibeToast();
    const [draft, setDraft] = React.useState({ title: '', body: '' });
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
        <div className="w-full max-w-lg space-y-3 rounded-xl border border-border bg-card p-5">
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
                <Button
                    type="button"
                    variant="primary"
                    onClick={() => {
                        clearDraft();
                        toast.success('Published article & cleared local draft.');
                    }}
                >
                    Publish Article
                </Button>
            </FormActions>
        </div>
    );
}

function DeepCompanyInput() {
    const error = useFieldError('company');
    const { processing } = useFormStatus();
    const [company, setCompany] = React.useState('');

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
            onSubmit={(e) => {
                e.preventDefault();
                setErrors({ company: ['Organization domain is required for SSO.'] });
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
                    label="Receive security advisories"
                    checked={digest}
                    onCheckedChange={setDigest}
                />
            </FormSection>
            <FormActions>
                <Button type="button" variant="secondary" onClick={() => setErrors({})}>
                    Clear Errors
                </Button>
                <Button type="submit" variant="primary">
                    Test Context Error
                </Button>
            </FormActions>
        </VibeForm>
    );
}

export function FormCardModalDemo() {
    const toast = useVibeToast();
    const [modalOpen, setModalOpen] = React.useState(false);
    const [sheetOpen, setSheetOpen] = React.useState(false);

    return (
        <div className="flex flex-wrap items-center justify-center gap-3">
            <Button variant="secondary" onClick={() => setModalOpen(true)}>Open Modal Form</Button>
            <Button variant="secondary" onClick={() => setSheetOpen(true)}>Open Slide-Over Form</Button>

            <Modal
                open={modalOpen}
                onOpenChange={setModalOpen}
                size="md"
                title="Create Workspace"
                description="Submit right inside a Top-Layer modal dialog."
            >
                <VibeForm
                    className="space-y-4"
                    onSubmit={(e) => {
                        e.preventDefault();
                        toast.success('Project created via modal form.');
                        setModalOpen(false);
                    }}
                >
                    <Input name="workspace" label="Workspace Name" placeholder="Core Infrastructure" required />
                    <Input name="slug" label="Slug" placeholder="core-infra" />
                    <ModalFooter className="px-0 pb-0">
                        <Button type="button" variant="secondary" onClick={() => setModalOpen(false)}>Cancel</Button>
                        <Button type="submit" variant="primary">Create Workspace</Button>
                    </ModalFooter>
                </VibeForm>
            </Modal>

            <Sheet
                open={sheetOpen}
                onOpenChange={setSheetOpen}
                position="right"
                size="sm"
                title="Invite Team Member"
                description="Side drawer workflow with form submit footer."
            >
                <VibeForm
                    className="flex flex-col gap-4"
                    onSubmit={(e) => {
                        e.preventDefault();
                        toast.success('Invitation sent.');
                        setSheetOpen(false);
                    }}
                >
                    <Input name="invite_email" type="email" label="Email Address" placeholder="dev@teknovate.id" required />
                    <Textarea name="invite_note" label="Welcome Message" rows={3} placeholder="Welcome to the engineering workspace..." />
                    <SheetFooter className="px-0 pb-0 mt-auto">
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
                status={mode}
                confirmSubmit={{
                    title: 'Deploy Configuration?',
                    message: 'Updated rate-limit rules will take effect across edge nodes immediately.',
                    confirmText: 'Yes, Deploy Now',
                    cancelText: 'Cancel',
                }}
                statusMessages={{ success: 'Edge policy updated successfully!' }}
                ajax
                beforeRequest={() => false}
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
