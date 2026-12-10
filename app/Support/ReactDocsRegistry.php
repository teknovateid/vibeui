<?php

namespace App\Support;

use App\Support\ReactDocs\ActionSurfaceComponentsDocs;
use App\Support\ReactDocs\DataTableComponentDocs;
use App\Support\ReactDocs\FormComponentsDocs;
use App\Support\ReactDocs\OverlayDataComponentsDocs;

/**
 * Shared structural configuration and TypeScript/TSX code examples
 * for all React component documentation pages (/docs/react/*).
 */
class ReactDocsRegistry
{
    /**
     * @return array<string, mixed>
     */
    public static function component(string $key): array
    {
        $catalog = self::allComponents();

        abort_unless(isset($catalog[$key]), 404);

        return $catalog[$key];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function allComponents(): array
    {
        return array_merge(
            FormComponentsDocs::all(),
            ActionSurfaceComponentsDocs::all(),
            OverlayDataComponentsDocs::all(),
            ['datatable' => DataTableComponentDocs::spec()],
        );
    }
}
