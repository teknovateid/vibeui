@php
    $proseTsx = <<<'TSX'
export function ArticleContent() {
  return (
    <article className="vibe-prose max-w-[68ch]">
      <h1>Vibe UI Typography System</h1>
      <p className="vibe-lead">
        Consistent scale, readable measure, and tabular numerals across React and Blade surfaces.
      </p>
      <p>
        Use <code className="vibe-code-inline">tabular-nums</code> for prices and counters, or{' '}
        <kbd className="vibe-kbd">Ctrl</kbd> + <kbd className="vibe-kbd">K</kbd> for shortcuts.
      </p>
      <blockquote>
        Shared semantic utilities automatically invert across light and dark CSS tokens.
      </blockquote>
    </article>
  );
}
TSX;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.typography.title')"
    :description="__('docs/react.pages.typography.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.typography'), 'url' => route('docs.react.typography')],
    ]"
    currentRoute="docs.react.typography"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.typography.title')"
        :description="__('docs/react.pages.typography.description')"
    >
        <div class="flex flex-wrap gap-1.5">
            @foreach (['--font-sans', '.vibe-prose', '.vibe-lead', '.vibe-kbd', '.vibe-code-inline', 'tabular-nums'] as $tag)
                <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">{{ $tag }}</vibe:badge>
            @endforeach
        </div>
    </x-docs.ui.hero>

    <x-docs.ui.section
        id="prose-scale"
        :title="__('docs/typography.prose.title')"
        :description="__('docs/typography.prose.desc')"
    >
        <x-docs.ui.react-preview demo="typography-demo" :code="$proseTsx" :center="false" />
    </x-docs.ui.section>

    <x-docs.ui.section
        id="utility-classes"
        :title="__('docs/react.pages.typography.classes_title')"
        :description="__('docs/react.pages.typography.classes_desc')"
        divider
    >
        <x-docs.ui.props-table :items="[
            ['.vibe-prose', 'CSS utility class', '—', 'Styles h1–h4, p, lists, links, blockquotes, tables, and inline code automatically.'],
            ['.vibe-lead', 'CSS utility class', '—', 'Elevated lead paragraph size and muted contrast for introductions.'],
            ['.vibe-code-inline', 'CSS utility class', '—', 'Monospace inline code badge styled with muted surface & subtle border.'],
            ['.vibe-kbd', 'CSS utility class', '—', 'Keycap badge for keyboard shortcut hints inside prose and dialogs.'],
            ['tabular-nums', 'Tailwind utility', '—', 'Aligns numeric columns vertically across tables, currencies, and counters.'],
        ]" />
    </x-docs.ui.section>
</x-docs.ui.page>
