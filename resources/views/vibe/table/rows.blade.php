@blaze(fold: true)

<tbody {{ $attributes->twMerge(['class' => 'vibe-table-rows divide-y divide-table-border text-foreground']) }}>
    {{ $slot }}
</tbody>
