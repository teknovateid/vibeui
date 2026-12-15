<?php

return [
    'title' => 'Form',
    'badge' => 'Component',
    'group' => 'UI Components',
    'description' => 'Smart form wrapper component engineered for seamless AJAX submission, debounced draft auto-saving to sessionStorage or localStorage, automatic state restoration on reloads or modal/sheet openings, automatic error alerts, and in-place HTTP 423 password confirmation.',

    'hero_preview' => [
        'title' => 'AJAX Form Submission Preview',
        'name_label' => 'Full Name',
        'name_placeholder' => 'Alex Morgan',
        'email_label' => 'Work Email',
        'email_placeholder' => 'alex@company.com',
        'submit_btn' => 'Save Profile',
    ],

    'installation' => [
        'title' => 'Installation',
        'desc' => 'Publish the Form component along with `form.js` and optional Passkey verification script via the Artisan CLI.',
        'cli_title' => 'Terminal',
    ],

    'usage' => [
        'title' => 'Usage',
        'desc' => 'Wrap standard fields inside `<vibe:form>` with automatic AJAX submission and toast feedback.',
        'blade_title' => 'Basic AJAX Form',
    ],

    // Section 1: Basic Usage
    'basic_usage' => [
        'title' => 'Basic Usage',
        'desc' => 'Use `<vibe:form>` to encapsulate input fields and actions. It accepts standard HTML form attributes such as `action`, `method`, and Alpine/Livewire directives.',
        'preview_title' => 'Simple Contact Form',
        'name_label' => 'Full Name',
        'name_placeholder' => 'Enter your full name...',
        'email_label' => 'Email Address',
        'email_placeholder' => 'name@example.com',
        'message_label' => 'Message / Inquiry',
        'message_placeholder' => 'Write your message here...',
        'submit_btn' => 'Send Message',
    ],

    // Section 2: Session Storage (storageType="session")
    'session_storage' => [
        'title' => 'Draft Persistence in Session Storage (storageType="session")',
        'desc' => 'For temporary or sensitive forms, specify `storage-type="session"` with `:save-to-storage="true"`. Draft data stays inside `window.sessionStorage` across refreshes and clears automatically when the browser tab closes.',
        'preview_title' => 'Session Storage Form (Tab-Scoped)',
        'checkout_title' => 'Temporary Checkout & Transaction Data',
        'card_holder' => 'Account / Card Holder Name',
        'card_number' => 'Transaction ID / Reference',
        'notes' => 'Transaction Special Instructions',
        'notes_placeholder' => 'Enter special notes...',
        'submit_btn' => 'Process Transaction',
        'clear_btn' => 'Clear Session Draft',
        'badge' => 'Session Storage Active',
        'hint' => 'Data is saved into this tab\'s `sessionStorage`. Refresh to verify draft preservation, or close the tab to verify automatic cleanup.',
    ],

    // Section 3: Local Storage (storageType="local")
    'local_storage' => [
        'title' => 'Long-Term Drafts in Local Storage (storageType="local")',
        'desc' => 'Use `storage-type="local"` for long-form inputs like articles or multi-step forms. Data writes to `window.localStorage` and persists across browser restarts until `expire-hours` elapses.',
        'preview_title' => 'Article Draft Form (Local Storage)',
        'article_title' => 'Article Title / Long Document',
        'article_placeholder' => 'Type article draft title...',
        'content_label' => 'Full Content',
        'content_placeholder' => 'Type extensive draft content to be persisted across browser sessions...',
        'submit_btn' => 'Publish Draft',
        'reset_btn' => 'Reset Form',
        'hint' => 'Data is cached in `localStorage` so drafts remain safe even after closing and reopening your browser.',
        'security_title' => 'Security Notice: Avoid Storing Confidential / Sensitive Data in Local Storage',
        'security_desc' => '`window.localStorage` stores unencrypted plain text readable by any JavaScript running on the same origin.',
        'security_points' => [
            'sensitive' => 'Avoid sensitive credentials: never cache passwords, credit card numbers, CVV codes, PINs, tokens, or sensitive PII.',
            'shared_device' => 'Shared devices: data in `localStorage` is not cleared when windows close and may expose drafts on shared computers.',
            'alternative' => 'Prefer session storage: for checkout or temporary payment forms, use `storage-type="session"` so data clears when the tab closes.',
        ],
    ],

    // Section 4: Multi-Column Grid Layout
    'grid_layout' => [
        'title' => 'Multi-Column Grid Layouts',
        'desc' => 'Organize input fields responsively using Tailwind grid utility classes directly on `<vibe:form class="grid grid-cols-1 md:grid-cols-2 gap-4">`.',
        'preview_title' => 'Multi-Column Registration Form',
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'phone' => 'Phone / WhatsApp Number',
        'role' => 'Job Title',
        'address' => 'Full Street Address',
        'address_placeholder' => 'Street address, building number, suite...',
        'save_btn' => 'Register Account',
        'cancel_btn' => 'Cancel',
    ],

    // Section 5: Card Form Layout
    'card_form' => [
        'title' => 'Form inside Card Component',
        'desc' => 'Pair `<vibe:card>` with `<vibe:form>` for clean settings panels and registration layouts.',
        'preview_title' => 'Account Profile Settings',
        'card_title' => 'Profile Information',
        'card_desc' => 'Update your personal information and preferences used across the platform.',
        'username' => 'Username',
        'bio' => 'Short Bio',
        'bio_placeholder' => 'Tell us briefly about your role and expertise...',
        'save_changes' => 'Save Changes',
        'cancel_btn' => 'Cancel',
    ],

    // Section 5b: All Vibe Components in Form
    'all_components' => [
        'title' => 'All Vibe Components in Form (Complete Server Payload)',
        'desc' => 'Every Vibe UI Blade input serializes directly into `FormController::store` via `<vibe:form>`—including specialized inputs (`vibe:input.otp`, `currency`, `phone`, `multiple`), `vibe:select` & `vibe:select.remote`, choices, `vibe:range`, `vibe:date-time`, `vibe:input.file`, `vibe:filepond`, `vibe:editor`, and `vibe:dynamic-form`. Click Submit on any section below to inspect the received server payload.',
        'inputs_preview' => '1. Specialized Inputs & Textareas (Input, OTP, Currency, Phone, Multiple, Prompt)',
        'selection_preview' => '2. Select, Select Remote, Choices, Range & DateTime',
        'rich_media_preview' => '3. File Uploads (Input File, Filepond), Rich Editor & Dynamic Form',
        'reset_btn' => 'Reset',
        'submit_btn' => 'Submit & Inspect Server Data',
    ],

    // Section 6: Modal & Sheet Awareness
    'modal_sheet' => [
        'title' => 'Modal & Sheet Integration',
        'desc' => '`<vibe:form>` listens automatically to `open-modal` and `open-sheet` events so drafts restore cleanly whenever a dialog or slide-out sheet opens.',
        'preview_title' => 'Interactive Modal & Sheet Form Submission',
        'open_modal_btn' => 'Open Modal Form',
        'open_sheet_btn' => 'Open Sheet Form',
        'modal_title' => 'Create Workspace (Modal Form)',
        'modal_submit_btn' => 'Save & Inspect Server Data',
        'sheet_title' => 'Quick Feedback (Sheet Form)',
        'sheet_submit_btn' => 'Send & Inspect Server Data',
        'card_title' => 'Automatic Window Events Support',
        'card_subtitle' => 'Compatible with Livewire resets and dynamic modal dialogs.',
        'card_desc' => 'When `<vibe:form>` is placed inside `<vibe:modal>` or `<vibe:sheet>`, it detects browser `open-modal` and `open-sheet` events to restore user draft values even after Livewire re-renders.',
    ],

    // Section 7: Notifications
    'notifications' => [
        'title' => 'Automatic Error Notifications (:status="true")',
        'desc' => 'Enable `:status="true"` (or `status="toast"`) so `<vibe:form>` displays error notifications on failed requests. Set `status="alert"` for modal alerts. Configure success feedback via `onSuccess`.',
        'toast_preview' => 'status="toast" — Error Toast (default)',
        'alert_preview' => 'status="alert" — Error Alert Pop-up',
        'error_parsing_title' => 'Automatic Error Parsing',
        'error_parsing_desc' => 'When a request fails, server HTTP status codes map automatically to clear user messages.',
        'columns' => [
            'status' => 'HTTP Status',
            'title' => 'Notification Title',
            'message' => 'Message',
        ],
        'rows' => [
            ['422 Unprocessable Entity', 'Validation Failed', 'Displays clean Laravel validation error summaries per field.'],
            ['405 Method Not Allowed', '405 Method Not Allowed', 'HTTP method not supported. Check form method or route definition.'],
            ['419 Page Expired', '419 Page Expired', 'CSRF token expired or invalid. Please refresh the page.'],
            ['401 Unauthorized', '401 Unauthenticated', 'Your login session has ended. Please log in again.'],
            ['403 Forbidden', '403 Forbidden', 'You do not have permission to perform this action.'],
            ['404 Not Found', '404 Endpoint Not Found', 'The requested endpoint or record was not found on the server.'],
            ['423 Locked', '423 Password Confirmation Required', 'Triggers in-place password confirmation modal before replaying submit.'],
            ['429 Too Many Requests', '429 Too Many Requests', 'Too many requests. Please wait a moment and try again.'],
            ['500 Server Error', '500 Internal Server Error', 'Server error message or generic failure fallback.'],
            ['Network Failure', 'Network Error', 'Unable to reach the server. Please check your internet connection.'],
        ],
    ],

    // Section 8: Post-Submit Actions
    'post_submit' => [
        'title' => 'Post-Submit Actions (onSuccess, delay, redirect-to)',
        'desc' => 'Use `onSuccess` to execute JavaScript expressions after submission succeeds. The scope injects `$el`, `$vibe`, `data`, and `response`.',
        'preview_sheet' => 'onSuccess: Toast + Close Sheet after submit',
        'preview_reset' => 'onSuccess: Auto Reset Form via $el.reset()',
        'reset_hint' => 'Enter your name and quick message, then submit to see the form clear automatically via `$el.reset()`.',
        'sheet_btn' => 'Open Form Sheet',
        'sheet_title' => 'Form inside Sheet Drawer',
        'sheet_save' => 'Save Changes',
        'columns' => [
            'prop' => 'Attribute',
            'example' => 'Example Value',
            'desc' => 'Description',
        ],
        'rows' => [
            ['onSuccess', "\$el.reset(); \$vibe.toast.success('Data sent!')", 'Resets all form inputs via `$el.reset()` and shows a success toast.'],
            ['onSuccess', "\$vibe.sheet('demo-form-sheet').close(); \$vibe.toast.success('Saved!')", 'Closes the sheet drawer and displays a success toast after submission.'],
            ['onSuccess', "\$vibe.modal('demo-form-modal').close(); \$vibe.toast.success('Saved!')", 'Closes the dialog modal and displays a success toast after submission.'],
            ['delay', '500', 'Delay in milliseconds before `onSuccess` or `redirectTo` runs.'],
            ['redirectTo', '/users', 'Destination URL redirected to after successful submit (or resolved from `data.redirect`).'],
        ],
        'scope_title' => 'Callback Scope Variables (onSuccess & onError)',
        'scope_desc' => 'Variables automatically injected inside the execution scope of `onSuccess` and `onError` handlers:',
        'scope_columns' => [
            'variable' => 'Variable',
            'type' => 'Data Type',
            'desc' => 'Purpose & Description',
        ],
        'scope_rows' => [
            ['$el', 'HTMLFormElement', 'Direct reference to the DOM `<form>` element (`$el.reset()`, `$el.querySelector(...)`).'],
            ['$vibe', 'Object', 'Global Vibe UI helpers including `$vibe.toast`, `$vibe.alert`, `$vibe.sheet()`, and `$vibe.modal()`.'],
            ['data', 'Object | string', 'Parsed JSON payload returned from the server endpoint (e.g. `data.message`, `data.redirect`).'],
            ['response', 'Response', 'Browser Fetch API Response object (`response.status`, `response.ok`, `response.headers`).'],
        ],
    ],

    // Section 9: Confirm Submit
    'confirm_submit' => [
        'title' => 'Submit Confirmation (submit())',
        'desc' => 'Prompt users before submitting by calling `$vibe.alert.confirm(message, callback, title?)` alongside the built-in `submit()` helper (`() => submit()`, without `this`).',
        'preview_confirm' => 'Confirmation via $vibe.alert.confirm + submit()',
        'preview_custom' => 'Confirmation with Custom Title',
        'btn_confirm' => 'Save with Confirmation',
        'btn_delete' => 'Delete Data',
        'confirm_message' => 'Are you sure you want to save this data?',
        'delete_confirm_message' => 'This action cannot be undone. Are you sure you want to delete?',
        'delete_confirm_title' => 'Confirm Deletion',
        'columns' => [
            'api' => 'API',
            'signature' => 'Signature',
            'desc' => 'Description',
        ],
        'rows' => [
            ['submit()', 'submit()', 'Built-in AJAX submit method inside `<vibe:form>` scope (`() => submit()`).'],
            ['$vibe.alert.confirm()', 'confirm(message, onConfirm, title?)', 'Displays confirmation alert; invokes `onConfirm` when confirmed.'],
            ['$vibe.alert.confirm()', 'confirm({ message, title, ... })', 'Object form supporting full Alert styling, icon, and blur options.'],
        ],
    ],

    // Section 10: Password Confirm
    'password_confirm' => [
        'title' => 'In-Place Password Confirmation (Sudo Mode / HTTP 423)',
        'desc' => 'When routes return `HTTP 423` (Locked) from Laravel `confirm` middleware, `<vibe:form>` opens an in-place password/passkey verification modal and automatically replays the pending submit.',
        'preview_title' => 'Auto-Replay Submit with In-Place Password Confirmation',
        'btn_submit' => 'Submit Protected Data',
        'card_title' => 'High-Risk / Protected Area',
        'card_desc' => 'If confirmation expires, a password verification modal opens in-place without losing your inputs.',
        'features_title' => 'Benefits of In-Place Confirmation',
        'features' => [
            [
                'title' => 'Zero Input Loss',
                'desc' => 'Users are never redirected away from the page, preserving all form fields.',
            ],
            [
                'title' => 'Seamless Auto-Replay',
                'desc' => 'Once verified, the original AJAX POST/PUT request replays automatically.',
            ],
            [
                'title' => 'Zero Configuration',
                'desc' => 'Enabled automatically on all AJAX forms; opt out with `:confirm-password="false"`.',
            ],
        ],
    ],

    // Section 11: Props Reference
    'props' => [
        'title' => 'API Reference',
        'desc' => 'Complete specification of props, comparison notes, and automated lifecycle features on `<vibe:form>`.',
        'form_title' => '<vibe:form> Props',
        'columns' => [
            'prop' => 'Prop',
            'type' => 'Type',
            'default' => 'Default',
            'desc' => 'Description',
        ],
    ],

    'features' => [
        'title' => 'Automated Mechanisms & Events',
        'columns' => [
            'feature' => 'Feature / Event',
            'desc' => 'Behavior & Usage',
        ],
    ],

    'ajax_alert' => [
        'success_title' => 'Form Testing (AJAX / Fetch) Successfully Posted to FormController!',
        'time_prefix' => 'Time:',
        'fields_suffix' => 'fields received via JSON (no refresh)',
        'view_payload_btn' => 'View JSON Payload',
    ],

    'props_items' => [
        'id' => 'Unique form ID. Required as draft key when `saveToStorage` is enabled.',
        'ajax' => 'Enable AJAX/fetch submission. When `false`, performs a standard browser POST redirect.',
        'saveToStorage' => 'Automatically save input drafts to browser storage on input changes (`requires id`).',
        'storageType' => 'Storage mechanism (`session` clears when tab closes; `local` persists across sessions).',
        'expireHours' => 'Draft expiration duration in hours before stale drafts are discarded.',
        'status' => 'Automatic error feedback notification style (`toast`, `alert`, `true`, or `false`).',
        'delay' => 'Milliseconds to wait before running `onSuccess` or `redirectTo` (`null` auto-delays `1000ms` when active).',
        'redirectTo' => 'Destination URL to navigate to after successful submission (overrides default reload behavior).',
        'onSuccess' => 'JavaScript expression evaluated after submission succeeds (`$el`, `$vibe`, `data`, `response`).',
        'onError' => 'JavaScript expression evaluated when submission fails (`$el`, `$vibe`, `data`, `response`).',
        'confirmPassword' => 'Intercept `HTTP 423` responses with an in-place password/passkey modal and auto-replay submit.',
        'confirmPasswordUrl' => 'Custom POST verification endpoint URL overriding default Laravel `password.confirm.post`.',
        'headers' => 'Extra HTTP request headers merged into AJAX `fetch` submission.',
        'params' => 'Extra query parameters appended onto the submission URL.',
        'credentials' => 'Fetch credentials policy (`same-origin`, `include`, or `omit`).',
        'beforeRequest' => 'JavaScript callback hook invoked with request context right before sending.',
        'request' => 'Additional Fetch `RequestInit` configuration array.',
        'autoSubmit' => 'Control auto-submission when embedded controls change (`auto`, `true`, or `false`).',
        'locale' => 'Explicit locale code overriding the current app locale for form feedback strings.',
    ],

    'storage_comparison' => [
        'title' => 'sessionStorage vs localStorage Comparison',
        'columns' => [
            'mechanism' => 'Mechanism',
            'location' => 'Location',
            'lifetime' => 'Data Lifetime',
            'best_for' => 'Best Use Cases',
        ],
        'session_location' => 'Browser (`sessionStorage`)',
        'session_lifetime' => 'Active browser tab only (discarded on close)',
        'session_best_for' => 'Checkout forms, payment transactions, multi-step wizards, sensitive fields.',
        'local_location' => 'Browser (`localStorage`)',
        'local_lifetime' => 'Across browser restarts (up to `expireHours`)',
        'local_best_for' => 'Long-form article drafts, complex profile screens, recurring documents (avoid secrets).',
    ],

    'features_items' => [
        'debounce' => 'Debounces input updates by `500ms` before persisting drafts to avoid UI lag.',
        'clear' => 'Automatically clears saved drafts from browser storage upon successful submission.',
        'modal_sheet' => 'Restores saved drafts automatically when parent `<vibe:modal>` or `<vibe:sheet>` opens.',
        'sanitize' => 'Excludes file inputs, CSRF tokens (`_token`), and internal Livewire fields from draft storage.',
    ],
];
