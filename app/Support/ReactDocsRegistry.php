<?php

namespace App\Support;

use App\Support\ReactDocs\ActionSurfaceComponentsDocs;
use App\Support\ReactDocs\CalendarComponentDocs;
use App\Support\ReactDocs\ChartComponentDocs;
use App\Support\ReactDocs\ChatComponentDocs;
use App\Support\ReactDocs\DataTableComponentDocs;
use App\Support\ReactDocs\DateTimeComponentDocs;
use App\Support\ReactDocs\FormComponentDocs;
use App\Support\ReactDocs\FormComponentsDocs;
use App\Support\ReactDocs\OverlayDataComponentsDocs;
use App\Support\ReactDocs\PaginationComponentDocs;
use App\Support\ReactDocs\SliderComponentDocs;
use App\Support\ReactDocs\TextareaComponentDocs;
use App\Support\ReactDocs\TocComponentDocs;
use App\Support\ReactDocs\TodoComponentDocs;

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
            [
                'chart' => ChartComponentDocs::spec(),
                'calendar' => CalendarComponentDocs::spec(),
                'chat' => ChatComponentDocs::spec(),
                'datatable' => DataTableComponentDocs::spec(),
                'date-time' => DateTimeComponentDocs::spec(),
                'form' => FormComponentDocs::spec(),
                'pagination' => PaginationComponentDocs::spec(),
                'slider' => SliderComponentDocs::spec(),
                'textarea' => TextareaComponentDocs::spec(),
                'toc' => TocComponentDocs::spec(),
                'todo' => TodoComponentDocs::spec(),
            ],
        );
    }
}
