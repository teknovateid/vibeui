export type LocaleCode = 'en' | 'id';

export interface DocsLocaleOption {
    code: LocaleCode;
    label: string;
    url: string;
}

export interface DocsNavLeafItem {
    kind?: 'item';
    route: string;
    url: string;
    icon?: string;
    label: string;
    active: boolean;
}

export interface DocsNavGroupEntry {
    kind: 'group';
    icon?: string;
    label: string;
    active: boolean;
    items: DocsNavLeafItem[];
}

export type DocsNavEntry = DocsNavLeafItem | DocsNavGroupEntry;

export interface DocsNavSection {
    key: string;
    title: string;
    items: DocsNavEntry[];
}

export interface DocsSearchEntry {
    route: string;
    url: string;
    label: string;
    description: string;
    group: string;
    groupLabel: string;
    tag: string | null;
}

export interface DocsBreadcrumb {
    name: string;
    url: string;
}

export interface DocsAdjacentItem {
    route: string;
    url: string;
    label: string;
    tag?: string | null;
}

export interface DocsCalloutSpec {
    variant: 'default' | 'neutral' | 'info' | 'success' | 'warning' | 'destructive' | 'danger' | 'primary';
    title?: string | null;
    body: string;
}

export interface DocsHeroAction {
    label: string;
    url: string;
    variant: 'primary' | 'secondary';
    spa: boolean;
}

export interface DocsHeroSpec {
    badge: string;
    badgeVariant?: 'primary' | 'secondary' | 'outline';
    secondaryBadge?: string | null;
    group?: string | null;
    title: string;
    description?: string | null;
    actions?: DocsHeroAction[];
}

export interface DocsCodeTab {
    label: string;
    language: string;
    filename?: string;
    code: string;
}

export interface DocsPreviewSpec {
    id?: string | null;
    demo?: string;
    code: string;
    title?: string | null;
    center?: boolean;
    minHeight?: string;
    language?: string;
    iframeUrl?: string;
    liveDemoUrl?: string;
    codeTabs?: DocsCodeTab[];
}

export interface DocsHighlightSpec {
    heading?: string | null;
    caption?: string | null;
    language?: string;
    title?: string | null;
    lineNumbers?: boolean;
    code: string;
}

export interface DocsTableSpec {
    id?: string;
    title?: string | null;
    description?: string | null;
    mode?: 'props' | 'slots' | 'events';
    headers?: string[] | null;
    items: string[][];
}

export interface DocsLiveLayoutDemo {
    slug: 'sidebar' | 'topbar';
    title: string;
    badge: string;
    description: string;
    iframeUrl: string;
    liveDemoUrl: string;
    sourceFiles: string[];
    code: string;
    codeTabs: DocsCodeTab[];
}

export interface DocsCatalogCardItem {
    label: string;
    description: string;
    tag: string;
    url: string;
    route: string;
}

export interface DocsFoundationSectionSpec {
    id: string;
    title: string;
    description?: string | null;
    divider?: boolean;
    callout?: DocsCalloutSpec;
    calloutGrid?: DocsCalloutSpec[];
    demo?: string;
    previewTitle?: string;
    code?: string;
    highlightColumns?: number;
    highlights?: DocsHighlightSpec[];
    cards?: Array<{ title: string; desc: string }>;
    guideLinks?: DocsCatalogCardItem[];
    catalogSearch?: {
        placeholder: string;
        groups: Array<{
            key: string;
            label: string;
            items: DocsCatalogCardItem[];
        }>;
    };
    formControls?: Array<{
        label: string;
        tag: string;
        url: string;
        route: string;
    }>;
    promptExamples?: string[];
    tables?: DocsTableSpec[];
    liveLayoutDemos?: DocsLiveLayoutDemo[];
}

export interface DocsComponentSectionSpec {
    id: string;
    title: string;
    description?: string | null;
    divider?: boolean;
    callout?: DocsCalloutSpec | null;
    previews?: DocsPreviewSpec[];
    highlights?: DocsHighlightSpec[];
}

export interface DocsFoundationPage {
    kind: 'foundation';
    key: string;
    title: string;
    description: string;
    hero: DocsHeroSpec;
    callout?: DocsCalloutSpec | null;
    sections: DocsFoundationSectionSpec[];
}

export interface DocsComponentPage {
    kind: 'component';
    key: string;
    route: string;
    groupKey: string;
    title: string;
    description: string;
    hero: DocsHeroSpec;
    callout?: DocsCalloutSpec | null;
    heroPreview?: DocsPreviewSpec | null;
    installation?: {
        id: string;
        title: string;
        description: string;
        command: string;
    } | null;
    usage?: {
        id: string;
        title: string;
        description?: string | null;
        language: string;
        codeTitle: string;
        code: string;
    } | null;
    sections: DocsComponentSectionSpec[];
    apiReference?: {
        id: string;
        title: string;
        description?: string | null;
        tables: DocsTableSpec[];
    } | null;
}

export interface DocsLayoutDemoPage {
    kind: 'layout-demo';
    key: 'layout-demo';
    style: 'sidebar' | 'topbar';
    embed: boolean;
    title: string;
    heading: string;
    subtitle: string;
    switchHint: string;
    backToDocsLabel: string;
    docsUrl: string;
    sampleCardTitle: string;
    sampleCardDesc: string;
    description: string;
    options: Array<{
        slug: 'sidebar' | 'topbar';
        title: string;
        url: string;
    }>;
}

export type DocsPageData = DocsFoundationPage | DocsComponentPage | DocsLayoutDemoPage;

export interface DocsUiStrings {
    home: string;
    docs: string;
    components: string;
    previous: string;
    next: string;
    language: string;
    copyLink: string;
    table: {
        prop: string;
        type: string;
        default: string;
        description: string;
        slot: string;
        event: string;
        payload: string;
    };
    preview: {
        preview: string;
        code: string;
        copy: string;
        copied: string;
        open_in_new_tab: string;
        toggle_theme: string;
        show_preview: string;
        show_code: string;
        desktop_view: string;
        tablet_view: string;
        mobile_view: string;
        theme_auto: string;
        theme_light: string;
        theme_dark: string;
    };
    openLiveDemo: string;
    tocTitle: string;
    searchPlaceholder: string;
    searchEmptyTitle: string;
}

export interface DocsPayload {
    route: string;
    path: string;
    locale: LocaleCode;
    locales: DocsLocaleOption[];
    bladeHomeUrl: string;
    reactHomeUrl: string;
    payloadEndpoint: string;
    vibeVersion: string;
    ui: DocsUiStrings;
    navigation: DocsNavSection[];
    searchIndex: DocsSearchEntry[];
    breadcrumbs: DocsBreadcrumb[];
    adjacent: {
        prev: DocsAdjacentItem | null;
        next: DocsAdjacentItem | null;
    };
    page: DocsPageData;
}
