@blaze(fold: true)

<tbody {{ $attributes->twMerge(['class' => 'table-body divide-y divide-table-border text-foreground']) }}>
    {{ $slot }}
</tbody>
