@props([
    'id' => null,
    'demo',
    'code' => '',
    'title' => null,
    'minHeight' => '180px',
    'center' => true,
])

<vibe:preview :id="$id ?? ('preview-' . $demo)" :title="$title" language="tsx" :min-height="$minHeight" :center="$center">
    <div
        data-vibe-react-demo="{{ $demo }}"
        class="w-full {{ $center ? 'flex flex-col items-center justify-center' : '' }}"
    ></div>

    <vibe:preview.code language="tsx" :code="$code" />
</vibe:preview>
