import * as React from 'react';
export type SeoSchemaType = false | 'website' | 'software' | 'softwareapplication' | 'app' | 'article' | 'techarticle' | 'blogposting' | 'blog' | 'organization' | 'company' | 'product' | 'person' | 'profile' | 'faq' | 'faqpage';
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
export interface SeoFaviconProps extends SeoFaviconConfig {
}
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
export declare function buildSeoJsonLd({ enabled, title, titleTemplate, siteName, description, image, url, schema, schemaData, breadcrumbs, author, publisher, datePublished, dateModified, price, currency, rating, reviewCount, brand, sku, availability, faq, socials, logo, resolveAssetUrl, }: SeoProps): Record<string, unknown> | null;
export declare function SeoFavicon({ enabled, dir, themeColor, msTileColor, appName, }: SeoFaviconProps): null;
export declare namespace SeoFavicon {
    var displayName: string;
}
export declare function Seo(props: SeoProps): React.JSX.Element | null;
export declare namespace Seo {
    var displayName: string;
}
