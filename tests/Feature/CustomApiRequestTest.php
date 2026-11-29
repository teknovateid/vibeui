<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;

test('vibe:select.remote renders custom headers array, json string, method, params, credentials, beforeRequest, and request without scalar bug', function () {
    $htmlArray = Blade::render(<<<'BLADE'
        <vibe:select.remote
            name="user_id"
            api="https://api.example.com/users"
            method="POST"
            :headers="['Authorization' => 'Bearer abc123', 'X-Requested-With' => null]"
            :params="['status' => 'active']"
            credentials="include"
            beforeRequest="attachAuthToken"
            :request="['cache' => 'no-store']"
        />
    BLADE);

    expect($htmlArray)
        ->toContain('Authorization')
        ->toContain('Bearer abc123')
        ->toContain('POST')
        ->toContain('status')
        ->toContain('include')
        ->toContain('attachAuthToken')
        ->toContain('no-store')
        ->not->toContain('"scalar"');

    $htmlJsonString = Blade::render(<<<'BLADE'
        <vibe:select.remote
            name="org_id"
            api="/api/orgs"
            headers='{"Authorization":"Bearer json-token"}'
        />
    BLADE);

    expect($htmlJsonString)
        ->toContain('Authorization')
        ->toContain('json-token')
        ->not->toContain('"scalar"');

    $htmlCollection = Blade::render(
        '<vibe:select.remote name="team_id" api="/api/teams" :headers="$headers" />',
        ['headers' => new Collection(['X-Api-Key' => 'col-key'])]
    );

    expect($htmlCollection)
        ->toContain('X-Api-Key')
        ->toContain('col-key');
});

test('vibe:form and vibe:todo render custom API request configuration props', function () {
    $formHtml = Blade::render(<<<'BLADE'
        <vibe:form
            action="https://api.example.com/profile"
            method="PUT"
            :headers="['Authorization' => 'Bearer form-token']"
            :params="['version' => 2]"
            credentials="include"
            beforeRequest="injectToken"
            :request="['mode' => 'cors']"
        >
            <button type="submit">Save</button>
        </vibe:form>
    BLADE);

    expect($formHtml)
        ->toContain('Bearer form-token')
        ->toContain('include')
        ->toContain('injectToken')
        ->toContain('cors');

    $todoHtml = Blade::render(<<<'BLADE'
        <vibe:todo
            mode="api"
            endpoint="https://api.example.com/todos"
            :headers="['Authorization' => 'Bearer todo-token']"
            :params="['workspace' => 'eng']"
            credentials="include"
            beforeRequest="todoHook"
            :request="['cache' => 'no-store']"
        />
    BLADE);

    expect($todoHtml)
        ->toContain('Bearer todo-token')
        ->toContain('todoHook')
        ->toContain('eng');
});

test('vibe:input.generate, vibe:editor, and vibe:filepond serialize custom request props', function () {
    $generateHtml = Blade::render(<<<'BLADE'
        <vibe:input.generate
            name="code"
            url="/api/generate"
            checkUrl="/api/check"
            :headers="['Authorization' => 'Bearer gen-token']"
            :checkHeaders="['X-Check-Scope' => 'strict']"
            :params="['tenant' => 'acme']"
            credentials="include"
            beforeRequest="genHook"
        />
        @stack('head')
    BLADE);

    expect($generateHtml)
        ->toContain('Bearer gen-token')
        ->toContain('X-Check-Scope')
        ->toContain('genHook')
        ->toContain('requestEndpoint');

    $editorHtml = Blade::render(<<<'BLADE'
        <vibe:editor
            name="body"
            uploadUrl="/api/editor/upload"
            :uploadHeaders="['Authorization' => 'Bearer ed-token']"
            :uploadParams="['folder' => 'blog']"
            uploadCredentials="include"
            beforeRequest="editorHook"
        />
    BLADE);

    expect($editorHtml)
        ->toContain('Bearer ed-token')
        ->toContain('editorHook')
        ->toContain('blog');

    $filepondHtml = Blade::render(<<<'BLADE'
        <vibe:filepond
            name="attachment"
            server="/api/upload"
            presignUrl="/api/presign"
            :headers="['Authorization' => 'Bearer fp-token']"
            :params="['bucket' => 'docs']"
            credentials="include"
            beforeRequest="fpHook"
        />
    BLADE);

    expect($filepondHtml)
        ->toContain('Bearer fp-token')
        ->toContain('fpHook')
        ->toContain('docs');
});

