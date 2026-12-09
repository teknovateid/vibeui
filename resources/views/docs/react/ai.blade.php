@php
    $agentsRulesSnippet = <<<'MARKDOWN'
# Frontend UI Stack (React 19 + TypeScript + Vibe UI)

1. Import components from `vibeui` (`import { Button, Input, Modal, Table, VibeForm } from 'vibeui'`).
2. NEVER output PHP, Blade (`<vibe:*>`), Composer, Artisan, or Livewire (`wire:model`) code in React/Rust views.
3. NEVER use a `pill` prop on `<Button>` or `<Input>` — use `className="rounded-full"`.
4. Always use `variant="secondary"` for supporting/non-critical action `<Button>`s; reserve `outline` strictly for showcase galleries.
5. Pass `normalizeInertiaError(errors, 'field')` for Inertia validation errors inside `<VibeForm>`.
6. Keep browser APIs inside `useEffect` (`typeof window !== 'undefined'`) so SSR (`npm run build:ssr`) passes with zero hydration mismatches.
MARKDOWN;

    $cliInspect = <<<'BASH'
# Inspect all CLI-installable React component slugs
npx vibeui list

# Copy local source files into resources/js/components/vibe for direct AI inspection & customization
npx vibeui add modal table input vibe-form
BASH;

    $aiToolsTable = [
        ['.agents/skills/vibeui-react/SKILL.md', 'Agent Skill', 'Antigravity / Codex / Claude', 'Teaches component names, Inertia useForm patterns, Top Layer dialogs, and banned patterns.'],
        ['node_modules/vibeui/dist/index.d.ts', 'Type Declarations', 'TypeScript Language Server', 'Exact strongly-typed prop unions for every React component, hook, and utility.'],
        ['npx vibeui list / add <slug>', 'CLI Tooling', 'Terminal / Agent Runner', 'Lists exact supported slugs or materializes local editable TSX inside resources/js/components/vibe/.'],
        ['npx tsc --noEmit && npm run build:ssr', 'Verification', 'CI / Local Check', 'Catches fabricated props, missing types, and SSR unsafe browser calls automatically.'],
    ];

    $guardrailsTable = [
        ['Framework Scope', 'Mixing <vibe:input> Blade tags or wire:model into .tsx files', 'Use React <Input> with value / onChange and @inertiajs/react useForm().'],
        ['Pill Styling', 'Passing pill={true} to <Button> or <Input>', 'Use Tailwind utility className="rounded-full".'],
        ['Supporting Buttons', 'Using variant="outline" for Cancel/Reset actions', 'Use variant="secondary" for supporting and non-critical actions.'],
        ['Server Error Bag', 'Checking errors.field[0] manually in JSX', 'Pass normalizeInertiaError(errors, \'field\') or useFieldError(\'field\').'],
        ['Blade-Only Features', 'Generating DataTable, FilePond, or Editor imports in vibeui', 'Compose <Table> + <TablePagination> or <InputFile> from vibeui.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.ai.title')"
    :description="__('docs/react.pages.ai.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.ai'), 'url' => route('docs.react.ai')],
    ]"
    currentRoute="docs.react.ai"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        secondaryBadge="AI & Skills"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.ai.title')"
        :description="__('docs/react.pages.ai.description')"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/react.pages.ai.callout_title')">
        {{ __('docs/react.pages.ai.callout_body') }}
    </x-docs.ui.callout>

    <x-docs.ui.section id="skills" :title="__('docs/react.pages.ai.skills_title')" :description="__('docs/react.pages.ai.skills_desc')">
        <x-docs.ui.props-table :headers="['Artifact', 'Kind', 'Client', 'Purpose']" :items="$aiToolsTable" />
    </x-docs.ui.section>

    <x-docs.ui.section id="workspace-rules" :title="__('docs/react.pages.ai.rules_title')" :description="__('docs/react.pages.ai.rules_desc')" divider>
        <div class="space-y-4">
            <vibe:highlight language="markdown" title="AGENTS.md / .cursor/rules/vibeui-react.mdc" :lineNumbers="true" :code="$agentsRulesSnippet" />
            <vibe:highlight language="bash" title="CLI Discovery" :code="$cliInspect" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="guardrails" :title="__('docs/react.pages.ai.guardrails_title')" :description="__('docs/react.pages.ai.guardrails_desc')" divider>
        <x-docs.ui.props-table :headers="['Rule', 'Avoid', 'Use Instead']" :items="$guardrailsTable" />
    </x-docs.ui.section>

    <x-docs.ui.section id="prompts" :title="__('docs/react.pages.ai.prompts_title')" :description="__('docs/react.pages.ai.prompts_desc')" divider>
        <div class="grid grid-cols-1 gap-3">
            @foreach (__('docs/react.pages.ai.prompt_examples') as $prompt)
                <div class="rounded-xl border border-border bg-card px-4 py-3 text-sm text-foreground font-mono">
                    "{{ $prompt }}"
                </div>
            @endforeach
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
