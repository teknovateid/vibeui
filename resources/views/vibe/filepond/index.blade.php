@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'description' => null,
    'info' => null,
    'error' => null,
    'errorName' => null,
    'wrapperClass' => null,
    'title' => null,
    'subtitle' => null,
    'hint' => null,
    'browseLabel' => null,
    'buttonText' => null,
    'icon' => 'cloud',
    'variant' => 'default',
    'size' => 'md',
    'dashed' => true,
    'dropHeight' => null,
    'multiple' => false,
    'maxFiles' => null,
    'maxFileSize' => null,
    'minFileSize' => null,
    'maxTotalFileSize' => null,
    'acceptedFileTypes' => null,
    'accept' => null,
    'imagePreview' => true,
    'imagePreviewHeight' => null,
    'imagePreviewMinHeight' => null,
    'imagePreviewMaxHeight' => null,
    'imageCrop' => false,
    'imageCropAspectRatio' => null,
    'imageResize' => false,
    'imageResizeTargetWidth' => null,
    'imageResizeTargetHeight' => null,
    'imageResizeMode' => 'cover',
    'imageTransform' => false,
    'imageQuality' => null,
    'avatar' => false,
    'encode' => false,
    'server' => null,
    'presignUrl' => null,
    'presignMethod' => 'PUT',
    'headers' => [],
    'params' => [],
    'credentials' => null,
    'beforeRequest' => null,
    'request' => [],
    'chunkUploads' => false,
    'chunkSize' => 2000000,
    'files' => null,
    'existingFiles' => [],
    'disabled' => false,
    'required' => false,
    'instantUpload' => true,
    'labels' => [],
    'panelLayout' => null,
    'storeAsFile' => null,
    'protectUpload' => false,
    'preventUnload' => false,
    'preventNavigation' => false,
    'protectSubmit' => false,
    'protectTitle' => null,
    'protectMessage' => null,
    'reorder' => false,
    'allowReorder' => false,
    'status' => 'toast',
    'onError' => null,
    'locale' => null,
    'dragHandle' => null, // 'visible', 'hover', 'hidden'
    'dragIndicator' => null,
    'handle' => null,
])

