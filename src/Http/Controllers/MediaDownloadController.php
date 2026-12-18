<?php

namespace Teknovate\VibeUi\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class MediaDownloadController extends Controller
{
    private const MAX_BYTES = 26214400; // 25 MB

    /**
     * Stream a remote image as a same-origin attachment so cross-origin lightboxes
     * download directly without redirecting the user's tab or hitting CORS failures.
     */
    public function download(Request $request): Response
    {
        $url = trim((string) $request->query('url', ''));
        if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
            abort(400, 'Invalid URL parameter');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));
        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || $host === 'localhost') {
            abort(400, 'Invalid URL scheme or host');
        }

        $ips = $this->resolveHostIps($host);
        if ($ips === []) {
            abort(403, 'Blocked destination host');
        }
        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                abort(403, 'Blocked destination host');
            }
        }

        try {
            $remote = Http::timeout(15)
                ->withOptions(['allow_redirects' => false])
                ->get($url);
        } catch (\Throwable) {
            abort(502, 'Unable to fetch remote image');
        }

        if (! $remote->successful()) {
            abort(404, 'Image not found');
        }

        $contentType = strtolower(trim((string) strtok((string) $remote->header('Content-Type'), ';')));
        if ($contentType === '' || ! str_starts_with($contentType, 'image/')) {
            abort(415, 'Unsupported media type');
        }

        $body = $remote->body();
        if ($body === '' || strlen($body) > self::MAX_BYTES) {
            abort(413, 'Image exceeds maximum download size');
        }

        $rawName = (string) ($request->query('name') ?: basename((string) (parse_url($url, PHP_URL_PATH) ?: 'image')));
        $filename = preg_replace('/[^a-zA-Z0-9._-]+/', '-', basename($rawName)) ?: 'image';
        $ext = $this->extensionFromMime($contentType, $url);
        if (! preg_match('/\.[a-zA-Z0-9]{2,5}$/', $filename)) {
            $filename .= '.' . $ext;
        }

        return response($body, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($body),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    /**
     * Resolve all A / AAAA records for a hostname to guard against SSRF.
     *
     * @return list<string>
     */
    protected function resolveHostIps(string $host): array
    {
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return [$host];
        }

        $ips = [];
        $ipv4 = @gethostbynamel($host);
        if (is_array($ipv4)) {
            $ips = array_merge($ips, $ipv4);
        }

        if (function_exists('dns_get_record')) {
            $ipv6 = @dns_get_record($host, DNS_AAAA);
            if (is_array($ipv6)) {
                foreach ($ipv6 as $record) {
                    if (! empty($record['ipv6'])) {
                        $ips[] = (string) $record['ipv6'];
                    }
                }
            }
        }

        return array_values(array_unique(array_filter($ips)));
    }

    protected function extensionFromMime(string $mime, string $url): string
    {
        return match (true) {
            str_contains($mime, 'png') => 'png',
            str_contains($mime, 'webp') => 'webp',
            str_contains($mime, 'svg') => 'svg',
            str_contains($mime, 'gif') => 'gif',
            str_contains($mime, 'avif') => 'avif',
            str_contains($mime, 'jpeg'), str_contains($mime, 'jpg') => 'jpg',
            default => preg_match('/\.([a-zA-Z0-9]{2,5})(?:[?#].*)?$/', $url, $m) ? strtolower($m[1]) : 'jpg',
        };
    }
}
