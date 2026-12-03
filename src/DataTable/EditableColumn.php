<?php

namespace Teknovate\VibeUi\DataTable;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Rappasoft\LaravelLivewireTables\Views\Column;

class EditableColumn extends Column
{
    protected string $editableName;

    protected string $type = 'text';

    /** @var array<int|string, mixed>|Closure */
    protected array|Closure $options = [];

    protected bool $native = false;

    protected bool $selectSearchable = false;

    protected bool $clearable = false;

    protected ?string $sharedTemplateId = null;

    protected string $variant = 'flush';

    protected string $size = 'sm';

    protected bool $block = false;

    protected bool $actions = false;

    protected string $actionLayout = 'auto';

    protected bool|string $savedToast = false;

    protected bool|string $saveOnChange = 'auto';

    protected bool|string $saveOnBlur = 'auto';

    protected ?string $placeholder = null;

    protected ?string $emptyText = null;

    protected ?string $wireSave = 'updateCell';

    /** @var array<int, mixed>|Closure|null */
    protected array|Closure|null $wireParams = null;

    protected string|Closure|null $url = null;

    protected string $method = 'PATCH';

    protected ?Closure $valueResolver = null;

    protected Closure|string|null $displayResolver = null;

    protected ?string $idPrefix = null;

    /** @var array<string, mixed>|Closure */
    protected array|Closure $extraProps = [];

    public function __construct(string $title, ?string $from = null)
    {
        parent::__construct($title, $from);

        $this->editableName = $from !== null
            ? (string) $this->getField()
            : Str::snake($title);

        $this->html();
        $this->unclickable();

        // Computed/virtual columns without a SQL column must bypass Rappasoft's automatic SELECT.
        if ($from === null) {
            $this->label(fn () => null);
        }
    }

    public static function make(string $title, ?string $from = null): static
    {
        return new static($title, $from);
    }

    public function name(string $name): static
    {
        $this->editableName = $name;

        return $this;
    }