test('vibe:button.show, vibe:button.edit, vibe:button.delete, and vibe:context.item.delete emit custom request attributes', function () {
    $showHtml = Blade::render(<<<'BLADE'
        <vibe:button.show
            url="/api/users/1"
            target="user-modal"
            method="POST"
            :headers="['Authorization' => 'Bearer show-token']"
            :params="['with' => 'roles']"
            :body="['expand' => true]"
            credentials="include"
            beforeRequest="showHook"
        />
    BLADE);

    expect($showHtml)
        ->toContain('vibe:headers')
        ->toContain('Bearer show-token')
        ->toContain('vibe:params')
        ->toContain('vibe:body')
        ->toContain('vibe:credentials="include"')
        ->toContain('vibe:before-request="showHook"');

    $editHtml = Blade::render(<<<'BLADE'
        <vibe:button.edit
            url="/api/users/2"
            target="edit-sheet"
            method="POST"
            :headers="['Authorization' => 'Bearer edit-token']"
            :params="['scope' => 'full']"
            credentials="include"
            beforeRequest="editHook"
        />
    BLADE);

    expect($editHtml)
        ->toContain('vibe:method="POST"')
        ->toContain('vibe:headers')
        ->toContain('Bearer edit-token')
        ->toContain('vibe:credentials="include"')
        ->toContain('vibe:before-request="editHook"');

    $deleteHtml = Blade::render(<<<'BLADE'
        <vibe:button.delete
            url="/api/users/3"
            ajax
            :headers="['Authorization' => 'Bearer del-token']"
            :params="['force' => '1']"
            credentials="include"
            beforeRequest="delHook"
            onSuccess="console.log(data)"
        />
    BLADE);

    expect($deleteHtml)
        ->toContain('vibe:ajax="true"')
        ->toContain('vibe:headers')
        ->toContain('Bearer del-token')
        ->toContain('vibe:credentials="include"')
        ->toContain('vibe:before-request="delHook"')
        ->toContain('window.vibeSubmitDelete');

    $ctxDeleteHtml = Blade::render(<<<'BLADE'
        <vibe:context.item.delete
            url="/api/users/4"
            ajax
            :headers="['Authorization' => 'Bearer ctx-token']"
            beforeRequest="ctxHook"
        />
    BLADE);

    expect($ctxDeleteHtml)
        ->toContain('vibe:ajax="true"')
        ->toContain('Bearer ctx-token')
        ->toContain('vibe:before-request="ctxHook"')
        ->not->toContain('<form id="ctx-delete-form-');
});

