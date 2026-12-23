<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FilepondController extends Controller
{
    /**
     * Tampilkan halaman dokumentasi FilePond.
     */
    public function index()
    {
        try {
            $allFiles = Storage::allFiles('public/presigned');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Filepond docs failed to list sample files from storage.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);
            $allFiles = [];
        }

        $imageExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'];

        // Cari file berformat gambar untuk avatar (prioritaskan nama yang mengandung "avatar")
        $avatarFile = collect($allFiles)->first(function ($file) use ($imageExtensions) {
            return str_contains(strtolower($file), 'avatar') && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $imageExtensions);
        }) ?? collect($allFiles)->first(function ($file) use ($imageExtensions) {
            return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), $imageExtensions);
        });

        $existingFiles = collect($allFiles)
            ->take(3)
            ->map(fn($file) => Storage::url($file))
            ->values()
            ->all();

        $existingAvatar = $avatarFile
            ? Storage::url($avatarFile)
            : asset('vibe/favicon/web-app-manifest-512x512.png');

        return view('docs.filepond.index', compact('existingFiles', 'existingAvatar'));
    }

    public function requestTest(Request $request)
    {
        $all = $this->mergeInputsAndFiles($request->input(), $request->allFiles());
        $formatted = [];

        foreach ($all as $key => $value) {
            $formatted[$key] = $this->formatRequestValue($value);
        }

        return response()->json([
            'status' => 'success',
            'request' => $formatted,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Merge request input data and uploaded files safely, ensuring files are not
     * overwritten or discarded when both string inputs and files share the same key (e.g. documents[]).
     */
    protected function mergeInputsAndFiles(array $input, array $files): array
    {
        $merged = $input;

        foreach ($files as $key => $fileVal) {
            if (!isset($merged[$key])) {
                $merged[$key] = $fileVal;
            } elseif (is_array($merged[$key]) && is_array($fileVal)) {
                $keyIntersection = array_intersect_key($merged[$key], $fileVal);
                if (empty($keyIntersection)) {
                    $merged[$key] = $fileVal + $merged[$key];
                    ksort($merged[$key], SORT_NUMERIC);
                    $merged[$key] = array_values($merged[$key]);
                } elseif (array_is_list($merged[$key]) && array_is_list($fileVal)) {
                    $merged[$key] = array_merge($merged[$key], $fileVal);
                } else {
                    $merged[$key] = $this->mergeInputsAndFiles($merged[$key], $fileVal);
                    ksort($merged[$key], SORT_NUMERIC);
                    $merged[$key] = array_values($merged[$key]);
                }
            } elseif (is_array($merged[$key])) {
                $merged[$key][] = $fileVal;
            } else {
                $merged[$key] = [$merged[$key], $fileVal];
            }
        }

        return $merged;
    }

    /**
     * Format request payload values, converting UploadedFile instances to readable file metadata.
     */
    protected function formatRequestValue($value)
    {
        if ($value instanceof \Illuminate\Http\UploadedFile) {
            $bytes = $value->getSize();
            $size = $bytes >= 1048576
                ? round($bytes / 1048576, 2) . ' MB'
                : round($bytes / 1024, 1) . ' KB';

            return [
                'original_name' => $value->getClientOriginalName(),
                'mime_type' => $value->getClientMimeType(),
                'size' => $size,
                'type' => 'UploadedFile (Multipart)',
            ];
        }

        if (is_array($value)) {
            return array_map([$this, 'formatRequestValue'], $value);
        }

        return $value;
    }

    public function store(Request $request)
    {
        return $this->requestTest($request);
    }

    public function presigned(Request $request)
    {
        abort_unless(app()->environment('local', 'testing') || $request->user() !== null, 403);

        $maxBytes = 50 * 1024 * 1024; // 50MB

        $request->validate([
            'filename' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'size' => ['nullable', 'integer', 'max:' . $maxBytes],
        ], [
            'size.max' => __('vibe/filepond.presigned_max_size'),
        ]);

        $rawFilename = $request->filename ?? Str::random(10);
        $extension = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) pathinfo($rawFilename, PATHINFO_EXTENSION));
        $hashedName = hash('sha256', $rawFilename . microtime()) . ($extension ? '.' . $extension : '');

        $url = Storage::temporaryUploadUrl('public/presigned/' . $hashedName, now()->addMinutes(15));

        return response()->json([
            'url' => $url,
        ]);
    }

    /**
     * Download proxy to stream remote/S3 files with forced Content-Disposition: attachment header.
     */
    public function download(Request $request)
    {
        abort_unless(app()->environment('local', 'testing') || $request->user() !== null, 403);

        $url = (string) $request->query('url', '');
        $rawName = (string) ($request->query('name') ?: basename((string) (parse_url($url, PHP_URL_PATH) ?: 'download')));
        $filename = preg_replace('/["\r\n\\\\]+/', '_', basename($rawName)) ?: 'download';

        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            abort(400, 'Invalid URL parameter');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = (string) parse_url($url, PHP_URL_HOST);
        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            abort(400, 'Invalid URL scheme or host');
        }

        $resolvedIps = @gethostbynamel($host);
        $ipsToCheck = is_array($resolvedIps) && $resolvedIps !== [] ? $resolvedIps : [$host];
        foreach ($ipsToCheck as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                abort(403, 'Blocked destination host');
            }
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(15)
                ->withOptions(['allow_redirects' => false])
                ->get($url);
            if (! $response->successful()) {
                abort(404, 'File not found');
            }

            $contentType = $response->header('Content-Type') ?: 'application/octet-stream';
            $body = $response->body();

            return response($body, 200, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Length' => strlen($body),
            ]);
        } catch (\Throwable $e) {
            abort(502, 'Unable to fetch remote file');
        }
    }
}