    public function type(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function native(bool $native = true): static
    {
        $this->native = $native;

        return $this;
    }

    public function getEditableType(): string
    {
        return $this->type;
    }

    public function supportsSharedTemplate(): bool
    {
        if ($this->native || ! in_array($this->type, ['select', 'date', 'datetime', 'time', 'textarea'], true)) {
            return false;
        }

        if ($this->options instanceof Closure || $this->extraProps instanceof Closure) {
            return false;
        }

        if (is_array($this->extraProps) && (isset($this->extraProps['template']) || isset($this->extraProps['native']) || isset($this->extraProps['type']))) {
            return false;
        }

        return true;
    }

    public function consumeSharedTemplate(string $tableScope): ?string
    {
        if (! $this->supportsSharedTemplate()) {
            return null;
        }

        $prefix = $this->idPrefix ?? $this->editableName;
        $templateId = 'vibe-dt-tpl-' . substr(md5($tableScope . ':' . $prefix . ':' . $this->getTitle()), 0, 12);
        $this->sharedTemplateId = $templateId;

        $extra = is_array($this->extraProps) ? $this->extraProps : [];
        $normalizedOptions = $this->normalizeStaticOptions();
        $optionsAttr = ($this->type === 'select' && $normalizedOptions !== [])
            ? ' data-vibe-options="' . e(json_encode($normalizedOptions)) . '"'
            : '';

        return Blade::render(
            '<template id="' . e($templateId) . '" data-vibe-shared-template' . $optionsAttr . '><vibe:partials.editable-editor :instanceId="$id" :name="$name" :type="$type" :options="$options" :placeholder="$placeholder" :size="$size" :searchable="$searchable" :clearable="$clearable" :rows="$rows" :autoResize="$autoResize" /></template>',
            [
                'id' => $templateId,
                'name' => $this->editableName,
                'type' => $this->type,
                'options' => $normalizedOptions,
                'placeholder' => $extra['placeholder'] ?? $this->placeholder,
                'size' => (string) ($extra['size'] ?? $this->size),
                'searchable' => (bool) ($extra['searchable'] ?? $this->selectSearchable),
                'clearable' => (bool) ($extra['clearable'] ?? $this->clearable),
                'rows' => (int) ($extra['rows'] ?? 3),
                'autoResize' => (bool) ($extra['autoResize'] ?? true),
            ]
        );
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    protected function normalizeStaticOptions(): array
    {
        $normalized = [];

        foreach ((array) $this->options as $optKey => $optVal) {
            if (is_array($optVal) && array_key_exists('value', $optVal)) {
                $normalized[] = [
                    'value' => (string) $optVal['value'],
                    'label' => (string) ($optVal['label'] ?? $optVal['value']),
                ];
            } else {
                $normalized[] = [
                    'value' => (string) $optKey,
                    'label' => (string) $optVal,
                ];
            }
        }

        return $normalized;
    }

    /**
     * Configure a select-based inline cell using <vibe:select>.
     *
     * @param  array<int|string, mixed>|Closure  $options
     */
    public function select(array|Closure $options, bool $searchable = false, bool $clearable = false): static
    {
        $this->type = 'select';
        $this->options = $options;
        $this->selectSearchable = $searchable;
        $this->clearable = $clearable;

        return $this;
    }

    /**
     * @param  array<int|string, mixed>|Closure  $options
     */
    public function options(array|Closure $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * Enable search inside the <vibe:select> editor (kept separate from Column::searchable SQL search).
     */
    public function selectSearchable(bool $status = true): static
    {
        $this->selectSearchable = $status;

        return $this;
    }

    public function clearable(bool $status = true): static
    {
        $this->clearable = $status;

        return $this;
    }

    /**
     * Bind a Livewire save action (e.g. updateCell($id, $field, $value)).
     *
     * @param  array<int, mixed>|Closure|null  $params
     */
    public function wireSave(?string $method = 'updateCell', array|Closure|null $params = null): static
    {
        $this->wireSave = $method;
        $this->url = null;

        if ($params !== null) {
            $this->wireParams = $params;
        }

        return $this;
    }

    /**
     * Override parameters passed to the Livewire wireSave method.
     *
     * @param  array<int, mixed>|Closure|null  $params
     */
    public function wireParams(array|Closure|null $params): static
    {
        $this->wireParams = $params;

        return $this;
    }

    /**
     * Use the Hybrid REST API shorthand endpoint instead of Livewire wireSave.
     */
    public function url(string|Closure|null $url, string $method = 'PATCH'): static
    {
        $this->url = $url;
        $this->method($method);
        $this->wireSave = $url !== null ? null : 'updateCell';

        return $this;
    }

    public function method(string $method): static
    {
        $upper = strtoupper(trim($method));
        if (! in_array($upper, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            throw new \InvalidArgumentException("Unsupported HTTP method [{$method}] for EditableColumn.");
        }

        $this->method = $upper;

        return $this;
    }

    public function valueUsing(Closure $callback): static
    {
        $this->valueResolver = $callback;

        return $this;
    }

    public function displayUsing(Closure|string $callback): static
    {
        $this->displayResolver = $callback;

        return $this;
    }

    public function variant(string $variant): static
    {
        $this->variant = $variant;

        return $this;
    }

    public function size(string $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function block(bool $block = true): static
    {
        $this->block = $block;

        return $this;
    }

    public function actions(bool $actions = true, string $layout = 'auto'): static
    {
        $this->actions = $actions;
        $this->actionLayout = $layout;

        return $this;
    }

    public function saveOnChange(bool|string $status = true): static
    {
        $this->saveOnChange = $status;

        return $this;
    }

    public function saveOnBlur(bool|string $status = true): static
    {
        $this->saveOnBlur = $status;

        return $this;
    }

    public function savedToast(bool|string $toast = true): static
    {
        $this->savedToast = $toast;

        return $this;
    }

    public function placeholder(?string $placeholder): static
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    public function emptyText(?string $emptyText): static
    {
        $this->emptyText = $emptyText;

        return $this;
    }

    public function idPrefix(?string $prefix): static
    {
        $this->idPrefix = $prefix;

        return $this;
    }

    /**
     * Forward additional props/attributes to <vibe:editable>.
     *
     * @param  array<string, mixed>|Closure  $props
     */
    public function props(array|Closure $props): static
    {
        $this->extraProps = $props;

        return $this;
    }

    public function getContents(Model $row): null|string|HtmlString
    {
        $primaryKeyName = $this->getComponent()?->getPrimaryKey() ?? $row->getKeyName();
        $rowKey = $row->{$primaryKeyName};

        $rawValue = $this->isLabel() ? null : $this->getValue($row);
        if ($this->valueResolver instanceof Closure) {
            $value = ($this->valueResolver)($rawValue, $row, $this);
        } elseif ($this->isLabel() && is_callable($this->getLabelCallback())) {
            $value = ($this->getLabelCallback())($row, $this);
        } else {
            $value = $rawValue;
        }

        $displayValue = match (true) {
            $this->displayResolver instanceof Closure => ($this->displayResolver)($value, $row, $this),
            is_string($this->displayResolver) => $this->displayResolver,
            default => null,
        };

        $options = $this->options instanceof Closure
            ? ($this->options)($row, $this)
            : $this->options;

        $resolvedUrl = $this->url instanceof Closure
            ? ($this->url)($row, $this)
            : $this->url;

        if ($resolvedUrl !== null && ! static::isSafeEndpointUrl((string) $resolvedUrl)) {
            throw new \InvalidArgumentException('Unsafe URL scheme provided to EditableColumn.');
        }

        $resolvedParams = match (true) {
            $resolvedUrl !== null => [],
            $this->wireParams instanceof Closure => ($this->wireParams)($row, $value, $this->editableName, $this),
            is_array($this->wireParams) => $this->wireParams,
            default => [$rowKey, $this->editableName],
        };

        $prefix = $this->idPrefix ?? ('dt-editable-'.Str::slug($this->editableName));

        $componentProps = [
            'id' => "{$prefix}-{$rowKey}",
            'name' => $this->editableName,
            'value' => $value,
            'type' => $this->type,
            'options' => $options,
            'searchable' => $this->selectSearchable,
            'clearable' => $this->clearable,
            'variant' => $this->variant,
            'size' => $this->size,
            'block' => $this->block,
            'actions' => $this->actions,
            'actionLayout' => $this->actionLayout,
            'saveOnChange' => $this->saveOnChange,
            'saveOnBlur' => $this->saveOnBlur,
            'savedToast' => $this->savedToast,
        ];

        if ($this->native) {
            $componentProps['native'] = true;
        }
        if ($this->sharedTemplateId !== null) {
            $componentProps['template'] = $this->sharedTemplateId;
        }
        if ($displayValue !== null) {
            $componentProps['displayValue'] = $displayValue;
        }
        if ($this->placeholder !== null) {
            $componentProps['placeholder'] = $this->placeholder;
        }
        if ($this->emptyText !== null) {
            $componentProps['emptyText'] = $this->emptyText;
        }

        if ($resolvedUrl !== null) {
            $componentProps['url'] = $resolvedUrl;
            $componentProps['method'] = $this->method;
        } elseif ($this->wireSave !== null) {
            $componentProps['wireSave'] = $this->wireSave;
            $componentProps['wireParams'] = $resolvedParams;
            $componentProps['errorName'] = "{$this->editableName}.{$rowKey}";
        }

        $extra = $this->extraProps instanceof Closure
            ? ($this->extraProps)($row, $value, $this)
            : $this->extraProps;

        if (is_array($extra) && $extra !== []) {
            $componentProps = array_merge($componentProps, $extra);
        }

        return new HtmlString(
            Blade::render('<vibe:editable :attributes="$bag" />', [
                'bag' => new ComponentAttributeBag($componentProps),
            ])
        );
    }

    protected static function isSafeEndpointUrl(string $url): bool
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return false;
        }
        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return true;
        }
        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
