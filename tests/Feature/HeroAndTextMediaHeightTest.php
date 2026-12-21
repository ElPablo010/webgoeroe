<?php

use Illuminate\Support\Facades\Blade;

/**
 * Een foto naast de tekst volgt op desktop exact de hoogte van de tekstkolom:
 * de foto staat absoluut in haar kolom, de tekst bepaalt de rijhoogte.
 * Video, meerdere afbeeldingen en een achtergrondfoto blijven ongemoeid.
 */
function renderHero(array $content): string
{
    return Blade::render('<x-site.sections.hero :content="$content" />', ['content' => $content + ['heading' => 'Kop']]);
}

function renderTextMedia(array $content): string
{
    return Blade::render('<x-site.sections.text-media :content="$content" />', ['content' => $content + ['heading' => 'Kop']]);
}

it('laat een hero-foto naast de tekst de hoogte van de tekstkolom volgen', function () {
    $html = renderHero([
        'image' => ['src' => '/storage/foto.jpg', 'alt' => 'Foto'],
        'image_layout' => 'side',
        'badge_title' => 'Badge',
    ]);

    expect($html)
        ->toContain('lg:grid-cols-[1.05fr_0.95fr] lg:items-stretch')
        ->toContain('text-left lg:self-center')
        ->toContain('lg:min-h-[20rem]')
        ->toContain('relative h-auto max-h-[75vh] w-full rounded-3xl object-cover shadow-2xl shadow-primary-900/20 ring-1 ring-slate-900/5 lg:absolute lg:inset-0 lg:h-full lg:max-h-none lg:w-full')
        ->toContain('absolute -bottom-5 left-4 right-4 z-10 flex');
});

it('laat een hero-video naast de tekst ongemoeid', function () {
    $html = renderHero([
        'image' => ['src' => '/storage/poster.jpg'],
        'image_layout' => 'side',
        'video_url' => 'https://www.youtube.com/watch?v=abcdefghijk',
    ]);

    expect($html)
        ->toContain('youtube-nocookie.com/embed/abcdefghijk')
        ->toContain('grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]')
        ->not->toContain('lg:items-stretch')
        ->not->toContain('lg:self-center')
        ->not->toContain('lg:min-h-[20rem]')
        ->not->toContain('lg:max-h-none');
});

it('laat een hero met achtergrondfoto ongemoeid', function () {
    $html = renderHero([
        'image' => ['src' => '/storage/achtergrond.jpg'],
        'image_layout' => 'background',
    ]);

    expect($html)
        ->toContain('absolute inset-0 h-full w-full object-cover opacity-[0.14]')
        ->toContain('mx-auto max-w-4xl text-center')
        ->not->toContain('lg:items-stretch')
        ->not->toContain('lg:min-h-[20rem]')
        ->not->toContain('lg:max-h-none');
});

it('laat een enkele afbeelding in tekst-en-media de hoogte van de tekst volgen', function () {
    $html = renderTextMedia([
        'media_type' => 'image',
        'media' => ['src' => '/storage/foto.jpg', 'alt' => 'Foto'],
    ]);

    expect($html)
        ->toContain('md:grid-cols-2 md:py-24 md:items-stretch')
        ->toContain('md:order-1 md:self-center')
        ->toContain('md:order-2 relative md:min-h-[18rem]')
        ->toContain('<picture class="block md:absolute md:inset-0 md:h-full md:w-full">')
        ->toContain('w-full rounded-2xl object-cover shadow-lg md:h-full');
});

it('laat video en meerdere afbeeldingen in tekst-en-media ongemoeid', function (array $content) {
    $html = renderTextMedia($content);

    expect($html)
        ->toContain('grid max-w-6xl items-center gap-12')
        ->not->toContain('md:items-stretch')
        ->not->toContain('md:self-center')
        ->not->toContain('md:min-h-[18rem]')
        ->not->toContain('md:absolute');
})->with([
    'video' => [['media_type' => 'video', 'video_url' => 'https://www.youtube.com/watch?v=abcdefghijk', 'media' => ['src' => '/storage/foto.jpg']]],
    'meerdere afbeeldingen' => [['media_type' => 'images', 'images' => [['src' => '/storage/a.jpg'], ['src' => '/storage/b.jpg']]]],
    'lege placeholder' => [['media_type' => 'image']],
]);
