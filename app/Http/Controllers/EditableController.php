<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EditableController extends Controller
{
    public function index(): View
    {
        return view('docs.editable.index');
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'display_name' => ['sometimes', 'required', 'string', 'min:3', 'max:80'],
            'email' => ['sometimes', 'required', 'email', 'max:120'],
        ]);

        if ($validated === []) {
            throw ValidationException::withMessages([
                'field' => [__('validation.required', ['attribute' => 'field'])],
            ]);
        }

        $field = array_key_first($validated);
        $value = $validated[$field];

        return response()->json([
            'success' => true,
            'field' => $field,
            'value' => $value,
            'values' => $validated,
            'message' => __('docs/editable.api_saved', ['value' => (string) $value]),
        ]);
    }

    public function updateItem(Request $request, int|string $id): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:120'],
            'summary' => ['sometimes', 'required', 'string', 'min:3', 'max:300'],
            'status' => ['sometimes', 'required', 'in:draft,active,paused'],
            'due_date' => ['sometimes', 'required', 'date'],
            'price' => ['sometimes', 'required', 'numeric', 'min:1000'],
        ]);

        if ($validated === []) {
            throw ValidationException::withMessages([
                'field' => [__('validation.required', ['attribute' => 'field'])],
            ]);
        }

        $displays = [];
        foreach ($validated as $key => $val) {
            $displays[$key] = match ($key) {
                'price' => 'Rp ' . number_format((float) $val, 0, ',', '.'),
                'status' => ucfirst((string) $val),
                default => (string) $val,
            };
        }

        $firstKey = array_key_first($validated);
        $firstValue = $validated[$firstKey];
        $firstDisplay = $displays[$firstKey] ?? (string) $firstValue;

        return response()->json([
            'success' => true,
            'id' => $id,
            'field' => $firstKey,
            'value' => $firstValue,
            'display' => $firstDisplay,
            'values' => $validated,
            'displays' => $displays,
            'message' => count($validated) > 1
                ? __('docs/editable.api_campaign_saved', ['id' => $id])
                : __('docs/editable.api_item_saved', ['id' => $id, 'value' => $firstDisplay]),
        ]);
    }
}
