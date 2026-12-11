<?php

return [
    'form' => [
        'title' => 'Form',
        'description' => 'Accessible React `<VibeForm>` container integrating `@inertiajs/react` `useForm()` validation bags, `sessionStorage`/`localStorage` auto-draft persistence (`saveToStorage` & `useVibeFormDraft()`), built-in `ajax` fetch with automatic 422 mapping, toast/alert feedback (`status`), confirmation modals (`confirmSubmit`), and context-aware `<FormSection>`, `<FormActions>`, and `useFieldError()` helpers.',
        'usage' => [
            'desc' => 'Wrap any Vibe form controls inside `<VibeForm>` with `errors`, `processing`, and `onSubmit` (or enable `ajax` + `action`). Nested inputs consume validation messages automatically via `useFieldError()`.',
        ],
        'sections' => [
            'session_storage' => [
                'title' => 'Temporary Draft Recovery (`storageType="session"`)',
                'desc' => 'Enable `saveToStorage` alongside an explicit `id` and `storageType="session"` to capture form inputs in `sessionStorage` so accidental refreshes restore user drafts while clearing cleanly upon submit.',
            ],
            'local_storage' => [
                'title' => 'Persistent Local Drafts & `useVibeFormDraft()` Hook',
                'desc' => 'Set `storageType="local"` with `expireHours={48}` on `<VibeForm>`, or bind `useVibeFormDraft()` directly inside controlled React state for long-lived drafts with configurable TTL expiration.',
                'security_title' => 'Sensitive Field Exclusion',
                'security_body' => 'Passwords, file inputs, and hidden fields are automatically excluded from draft persistence, and drafts clear immediately upon valid submission or explicit `clearDraft()`.',
            ],
            'sections_context' => [
                'title' => 'Two-Column `<FormSection>`, `<FormActions>` & Validation Context',
                'desc' => 'Structure desktop forms with two-column `<FormSection>` fieldsets and consume scalar or array server validation messages deeply using `useFieldError()` and `useFormStatus()` without manual prop drilling.',
                'rust_title' => 'Backend 422 Validation Error Shape (Axum / Laravel)',
            ],
            'card_modal' => [
                'title' => 'Forms Inside `<Modal>` & `<Sheet>` Drawers',
                'desc' => 'Nest `<VibeForm>` cleanly inside Top-Layer `<Modal>` dialogs or slide-over `<Sheet>` drawers while keeping validation boundaries, footer alignment, and closing lifecycles intact.',
            ],
            'notifications_confirm' => [
                'title' => 'Status Notifications (`status`) & Pre-Submit Confirmation (`confirmSubmit`)',
                'desc' => 'Trigger automatic toast or modal status feedback (`status="toast"` or `status="alert"`) and gate destructive or production mutations behind `confirmSubmit` via `AlertProvider`.',
            ],
        ],
        'props' => [
            'id' => 'Unique DOM ID required when enabling `saveToStorage` draft persistence.',
            'errors' => 'Validation error dictionary (scalar strings or `string[]` arrays, including `items[0][name]` paths).',
            'processing' => 'Marks `<form aria-busy="true">`, blocks duplicate submits, and exposes loading state via `useFormStatus()`.',
            'isDirty' => 'Explicit dirty flag override paired with `preventUnsaved` (tracked automatically on DOM input when omitted).',
            'preventUnsaved' => 'Registers `beforeunload` confirmation guard whenever unsaved form edits are present.',
            'autoSubmit' => 'Allows standard form submission behavior (`true` default; IME composition guards prevent accidental Enter submits).',
            'saveToStorage' => 'Automatically persists non-sensitive field values to Web Storage under `vibe-form:<id>`.',
            'storageType' => 'Target Web Storage store for draft recovery (`session` or `local`).',
            'expireHours' => 'Hours before persisted `local`/`session` drafts automatically invalidate and delete.',
            'ajax' => 'Intercepts submit and executes `fetch()` JSON/multipart submission with CSRF header and automatic 422 error mapping.',
            'headers' => 'Custom headers merged onto outgoing `ajax` `fetch` requests.',
            'params' => 'Extra key/value fields appended into outgoing `FormData` before `ajax` submission.',
            'credentials' => 'Fetch credentials mode (`same-origin`, `include`, `omit`).',
            'beforeRequest' => 'Hook invoked right before sending `ajax` request; return `false` to abort or return custom `RequestInit`.',
            'requestInit' => 'Additional `RequestInit` overrides passed directly to `fetch()`.',
            'status' => 'Automatic feedback presentation mode after submit completes (`toast`, `alert`, boolean, or `false`).',
            'statusMessages' => 'Custom copy overrides for `success`, `error`, and `validationError` feedback states.',
            'confirmSubmit' => 'Prompts user via `AlertProvider` dialog (or `window.confirm` fallback) before executing submission.',
            'delay' => 'Optional delay in milliseconds awaited before invoking `redirectTo`.',
            'redirectTo' => 'Target URL navigated to automatically after successful submission.',
            'clearErrors' => 'Callback invoked when clearing prior validation errors cleanly.',
            'onSuccess' => 'Callback receiving parsed response JSON/text and `Response` object after HTTP 2xx ajax completion.',
            'onError' => 'Callback receiving error/422 payload when ajax submission fails.',
            'onSubmit' => 'Custom submit handler called after confirmation gates and duplicate-submit guards pass.',
            'className' => 'Additional Tailwind utility classes applied to `<form>`.',
        ],
        'propGroups' => [
            'layout' => [
                'title' => 'Form Layout & Field Primitives',
                'desc' => 'Accessible layout components and label/message builders shared across Vibe UI React forms.',
                'headers' => ['Export', 'Props / Signature', 'Purpose'],
                'items' => [
                    'FormSection' => 'Responsive 2-column fieldset group pairing sticky/left description headings with right control grids.',
                    'FormActions' => 'Right-aligned wrapping flex action footer for Cancel/Reset/Submit button pairs.',
                    'FieldLabel' => 'Accessible `<label>` with red `*` indicator and description text block.',
                    'FieldMessage' => 'Unified destructive error alert and secondary info caption linked by ID.',
                    'buildDescribedBy' => 'Computes space-delimited `aria-describedby` ID string cleanly when description, info, or error exist.',
                ],
            ],
            'hooks' => [
                'title' => 'Draft & Context Hooks (`useVibeFormDraft`, `useFieldError`, `normalizeInertiaError`)',
                'desc' => 'Stateful hooks and error utilities consumed anywhere inside `<VibeForm>` subtrees.',
                'headers' => ['Helper / Hook', 'Signature', 'Purpose'],
                'items' => [
                    'useVibeFormDraft' => 'Debounced draft persistence hook returning `{ clearDraft }` for controlled React form state.',
                    'useFormErrors' => 'Reads the merged Inertia + AJAX validation bag dictionary from nearest `<VibeForm>`.',
                    'useFormStatus' => 'Reads live `{ processing, dirty }` state from nearest `<VibeForm>` for Submit button disable/loading flags.',
                    'useFieldError' => 'Resolves normalized scalar error string for any dotted or bracket field name.',
                    'normalizeInertiaError' => 'Converts `string | string[] | undefined` and `items[0][url]` bracket notation safely.',
                ],
            ],
        ],
    ],
];
