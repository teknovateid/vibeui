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
    const [email, setEmail] = React.useState('team@teknovate.id');
    const [role, setRole] = React.useState('maintainer');
    const [notes, setNotes] = React.useState('');
    const [agree, setAgree] = React.useState(true);
    const [processing, setProcessing] = React.useState(false);
    const [errors, setErrors] = React.useState<Record<string, string>>({});

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        const nextErrors: Record<string, string> = {};
        if (!email.includes('@')) nextErrors.email = 'Please enter a valid work email address.';
        if (notes.trim().length < 8) nextErrors.notes = 'Provide at least 8 characters describing your setup.';
        if (!agree) nextErrors.agree = 'You must accept the workspace terms.';

        if (Object.keys(nextErrors).length > 0) {
            setErrors(nextErrors);
            toast.error('Please fix the highlighted validation errors.');
            return;
        }

        setErrors({});
        setProcessing(true);
        window.setTimeout(() => {
            setProcessing(false);
            toast.success('Profile synced with Inertia/Axum handler.');
        }, 650);
    };

    return (
        <VibeForm errors={errors} processing={processing} onSubmit={handleSubmit} className="w-full max-w-lg mx-auto">
            <Card>
                <CardHeader>
                    <CardTitle>Workspace Onboarding Form</CardTitle>
                    <CardDescription>
                        Works seamlessly with Inertia useForm() data, processing state, and server validation bags.
                    </CardDescription>
                </CardHeader>
                <CardContent className="space-y-4">
                    <Input
                        name="email"
                        type="email"
                        label="Work Email"
                        required
                        value={email}
                        onChange={(e) => setEmail(e.currentTarget.value)}
                        error={normalizeInertiaError(errors, 'email')}
                    />
                    <Select
                        name="role"
                        label="Member Role"
                        value={role}
                        onValueChange={(v) => setRole(String(v))}
                        options={[
                            { value: 'owner', label: 'Owner' },
                            { value: 'maintainer', label: 'Maintainer' },
                            { value: 'viewer', label: 'Viewer' },
                        ]}
                    />
                    <Textarea
                        name="notes"
                        label="Architecture Notes"
                        placeholder="Describe your backend API setup..."
                        autoResize
                        value={notes}
                        onChange={(e) => setNotes(e.currentTarget.value)}
                        error={normalizeInertiaError(errors, 'notes')}
                    />
                    <Checkbox
                        name="agree"
                        label="I agree to enforce API schema contracts"
                        checked={agree}
                        onCheckedChange={setAgree}
                        error={normalizeInertiaError(errors, 'agree')}
                    />
                </CardContent>
                <CardFooter className="flex items-center justify-between gap-2">
                    <Button
                        type="button"
                        variant="secondary"
                        size="sm"
                        onClick={() =>
                            setErrors({
                                email: 'The selected email domain is not allowed in this organization.',
                                notes: 'Architecture summary cannot be blank on production clusters.',
                            })
                        }
                    >
                        Simulate 422 Errors
                    </Button>
                    <Button type="submit" variant="primary" loading={processing}>
                        Submit Form
                    </Button>
                </CardFooter>
            </Card>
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
                <Button type="submit" variant="primary" size="sm">Complete Order</Button>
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
                    size="sm"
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
                    size="sm"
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
                    <Button size="xs" variant={mode === 'toast' ? 'primary' : 'secondary'} onClick={() => setMode('toast')}>
                        toast
                    </Button>
                    <Button size="xs" variant={mode === 'alert' ? 'primary' : 'secondary'} onClick={() => setMode('alert')}>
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
                    <Button type="submit" variant="primary" size="sm">Apply with Confirm</Button>
                </FormActions>
            </VibeForm>
        </div>
    );
}