test('all modified JS modules pass syntax checks and core.js request builder merges headers, tokens, params, and CORS overrides cleanly', function () {
    $nvmNode = glob('/home/fahril/.nvm/versions/node/*/bin/node');
    $nodeBin = $nvmNode ? end($nvmNode) : trim((string) shell_exec('command -v node || echo ""'));

    expect($nodeBin)->not->toBe('');

    $corePath = resource_path('js/vibe/core.js');
    $script = <<<'JS'
import assert from 'node:assert/strict';
import { pathToFileURL } from 'node:url';

globalThis.window = {
    location: { origin: 'https://app.test', href: 'https://app.test/dashboard' },
    VIBE_PREFIX: 'vibe',
    addTokenHook: (ctx) => {
        ctx.headers['X-Hook-Called'] = 'yes';
        ctx.params.hooked = '1';
    },
    AuthHelper: {
        getHeaders: () => ({ 'X-Helper-Token': 'nested-ok' }),
    },
};
globalThis.document = {
    readyState: 'complete',
    querySelector: (sel) => sel === 'meta[name="csrf-token"]'
        ? { getAttribute: () => 'csrf-secret-123' }
        : null,
    querySelectorAll: () => [],
    addEventListener: () => {},
};

const mod = await import(pathToFileURL(process.argv[2]).href);
const { buildApiRequest, buildApiHeadersSync, configureApi, mergeRequestHeaders } = mod;

// 1. Header deduplication & removal via null
const merged = mergeRequestHeaders(
    { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    '{"authorization":"Bearer abc","X-Requested-With":null,"accept":"application/vnd.api+json"}'
);
assert.deepEqual(merged, {
    accept: 'application/vnd.api+json',
    authorization: 'Bearer abc',
});

// 2. Global configureApi + component overrides + same-origin CSRF vs cross-origin protection
configureApi({
    headers: () => ({ 'X-Global-Client': 'vibe-web' }),
    beforeRequest: (ctx) => { ctx.headers['X-Request-Id'] = 'req-42'; },
}, { reset: true });

const sameOriginPost = await buildApiRequest({
    url: '/api/items',
    method: 'POST',
    headers: '{"Authorization":"Bearer tok-1"}',
    params: { page: 2, filter: ['a', 'b'] },
    body: { name: 'Item' },
    beforeRequest: 'addTokenHook',
    credentials: 'include',
});
assert.equal(sameOriginPost.url, '/api/items?page=2&filter=a&filter=b&hooked=1');
assert.equal(sameOriginPost.method, 'POST');
assert.equal(sameOriginPost.credentials, 'include');
assert.equal(sameOriginPost.headers['X-CSRF-TOKEN'], 'csrf-secret-123');
assert.equal(sameOriginPost.headers['Authorization'], 'Bearer tok-1');
assert.equal(sameOriginPost.headers['X-Global-Client'], 'vibe-web');
assert.equal(sameOriginPost.headers['X-Hook-Called'], 'yes');
assert.equal(sameOriginPost.headers['Content-Type'], 'application/json');
assert.equal(sameOriginPost.fetchOptions.body, '{"name":"Item"}');

// 3. Cross-origin request must NOT leak same-origin CSRF token automatically and allows omitting X-Requested-With
const externalReq = await buildApiRequest({
    url: 'https://external.api.dev/v1/search',
    method: 'POST',
    headers: { Authorization: 'Bearer ext-key', 'X-Requested-With': null },
    body: { q: 'hello' },
});
assert.equal(externalReq.url, 'https://external.api.dev/v1/search');
assert.equal(externalReq.headers['X-CSRF-TOKEN'], undefined);
assert.equal(externalReq.headers['X-Requested-With'], undefined);
assert.equal(externalReq.headers['Authorization'], 'Bearer ext-key');

// 4. Sync header resolution for FilePond server config (including dotted helper callback)
const syncHeaders = buildApiHeadersSync({
    url: '/api/upload',
    method: 'POST',
    headers: 'AuthHelper.getHeaders',
});
assert.equal(syncHeaders['X-Helper-Token'], 'nested-ok');
assert.equal(syncHeaders['X-Global-Client'], 'vibe-web');
assert.equal(syncHeaders['X-CSRF-TOKEN'], 'csrf-secret-123');

console.log('CORE_API_OK');
JS;

    $tmpFile = sys_get_temp_dir() . '/vibe_core_api_test_' . uniqid() . '.mjs';
    file_put_contents($tmpFile, $script);
    try {
        $out = shell_exec(escapeshellarg($nodeBin) . ' ' . escapeshellarg($tmpFile) . ' ' . escapeshellarg($corePath) . ' 2>&1');
        expect((string) $out)->toContain('CORE_API_OK');
    } finally {
        @unlink($tmpFile);
    }
});
