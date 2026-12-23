import * as React from 'react';

export type SeoSchemaType =
    | false
    | 'website'
    | 'software'
    | 'softwareapplication'
    | 'app'
    | 'article'
    | 'techarticle'
    | 'blogposting'
    | 'blog'
    | 'organization'
    | 'company'
    | 'product'
    | 'person'
    | 'profile'
    | 'faq'
    | 'faqpage';

export interface SeoBreadcrumbItem {
    name?: string;
    title?: string;
    url?: string;
}

export interface SeoFaqItem {
    question?: string;
    q?: string;
    answer?: string;
    a?: string;
}

export interface SeoFaviconConfig {
    enabled?: boolean;
    dir?: string;
    themeColor?: string;
    msTileColor?: string;
    appName?: string;
}

export interface SeoFaviconProps extends SeoFaviconConfig {}

export interface SeoProps {
    enabled?: boolean;
    title?: string | null;
    titleTemplate?: string;
    siteName?: string;
    description?: string;
    keywords?: string | string[] | null;
    image?: string;
    imageAlt?: string;
    url?: string;
    canonical?: string;
    robots?: string;
    type?: string;
    locale?: string;
    twitterCard?: string;
    twitterSite?: string;
    twitterCreator?: string;
    favicon?: boolean | SeoFaviconConfig;
    schema?: SeoSchemaType;
    schemaData?: Record<string, unknown> | null;
    breadcrumbs?: Array<string | SeoBreadcrumbItem>;
    author?: string | Record<string, unknown>;
    publisher?: string;
    datePublished?: string;
    dateModified?: string;
    price?: string | number;
    currency?: string;
    rating?: string | number;
    reviewCount?: number;
    brand?: string;
    sku?: string;
    availability?: string;
    faq?: SeoFaqItem[];
    socials?: string[];
    logo?: string;
    appName?: string;
    resolveAssetUrl?: (path: string) => string;
}

function compactObject<T extends Record<string, unknown>>(obj: T): Record<string, unknown> {
    const out: Record<string, unknown> = {};
    for (const [k, v] of Object.entries(obj)) {
        if (v !== undefined && v !== null) {
            out[k] = v;
        }
    }
    return out;
}

function defaultAssetResolver(path: string, currentUrl?: string): string {
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    if (currentUrl) {
        try {
            const origin = new URL(currentUrl).origin;
            return `${origin}${path.startsWith('/') ? '' : '/'}${path}`;
        } catch {
            // Fallback below
        }
    }
    if (typeof window !== 'undefined' && window.location?.origin) {
        return `${window.location.origin}${path.startsWith('/') ? '' : '/'}${path}`;
    }
    return path;
}

