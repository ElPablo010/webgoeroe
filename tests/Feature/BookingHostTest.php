<?php
use App\Models\Page;
it('shows the host photo and text in the booking hero', function () {
    $page = Page::create(['title' => 'Scan', 'slug' => 'scan-test', 'locale' => 'nl', 'published' => true]);
    $page->sections()->create(['section_type' => 'booking', 'sort_order' => 1, 'content' => [
        'layout' => 'hero', 'provider' => 'calendly', 'url' => 'https://calendly.com/x/y', 'heading' => 'Boek',
        'host_photo' => '/storage/website-media/p.webp', 'host_text' => 'Je spreekt met Pieter',
    ]]);
    $this->get('/scan-test')->assertOk()->assertSee('Je spreekt met Pieter')->assertSee('/storage/website-media/p.webp', false);
});
