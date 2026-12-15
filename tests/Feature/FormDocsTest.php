<?php

use Illuminate\Http\UploadedFile;

it('renders blade form documentation with all showcase components and server submission modal', function () {
    $response = $this->get('/docs/blade/form');

    $response->assertStatus(200)
        ->assertSee('showcase_full_name', false)
        ->assertSee('showcase_phone', false)
        ->assertSee('showcase_budget', false)
        ->assertSee('showcase_seats', false)
        ->assertSee('showcase_quantity', false)
        ->assertSee('showcase_code', false)
        ->assertSee('showcase_otp', false)
        ->assertSee('showcase_tags', false)
        ->assertSee('showcase_summary', false)
        ->assertSee('showcase_prompt', false)
        ->assertSee('showcase_department', false)
        ->assertSee('showcase_skills', false)
        ->assertSee('showcase_assignee_id', false)
        ->assertSee('showcase_launch_date', false)
        ->assertSee('showcase_sprint_start', false)
        ->assertSee('showcase_channels', false)
        ->assertSee('showcase_priority', false)
        ->assertSee('showcase_publish_now', false)
        ->assertSee('showcase_confidence', false)
        ->assertSee('showcase_cover', false)
        ->assertSee('showcase_attachment', false)
        ->assertSee('showcase_article_html', false)
        ->assertSee('showcase_members', false)
        ->assertSee('demo-integration-modal', false)
        ->assertSee('form-test-submission-modal', false);
});

it('accepts multipart json submissions on both blade and react form endpoints', function (string $endpoint) {
    $file = UploadedFile::fake()->create('proposal.pdf', 120, 'application/pdf');

    $response = $this->post($endpoint, [
        'full_name' => 'Alex Morgan',
        'department' => 'engineering',
        'skills' => ['react', 'laravel'],
        'cover_image' => $file,
    ], [
        'Accept' => 'application/json',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('submitted_data.full_name', 'Alex Morgan')
        ->assertJsonPath('submitted_data.department', 'engineering')
        ->assertJsonPath('submitted_data.skills.0', 'react')
        ->assertJsonPath('submitted_data.cover_image.original_name', 'proposal.pdf')
        ->assertJsonPath('submitted_data.cover_image.type', 'UploadedFile (Multipart)')
        ->assertJsonStructure(['success', 'message', 'submitted_data', 'submitted_at']);
})->with([
    'blade form endpoint' => '/docs/blade/form',
    'react form endpoint' => '/docs/react/form',
]);

it('includes all-components form demos in react form docs payload in en and id', function (string $locale, string $expectedTitle) {
    $response = $this->withSession(['locale' => $locale])->get('/docs/react/form?format=json');

    $response->assertStatus(200)
        ->assertJsonPath('locale', $locale)
        ->assertJsonPath('page.key', 'form')
        ->assertSee('form-all-inputs', false)
        ->assertSee('form-all-selection', false)
        ->assertSee('form-all-rich-media', false)
        ->assertSee($expectedTitle, false);
})->with([
    'english' => ['en', 'All Vibe Components in Form (Complete Payload)'],
    'indonesian' => ['id', 'Seluruh Komponen Vibe dalam Form (Uji Payload Lengkap)'],
]);