export function buildSeoJsonLd({
    enabled = true,
    title,
    titleTemplate = '%s — Vibe UI',
    siteName = 'Vibe UI',
    description = 'Modern Blade & Tailwind CSS UI Components for Laravel.',
    image = '/vibe/favicon/og-image.png',
    url,
    schema = 'website',
    schemaData,
    breadcrumbs = [],
    author = 'Teknovate',
    publisher = 'Teknovate',
    datePublished,
    dateModified,
    price = '0',
    currency = 'USD',
    rating,
    reviewCount,
    brand,
    sku,
    availability = 'https://schema.org/InStock',
    faq = [],
    socials = [],
    logo,
    resolveAssetUrl,
}: SeoProps): Record<string, unknown> | null {
    if (!enabled) return null;

    const pageTitle = title ? titleTemplate.replace('%s', title) : siteName;
    const pageUrl =
        url ?? (typeof window !== 'undefined' && window.location?.href ? window.location.href : 'http://localhost');
    const asset = resolveAssetUrl ?? ((p: string) => defaultAssetResolver(p, pageUrl));

    const schemas: Array<Record<string, unknown>> = [];

    if (schemaData) {
        schemas.push(schemaData);
    } else if (schema !== false) {
        const schemaKey = String(schema).toLowerCase();
        let mainSchema: Record<string, unknown>;

        if (schemaKey === 'software' || schemaKey === 'softwareapplication' || schemaKey === 'app') {
            mainSchema = {
                '@context': 'https://schema.org',
                '@type': 'SoftwareApplication',
                name: title ?? siteName,
                headline: title ?? siteName,
                description,
                url: pageUrl,
                applicationCategory: 'DeveloperApplication',
                operatingSystem: 'All',
                offers: {
                    '@type': 'Offer',
                    price: String(price),
                    priceCurrency: currency,
                },
            };
        } else if (
            schemaKey === 'article' ||
            schemaKey === 'techarticle' ||
            schemaKey === 'blogposting' ||
            schemaKey === 'blog'
        ) {
            const nowIso = new Date().toISOString();
            mainSchema = compactObject({
                '@context': 'https://schema.org',
                '@type': schemaKey === 'techarticle' ? 'TechArticle' : 'BlogPosting',
                headline: title ?? pageTitle,
                description,
                image: asset(image),
                url: pageUrl,
                datePublished: datePublished ?? nowIso,
                dateModified: dateModified ?? datePublished ?? nowIso,
                author:
                    typeof author === 'object' && author !== null
                        ? author
                        : { '@type': 'Person', name: author },
                publisher: compactObject({
                    '@type': 'Organization',
                    name: publisher,
                    logo: logo ? { '@type': 'ImageObject', url: asset(logo) } : undefined,
                }),
            });
        } else if (schemaKey === 'organization' || schemaKey === 'company') {
            mainSchema = compactObject({
                '@context': 'https://schema.org',
                '@type': 'Organization',
                name: siteName,
                url: pageUrl,
                logo: logo ? asset(logo) : asset(image),
                description,
                sameAs: socials.length > 0 ? socials : undefined,
            });
        } else if (schemaKey === 'product') {
            mainSchema = compactObject({
                '@context': 'https://schema.org',
                '@type': 'Product',
                name: title ?? siteName,
                image: asset(image),
                description,
                sku,
                brand: { '@type': 'Brand', name: brand ?? siteName },
                offers: {
                    '@type': 'Offer',
                    url: pageUrl,
                    priceCurrency: currency,
                    price: String(price),
                    availability,
                },
                aggregateRating: rating
                    ? {
                          '@type': 'AggregateRating',
                          ratingValue: rating,
                          reviewCount: reviewCount ?? 1,
                      }
                    : undefined,
            });
        } else if (schemaKey === 'person' || schemaKey === 'profile') {
            mainSchema = compactObject({
                '@context': 'https://schema.org',
                '@type': 'Person',
                name: title ?? (typeof author === 'string' ? author : siteName),
                url: pageUrl,
                image: asset(image),
                description,
                sameAs: socials.length > 0 ? socials : undefined,
            });
        } else if (schemaKey === 'faq' || schemaKey === 'faqpage') {
            mainSchema = {
                '@context': 'https://schema.org',
                '@type': 'FAQPage',
                mainEntity: faq.map((item) => ({
                    '@type': 'Question',
                    name: item.question ?? item.q ?? '',
                    acceptedAnswer: {
                        '@type': 'Answer',
                        text: item.answer ?? item.a ?? '',
                    },
                })),
            };
        } else {
            mainSchema = {
                '@context': 'https://schema.org',
                '@type': 'WebSite',
                name: siteName,
                headline: pageTitle,
                description,
                url: pageUrl,
            };
        }

        schemas.push(mainSchema);
    }

    if (breadcrumbs.length > 0) {
        const itemListElement = breadcrumbs.map((crumb, index) => {
            if (typeof crumb === 'string') {
                return {
                    '@type': 'ListItem',
                    position: index + 1,
                    name: crumb,
                };
            }
            return compactObject({
                '@type': 'ListItem',
                position: index + 1,
                name: crumb.name ?? crumb.title ?? '',
                item: crumb.url ? asset(crumb.url) : undefined,
            });
        });

        schemas.push({
            '@context': 'https://schema.org',
            '@type': 'BreadcrumbList',
            itemListElement,
        });
    }

    if (schemas.length === 0) return null;
    if (schemas.length === 1) return schemas[0];

    return {
        '@context': 'https://schema.org',
        '@graph': schemas.map((item) => {
            const copy = { ...item };
            delete copy['@context'];
            return copy;
        }),
    };
}

function appendHeadElement(
    tagName: 'meta' | 'link' | 'script',
    attrs: Record<string, string>,
    textContent?: string,
): HTMLElement {
    const el = document.createElement(tagName);
    el.setAttribute('data-vibe-seo', 'true');
    for (const [k, v] of Object.entries(attrs)) {
        el.setAttribute(k, v);
    }
    if (textContent !== undefined) {
        el.textContent = textContent;
    }
    document.head.appendChild(el);
    return el;
}

export function SeoFavicon({
    enabled = true,
    dir = '/vibe/favicon',
    themeColor = '#18181b',
    msTileColor = '#18181b',
    appName = 'Vibe UI',
}: SeoFaviconProps) {
    React.useEffect(() => {
        if (!enabled || typeof document === 'undefined') return;
        const basePath = dir.replace(/\/+$/, '');
        const added: HTMLElement[] = [
            appendHeadElement('link', { rel: 'icon', type: 'image/png', sizes: '96x96', href: `${basePath}/favicon-96x96.png` }),
            appendHeadElement('link', { rel: 'icon', type: 'image/svg+xml', href: `${basePath}/favicon.svg` }),
            appendHeadElement('link', { rel: 'shortcut icon', href: `${basePath}/favicon.ico` }),
            appendHeadElement('link', { rel: 'apple-touch-icon', sizes: '180x180', href: `${basePath}/apple-touch-icon.png` }),
            appendHeadElement('meta', { name: 'apple-mobile-web-app-title', content: appName }),
            appendHeadElement('link', { rel: 'manifest', href: `${basePath}/site.webmanifest` }),
            appendHeadElement('meta', { name: 'theme-color', content: themeColor }),
            appendHeadElement('meta', { name: 'msapplication-TileColor', content: msTileColor }),
        ];

        return () => {
            added.forEach((node) => node.remove());
        };
    }, [enabled, dir, themeColor, msTileColor, appName]);

    return null;
}
SeoFavicon.displayName = 'SeoFavicon';

