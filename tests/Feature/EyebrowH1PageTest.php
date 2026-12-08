<?php

use App\Models\Page;

/*
 * "Boventitel is de H1" (core 0.70) in de eigen sectieviews van deze site: bv. de
 * pakketpagina's, waar "Websitepakketten" de H1 is en de titel eronder een h2.
 */

it('maakt de boventitel van het eerste blok de enige H1', function () {
    $page = Page::create(['title' => 'Eyebrow', 'slug' => 'eyebrow-h1-test', 'locale' => 'nl', 'published' => true]);
    $page->sections()->create(['section_type' => 'faq', 'position' => 0, 'content' => [
        'eyebrow' => 'Websitepakketten', 'heading' => 'Je website en alles wat klanten oplevert', 'eyebrow_h1' => true,
        'items' => [['question' => 'Vraag?', 'answer' => '<p>Antwoord</p>']],
    ]]);
    $page->sections()->create(['section_type' => 'faq', 'position' => 1, 'content' => [
        'eyebrow' => 'Tweede', 'heading' => 'Nog een blok', 'eyebrow_h1' => true,
        'items' => [['question' => 'V2?', 'answer' => '<p>A2</p>']],
    ]]);

    $html = $this->get('/eyebrow-h1-test')->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toMatch('/<h1[^>]*>\s*Websitepakketten\s*<\/h1>/')
        ->and($html)->toMatch('/<h2[^>]*>\s*Je website en alles wat klanten oplevert\s*<\/h2>/')
        ->and($html)->toMatch('/<p[^>]*>\s*Tweede\s*<\/p>/');
});