@php
    $wireModelAttr = $attributes->whereStartsWith('wire:model')->first();
    $name = $name ?? $wireModelAttr;
    $sanitizedPondName = $name ? trim(preg_replace('/[^a-zA-Z0-9\-_]+/', '-', (string) $name), '-') : '';
    $id = $id ?? ($sanitizedPondName !== '' ? 'filepond-' . $sanitizedPondName : uniqid('filepond-'));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isRequired = $required || ($attributes->has('required') && $attributes->get('required') !== false);
    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);

    $resolvedAccept = $acceptedFileTypes ?? $accept;

    $isAvatar = $avatar || $variant === 'avatar';
    $isCompact = $variant === 'compact';
    $isReorderable = (bool) ($reorder || $allowReorder || ($attributes->has('reorder') && $attributes->get('reorder') !== false) || ($attributes->has('allow-reorder') && $attributes->get('allow-reorder') !== false));

    $rawDragHandle = $dragHandle ?? $dragIndicator ?? $handle ?? $attributes->get('drag-handle') ?? $attributes->get('drag-indicator') ?? $attributes->get('handle');
    if ($rawDragHandle === false || $rawDragHandle === 'false' || $rawDragHandle === 'hidden' || $rawDragHandle === 'none' || $rawDragHandle === 'hide') {
        $dragHandleMode = 'hidden';
    } elseif ($rawDragHandle === true || $rawDragHandle === 'true' || $rawDragHandle === 'visible' || $rawDragHandle === 'show' || $rawDragHandle === 'always' || $rawDragHandle === '') {
        $dragHandleMode = 'visible';
    } else {
        $dragHandleMode = 'hover';
    }

    $resolvedExistingFiles = $files ?? $existingFiles ?? [];
    if (is_string($resolvedExistingFiles) && !empty($resolvedExistingFiles)) {
        if (str_starts_with(trim($resolvedExistingFiles), '[') || str_starts_with(trim($resolvedExistingFiles), '{')) {
            $decoded = json_decode($resolvedExistingFiles, true);
            $resolvedExistingFiles = (json_last_error() === JSON_ERROR_NONE) ? $decoded : [$resolvedExistingFiles];
        } else {
            $resolvedExistingFiles = [$resolvedExistingFiles];
        }
    }

    $resolvedLocale = $locale ?? app()->getLocale();

    $fpLang = function ($key, $default = '') use ($resolvedLocale) {
        if (Lang::has("vibe/filepond.{$key}", $resolvedLocale)) {
            return __("vibe/filepond.{$key}", [], $resolvedLocale);
        }
        if (Lang::has("vibe::vibe/filepond.{$key}", $resolvedLocale)) {
            return __("vibe::vibe/filepond.{$key}", [], $resolvedLocale);
        }
        return $default;
    };

    if ($isAvatar) {
        $resolvedLabelIdle = $fpLang('label_avatar_idle', '<div class="w-full h-full flex flex-col items-center justify-center gap-2 p-2 select-none cursor-pointer"><div class="size-9 rounded-full bg-muted/70 border border-border/60 flex items-center justify-center text-muted-foreground"><svg aria-hidden="true" class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="6" r="4"/><path d="M20 18c0-2.761-3.582-5-8-5s-8 2.239-8 5"/></svg></div><span class="filepond--label-action text-[11px] font-semibold text-primary cursor-pointer">Choose Photo</span></div>');
    } else {
        // Resolve Icon SVG
        $iconSvg = '';
        if ($icon === 'cloud' || empty($icon)) {
            $iconSvg = '<svg aria-hidden="true" class="size-11 text-foreground/80" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96Z"/><path d="m8.5 14.5 3.5-3.5 3.5 3.5M12 11v7"/></svg>';
        } elseif ($icon === 'upload') {
            $iconSvg = '<svg aria-hidden="true" class="size-9 text-foreground/75" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m0 0l-4 4m4-4l4 4M2 17l.621 2.485A3.987 3.987 0 0 0 6.5 22h11a3.987 3.987 0 0 0 3.879-2.515L22 17"/></svg>';
        } elseif ($icon === 'folder') {
            $iconSvg = '<svg aria-hidden="true" class="size-9 text-foreground/75" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 7c0-1.886 0-2.828.586-3.414C3.172 3 4.114 3 6 3h2.172a3 3 0 0 1 2.121.879l1.414 1.414A3 3 0 0 0 13.828 6H18c1.886 0 2.828 0 3.414.586C22 7.172 22 8.114 22 10v7c0 1.886 0 2.828-.586 3.414C20.828 21 19.886 21 18 21H6c-1.886 0-2.828 0-3.414-.586C2 19.828 2 18.886 2 17V7Z"/></svg>';
        } elseif ($icon !== 'none') {
            $iconSvg = $icon;
        }

        $resolvedTitle = $title ?? $fpLang('drop_title', 'Choose a file or drag & drop it here');

        $resolvedSubtitle = $subtitle ?? $hint;
        if (!$resolvedSubtitle) {
            $formatsStr = null;
            if ($resolvedAccept) {
                $formatsArr = is_array($resolvedAccept) ? $resolvedAccept : explode(',', $resolvedAccept);
                $cleanFormats = array_unique(array_filter(array_map(function ($f) {
                    $f = trim($f);
                    if (str_starts_with($f, '.')) return strtoupper(substr($f, 1));
                    if (str_contains($f, '/')) {
                        $parts = explode('/', $f);
                        return strtoupper(end($parts));
                    }
                    return strtoupper($f);
                }, $formatsArr)));
                if (!empty($cleanFormats)) {
                    $formatsStr = implode(', ', array_slice($cleanFormats, 0, 4));
                    if (count($cleanFormats) > 4) $formatsStr .= '...';
                }
            }

            $sizeStr = $maxFileSize ? strtoupper($maxFileSize) : '50MB';

            if ($formatsStr) {
                $subTemplate = $fpLang('drop_subtitle', ':formats formats, up to :max_size');
                $resolvedSubtitle = str_replace([':formats', ':max_size'], [$formatsStr, $sizeStr], $subTemplate);
            } else {
                $subTemplate = $fpLang('drop_subtitle_default', 'Semua jenis berkas didukung, hingga :max_size');
                $resolvedSubtitle = str_replace(':max_size', $sizeStr, $subTemplate);
            }
        }

        $resolvedBrowse = $browseLabel ?? $buttonText ?? $fpLang('browse_button', 'Browse File');

        if ($isCompact) {
            $resolvedLabelIdle = '<div class="filepond--custom-dropzone filepond--compact-dropzone">' .
                '<div class="filepond--compact-left">' .
                    $iconSvg .
                    '<div class="filepond--compact-text">' .
                        '<div class="filepond--drop-title">' . htmlspecialchars($resolvedTitle) . '</div>' .
                        '<div class="filepond--drop-subtitle">' . htmlspecialchars($resolvedSubtitle) . '</div>' .
                    '</div>' .
                '</div>' .
                '<div class="filepond--drop-action">' .
                    '<span class="filepond--label-action">' . htmlspecialchars($resolvedBrowse) . '</span>' .
                '</div>' .
            '</div>';
        } else {
            $resolvedLabelIdle = '<div class="filepond--custom-dropzone">' .
                '<div class="filepond--cloud-icon">' .
                    $iconSvg .
                '</div>' .
                '<div class="filepond--drop-title">' . htmlspecialchars($resolvedTitle) . '</div>' .
                '<div class="filepond--drop-subtitle">' . htmlspecialchars($resolvedSubtitle) . '</div>' .
                '<div class="filepond--drop-action">' .
                    '<span class="filepond--label-action">' . htmlspecialchars($resolvedBrowse) . '</span>' .
                '</div>' .
            '</div>';
        }
    }

    // Load localized labels
    $langLabels = [
        'labelIdle' => $resolvedLabelIdle,
        'labelInvalidField' => $fpLang('label_invalid_field', 'Bidang berisi berkas tidak valid'),
        'labelFileWaitingForSize' => $fpLang('label_file_waiting_for_size', 'Menunggu ukuran berkas'),
        'labelFileSizeNotAllowed' => $fpLang('label_file_size_not_allowed', 'Ukuran berkas melebihi batas maksimal'),
        'labelFileSizeTooSmall' => $fpLang('label_file_size_too_small', 'Ukuran berkas terlalu kecil'),
        'labelFileTypeNotAllowed' => $fpLang('label_file_type_not_allowed', 'Format berkas tidak didukung'),
        'labelFileProcessing' => $fpLang('label_file_processing', 'Mengunggah...'),
        'labelFileProcessingComplete' => $fpLang('label_file_processing_complete', 'Unggahan selesai'),
        'labelFileProcessingAborted' => $fpLang('label_file_processing_aborted', 'Unggahan dibatalkan'),
        'labelFileProcessingError' => $fpLang('label_file_processing_error', 'Gagal mengunggah berkas'),
        'labelTapToCancel' => $fpLang('label_tap_to_cancel', 'ketuk untuk membatalkan'),
        'labelTapToRetry' => $fpLang('label_tap_to_retry', 'ketuk untuk mencoba lagi'),
        'labelTapToUndo' => '',
        'labelButtonRemoveItem' => $fpLang('label_button_remove_item', 'Hapus'),
        'labelButtonAbortItemLoad' => $fpLang('label_button_abort_item_load', 'Batal'),
        'labelButtonRetryItemLoad' => $fpLang('label_button_retry_item_load', 'Coba lagi'),
        'labelButtonAbortItemProcessing' => $fpLang('label_button_abort_item_processing', 'Batal'),
        'labelButtonUndoItemProcessing' => $fpLang('label_button_remove_item', 'Hapus'),
        'labelButtonRetryItemProcessing' => $fpLang('label_button_retry_item_processing', 'Coba lagi'),
        'labelButtonProcessItem' => $fpLang('label_button_process_item', 'Unggah'),
        'labelMaxFilesExceeded' => $fpLang('label_max_files_exceeded', 'Jumlah maksimal berkas terlampaui'),
    ];

    $mergedLabels = array_merge($langLabels, (array) $labels);


    $formTranslations = trans('vibe/form', [], $resolvedLocale);
    if (!is_array($formTranslations)) {
        $formTranslations = trans('vibe::vibe/form', [], $resolvedLocale);
    }
    $httpErrors = is_array($formTranslations) && isset($formTranslations['http_errors'])
        ? $formTranslations['http_errors']
        : [];

    $i18n = [
        'http_errors' => $httpErrors,
        'upload_failed' => $fpLang('upload_failed', 'Gagal Mengunggah Berkas'),
        'presigned_failed' => $fpLang('presigned_failed', 'Gagal Meminta URL Unggahan'),
        'cloud_upload_failed' => $fpLang('cloud_upload_failed', 'Gagal Mengunggah ke Cloud Storage'),
        'protect_understand_button' => $fpLang('protect_understand_button', 'Mengerti'),
        'close' => $fpLang('close', 'Tutup'),
        'image_preview' => $fpLang('image_preview', 'Pratinjau gambar'),
        'click_to_preview' => $fpLang('click_to_preview', 'Klik untuk melihat pratinjau penuh'),
        'download_file' => $fpLang('download_file', 'Unduh berkas'),
        'reorder_drag_title' => $fpLang('reorder_drag_title', 'Tahan dan seret untuk memindahkan urutan'),
        'reorder_drag_aria' => $fpLang('reorder_drag_aria', 'Geser urutan'),
        'reorder_up' => $fpLang('reorder_up', 'Pindah ke atas'),
        'reorder_down' => $fpLang('reorder_down', 'Pindah ke bawah'),
        'invalid_file' => $fpLang('invalid_file', 'Berkas Tidak Valid'),
        'error_title' => $fpLang('error_title', 'Terjadi Kesalahan'),
        'notice_title' => $fpLang('notice_title', 'Pemberitahuan'),
        'validation_failed' => $fpLang('validation_failed', 'Validasi Gagal'),
        'generic_upload_error' => $fpLang('generic_upload_error', 'Terjadi kesalahan saat mengunggah berkas.'),
        'process_error' => $fpLang('process_error', 'Terjadi kesalahan saat memproses berkas.'),
        'html_response_error' => $fpLang('html_response_error', 'Server mengembalikan respons HTML / error (bukan JSON). Pastikan endpoint mengembalikan JSON dan jangan gunakan dd().'),
        'presigned_html_error' => $fpLang('presigned_html_error', 'Endpoint presigned mengembalikan HTML (bukan JSON). Pastikan endpoint mengembalikan JSON dan jangan gunakan dd().'),
        'presigned_html_status' => $fpLang('presigned_html_status', 'Endpoint presigned mengembalikan HTML / error HTTP :status (bukan JSON). Pastikan endpoint mengembalikan JSON dan jangan gunakan dd().'),
        'missing_upload_url' => $fpLang('missing_upload_url', 'Respons presigned tidak menyertakan upload URL.'),
        'cloud_upload_failed_status' => $fpLang('cloud_upload_failed_status', 'Direct upload gagal dengan HTTP :status.'),
        'cloud_forbidden' => $fpLang('cloud_forbidden', 'Akses cloud storage ditolak (HTTP 403). Periksa CORS bucket S3/R2 atau izin URL presigned.'),
        'cloud_bad_request' => $fpLang('cloud_bad_request', 'Permintaan unggah ke cloud tidak valid (HTTP 400). Periksa header presigned.'),
        'cloud_network_error' => $fpLang('cloud_network_error', 'Koneksi terputus saat mengunggah langsung ke cloud storage. Periksa jaringan Anda.'),
        'cloud_timeout' => $fpLang('cloud_timeout', 'Waktu pengunggahan berkas ke cloud telah habis (timeout).'),
        'json_parse_error' => $fpLang('json_parse_error', 'Error membaca respons JSON presigned: :message'),
        'presigned_network_error' => $fpLang('presigned_network_error', 'Tidak dapat terhubung ke server untuk meminta URL presigned.'),
        'livewire_failed' => $fpLang('livewire_failed', 'Gagal mengunggah berkas ke Livewire.'),
    ];

    $size = in_array($size, ['sm', 'md', 'lg']) ? $size : 'md';

    $normalizeMapProp = static fn ($val) => $val instanceof \Illuminate\Contracts\Support\Arrayable ? $val->toArray() : $val;

    $config = [
        'id' => $id,
        'name' => $name,
        'size' => $size,
        'hasError' => (bool) $hasError,
        'errorMessage' => $errorMessage,
        'multiple' => (bool) $multiple,
        'maxFiles' => $maxFiles,
        'maxFileSize' => $maxFileSize,
        'minFileSize' => $minFileSize,
        'maxTotalFileSize' => $maxTotalFileSize,
        'acceptedFileTypes' => $resolvedAccept,
        'imagePreview' => (bool) $imagePreview,
        'imagePreviewHeight' => $imagePreviewHeight,
        'imagePreviewMinHeight' => $imagePreviewMinHeight,
        'imagePreviewMaxHeight' => $imagePreviewMaxHeight,
        'imageCrop' => (bool) $imageCrop,
        'imageCropAspectRatio' => $imageCropAspectRatio,
        'imageResize' => (bool) $imageResize,
        'imageResizeTargetWidth' => $imageResizeTargetWidth,
        'imageResizeTargetHeight' => $imageResizeTargetHeight,
        'imageResizeMode' => $imageResizeMode,
        'imageTransform' => (bool) $imageTransform,
        'imageQuality' => $imageQuality,
        'avatar' => (bool) $isAvatar,
        'encode' => (bool) $encode,
        'server' => $server,
        'presignUrl' => $presignUrl,
        'presignMethod' => $presignMethod,
        'headers' => $normalizeMapProp($headers),
        'params' => $normalizeMapProp($params),
        'credentials' => $credentials,
        'beforeRequest' => $beforeRequest,
        'request' => $normalizeMapProp($request),
        'chunkUploads' => (bool) $chunkUploads,
        'chunkSize' => $chunkSize,
        'existingFiles' => $resolvedExistingFiles,
        'disabled' => (bool) $isDisabled,
        'required' => (bool) $isRequired,
        'instantUpload' => (bool) $instantUpload,
        'labels' => $mergedLabels,
        'wireModel' => $wireModelAttr,
        'dashed' => (bool) $dashed,
        'variant' => $variant,
        'reorder' => $isReorderable,
        'allowReorder' => $isReorderable,
        'dragHandle' => $dragHandleMode,
        'panelLayout' => $panelLayout,     // [FIX QA-2] Expose panelLayout prop to JS
        'storeAsFile' => $storeAsFile,     // [FIX QA-3] Expose storeAsFile prop to JS (null = auto-detect)
        'status' => $status,
        'onError' => $onError,
        'i18n' => $i18n,
        'protect' => [
            'enabled' => (bool) ($protectUpload || $preventUnload || $preventNavigation || $protectSubmit),
            'protectSubmit' => (bool) ($protectUpload || $preventUnload || $protectSubmit),
            'preventNavigation' => (bool) ($protectUpload || $preventUnload || $preventNavigation),
            'preventUnload' => (bool) ($protectUpload || $preventUnload),
            'title' => $protectTitle ?? $fpLang('protect_title', 'Unggahan Belum Selesai'),
            'submitMessage' => $protectMessage ?? $fpLang('protect_submit_message', 'Berkas Anda masih dalam proses pengunggahan. Harap tunggu hingga semua berkas selesai diunggah sebelum mengirim formulir.'),
            'navigationMessage' => $protectMessage ?? $fpLang('protect_navigation_message', 'Berkas Anda masih dalam proses pengunggahan. Jika Anda meninggalkan halaman ini sekarang, proses unggah akan dibatalkan. Apakah Anda yakin ingin berpindah halaman?'),
            'stayButton' => $fpLang('protect_stay_button', 'Tetap di Sini'),
            'leaveButton' => $fpLang('protect_leave_button', 'Tinggalkan Halaman'),
            'understandButton' => $fpLang('protect_understand_button', 'Mengerti'),
        ],
    ];