export function Seo(props: SeoProps) {
    const {
        enabled = true,
        title,
        titleTemplate = '%s — Vibe UI',
        siteName = 'Vibe UI',
        description = 'Modern Blade & Tailwind CSS UI Components for Laravel.',
        keywords,
        image = '/vibe/favicon/og-image.png',
        imageAlt = 'Vibe UI Component Library',
        url,
        canonical,
        robots = 'index, follow',
        type = 'website',
        locale = 'en-US',
        twitterCard = 'summary_large_image',
        twitterSite,
        twitterCreator,
        favicon = true,
        appName,
        resolveAssetUrl,
    } = props;

    const jsonLd = React.useMemo(() => buildSeoJsonLd(props), [props]);

    React.useEffect(() => {
        if (!enabled || typeof document === 'undefined') return;

        const prevTitle = document.title;
        const pageTitle = title ? titleTemplate.replace('%s', title) : siteName;
        const pageUrl = url ?? window.location?.href ?? 'http://localhost';
        const canonicalUrl = canonical ?? pageUrl;
        const asset = resolveAssetUrl ?? ((p: string) => defaultAssetResolver(p, pageUrl));

        document.title = pageTitle;

        const nodes: HTMLElement[] = [
            appendHeadElement('meta', { name: 'title', content: pageTitle }),
            appendHeadElement('meta', { name: 'description', content: description }),
            appendHeadElement('meta', { name: 'robots', content: robots }),
            appendHeadElement('link', { rel: 'canonical', href: canonicalUrl }),
            appendHeadElement('meta', { property: 'og:type', content: type }),
            appendHeadElement('meta', { property: 'og:url', content: pageUrl }),
            appendHeadElement('meta', { property: 'og:title', content: pageTitle }),
            appendHeadElement('meta', { property: 'og:description', content: description }),
            appendHeadElement('meta', { property: 'og:image', content: asset(image) }),
            appendHeadElement('meta', { property: 'og:site_name', content: siteName }),
            appendHeadElement('meta', { property: 'og:locale', content: locale }),
            appendHeadElement('meta', { name: 'twitter:card', content: twitterCard }),
            appendHeadElement('meta', { name: 'twitter:url', content: pageUrl }),
            appendHeadElement('meta', { name: 'twitter:title', content: pageTitle }),
            appendHeadElement('meta', { name: 'twitter:description', content: description }),
            appendHeadElement('meta', { name: 'twitter:image', content: asset(image) }),
        ];

        if (keywords) {
            const kwContent = Array.isArray(keywords) ? keywords.join(', ') : keywords;
            nodes.push(appendHeadElement('meta', { name: 'keywords', content: kwContent }));
        }
        if (imageAlt) {
            nodes.push(appendHeadElement('meta', { property: 'og:image:alt', content: imageAlt }));
            nodes.push(appendHeadElement('meta', { name: 'twitter:image:alt', content: imageAlt }));
        }
        if (twitterSite) {
            nodes.push(appendHeadElement('meta', { name: 'twitter:site', content: twitterSite }));
        }
        if (twitterCreator) {
            nodes.push(appendHeadElement('meta', { name: 'twitter:creator', content: twitterCreator }));
        }
        if (jsonLd) {
            nodes.push(
                appendHeadElement('script', { type: 'application/ld+json' }, JSON.stringify(jsonLd, null, 2)),
            );
        }

        return () => {
            document.title = prevTitle;
            nodes.forEach((node) => node.remove());
        };
    }, [
        enabled,
        title,
        titleTemplate,
        siteName,
        description,
        keywords,
        image,
        imageAlt,
        url,
        canonical,
        robots,
        type,
        locale,
        twitterCard,
        twitterSite,
        twitterCreator,
        resolveAssetUrl,
        jsonLd,
    ]);

    if (!enabled) return null;

    if (favicon !== false) {
        const favProps: SeoFaviconConfig =
            typeof favicon === 'object' ? { appName: siteName, ...favicon } : { enabled: true, appName: appName ?? siteName };
        return <SeoFavicon {...favProps} />;
    }

    return null;
}
Seo.displayName = 'Seo';