@endphp

@pushOnce('head', 'vibe-filepond-styles')
    @vite(['resources/css/vibe/filepond.css'])
@endPushOnce

@pushOnce('head', 'vibe-filepond-scripts')
    @vite(['resources/js/vibe/filepond.js'])
@endPushOnce

<div 
    id="{{ $id }}-container"
    wire:key="{{ $attributes->get('wire:key') ?? ($id . '-container') }}"
    vibe:filepond="{{ $name }}"
    vibe:has-error="{{ $hasError ? '1' : '0' }}"
    vibe:error-message="{{ $errorMessage ?? '' }}"
    {{ $attributes->only('class')->twMerge(['class' => trim("vibe-filepond drag-handle-{$dragHandleMode} w-full {$wrapperClass} " . ($isAvatar ? 'vibe-filepond-avatar ' : '') . ($isCompact ? 'vibe-filepond-compact ' : '') . ($dashed ? 'vibe-filepond-dashed ' : 'vibe-filepond-solid ') . "vibe-filepond-size-{$size} " . ($hasError ? 'vibe-filepond-has-error' : ''))]) }}
    :class="{ 'vibe-filepond-has-error': hasError || Boolean(serverError) }"
    x-data="{
        pond: null,
        input: null,
        isUploading: false,
        fileCount: 0,
        files: [],
        hasError: false,
        serverError: null,
        init() {
            var self = this;
            self.hasError = self.$el.getAttribute('vibe:has-error') === '1';
            self.serverError = self.$el.getAttribute('vibe:error-message') || null;
            var mount = function() {
                if (self.pond) return;
                if (typeof window.vibeFilepond === 'function') {
                    var cfg = {};
                    try {
                        var cfgEl = self.$refs.config;
                        if (cfgEl && cfgEl.textContent) {
                            cfg = JSON.parse(cfgEl.textContent);
                        }
                    } catch (e) {}
                    var comp = window.vibeFilepond(cfg);
                    Object.assign(self, comp);
                    self.init();
                }
            };
            if (typeof window.vibeFilepond === 'function') {
                mount();
            } else {
                window.addEventListener('vibe-filepond-ready', mount, { once: true });
            }
        },
        destroy() {
            if (this.input && window.FilePond && typeof window.FilePond.destroy === 'function') {
                try { window.FilePond.destroy(this.input); } catch (e) {}
            } else if (this.pond) {
                try { this.pond.destroy(); } catch (e) {}
            }
            this.pond = null;
        },
        browse() {
            if (this.pond && typeof this.pond.browse === 'function') {
                this.pond.browse();
            } else {
                var el = this.$refs.input;
                if (el) el.click();
            }
        },
        clear() {
            this.serverError = null;
            this.hasError = false;
            if (this.pond && typeof this.pond.removeFiles === 'function') {
                this.pond.removeFiles();
            }
        },
        loadExistingFiles(filesList) {
            if (this.pond && typeof this.pond.addFile === 'function') {
                var pond = this.pond;
                var arr = Array.isArray(filesList) ? filesList : (filesList ? [filesList] : []);
                arr.forEach(function(f) {
                    var src = typeof f === 'string' ? f : (f.source || f.url || f.key);
                    if (src) {
                        try { pond.addFile(src, { type: 'local' }); } catch(e) {}
                    }
                });
            }
        },
        getFiles() {
            return this.pond && typeof this.pond.getFiles === 'function' ? this.pond.getFiles() : [];
        }
    }">

    <script type="application/json" x-ref="config" wire:key="{{ $id }}-config">{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>

    @if ($label)
        <label for="{{ $id }}" class="block text-xs font-semibold text-foreground mb-1.5 select-none cursor-pointer {{ $isAvatar ? 'text-center' : '' }}" @click.prevent="browse()">
            {{ $label }}
            @if ($isRequired)
                <span class="text-destructive font-bold ml-0.5" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($description)
        <p id="{{ $id }}-description" class="mb-1.5 text-xs text-muted-foreground {{ $isAvatar ? 'text-center' : '' }}">
            {{ $description }}
        </p>
    @endif

    <div wire:ignore 
         wire:key="{{ $id }}-pond-ignore"
         @if ($dropHeight) style="min-height: {{ $dropHeight }};" @endif 
         {{ $attributes->except(['class', 'disabled', 'required', 'id', 'wire:key'])->twMerge(['class' => 'relative w-full']) }}>

        @php
            $fpDescribedBy = implode(' ', array_filter([
                $description ? $id . '-description' : null,
                $info ? $id . '-info' : null,
                ($hasError && $errorMessage) ? $id . '-error' : null,
            ]));
        @endphp

        <input 
            x-ref="input" 
            type="file" 
            id="{{ $id }}" 
            name="{{ $name ? ($multiple ? "{$name}[]" : $name) : 'file' }}" 
            @if ($multiple) multiple @endif 
            @if ($resolvedAccept) accept="{{ is_array($resolvedAccept) ? implode(',', $resolvedAccept) : $resolvedAccept }}" @endif 
            @if ($isRequired) required @endif 
            @if ($isDisabled) disabled @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($fpDescribedBy !== '') aria-describedby="{{ $fpDescribedBy }}" @endif
        >

        {{-- Fallback UI before FilePond JS mounts (prevents FOUC and native input flash) --}}
        <div role="button" tabindex="0" class="filepond--fallback-dropzone {{ $isAvatar ? 'filepond-fallback-avatar' : '' }}" onclick="document.getElementById('{{ $id }}')?.click()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();document.getElementById('{{ $id }}')?.click();}">
            @if (isset($slot) && $slot->isNotEmpty())
                {{ $slot }}
            @else
                {!! $resolvedLabelIdle !!}
            @endif
        </div>

        {{-- Hidden container for presigned upload keys synchronization with standard forms --}}
        <div x-ref="hiddenContainer" class="hidden"></div>
    </div>

    {{-- Error message (Blade prop or runtime JS upload/validation error) --}}
    <p x-show="serverError"
       role="alert"
       id="{{ $id }}-error"
       class="mt-1.5 text-xs font-medium text-destructive flex items-center gap-1 {{ $isAvatar ? 'justify-center' : '' }}"
       @if (!$hasError || !$errorMessage) style="display:none" @endif>
        <svg aria-hidden="true" class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="7.5" x2="12" y2="12.75" />
            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
        </svg>
        <span x-text="serverError">{{ $errorMessage }}</span>
    </p>

    @if ($info)
        <p x-show="!serverError" id="{{ $id }}-info" class="mt-1.5 text-xs text-muted-foreground {{ $isAvatar ? 'text-center' : '' }}" @if ($hasError && $errorMessage) style="display:none" @endif>
            {{ $info }}
        </p>
    @endif
</div>
