<?php

namespace App\Providers;

use App\Filament\Schemas\Sections\CalculatorFields;
use App\Filament\Schemas\Sections\CaseResultsFields;
use App\Filament\Schemas\Sections\ClientLogosFields;
use App\Filament\Schemas\Sections\ComparisonFields;
use App\Filament\Schemas\Sections\ConversionCalculatorFields;
use App\Filament\Schemas\Sections\CustomerProofFields;
use App\Filament\Schemas\Sections\CustomerStoryFields;
use App\Filament\Schemas\Sections\CycleFields;
use App\Filament\Schemas\Sections\FeatureBandFields;
use App\Filament\Schemas\Sections\LeadCheckFields;
use App\Filament\Schemas\Sections\OutcomesFields;
use App\Filament\Schemas\Sections\PackageOrderFields;
use App\Filament\Schemas\Sections\PackagesFields;
use App\Filament\Schemas\Sections\ProblemConsequenceFields;
use App\Filament\Schemas\Sections\SystemPartsFields;
use App\Livewire\LeadCheckForm;
use App\Livewire\PackageOrderForm;
use App\Mcp\Tools\CreateCase;
use App\Mcp\Tools\CreatePost;
use App\Mcp\Tools\ListCases;
use App\Mcp\Tools\ListPayments;
use App\Mcp\Tools\ListPosts;
use App\Mcp\Tools\PreviewImage;
use App\Mcp\Tools\PublishCase;
use App\Mcp\Tools\PublishPost;
use App\Mcp\Tools\UnpublishCase;
use App\Mcp\Tools\UnpublishPost;
use App\Mcp\Tools\UpdateCase;
use App\Mcp\Tools\UpdatePost;
use App\Mcp\Tools\UploadMediaFile;
use App\Models\Page;
use App\Support\AdAttribution;
use App\Support\AiCoaching;
use App\Support\LeadCheck;
use App\Support\LeadCheckExtensions;
use App\Support\PackageOrder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Livewire\Livewire;
use Webgoeroe\Chat\Support\WidgetVisibility;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Events\PaymentPaid;
use Webgoeroe\Core\Filament\Schemas\Components\MediaPickerField;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Components\RichText;
use Webgoeroe\Core\Filament\Schemas\Sections\CtaLinkSchema;
use Webgoeroe\Core\Integrations\Meta\ConversionsApi;
use Webgoeroe\Core\Support\SubmissionLayout;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    /**
     * Blog-, cases- en betalingstools voor de MCP-koppeling van de core (POST /mcp).
     * upload_media_from_url komt uit de core zelf.
     */
    protected function registerMcpTools(): void
    {
        Core::mcpTools()->add([
            // Blog
            ListPosts::class, CreatePost::class, UpdatePost::class, PublishPost::class, UnpublishPost::class,
            // Cases
            ListCases::class, CreateCase::class, UpdateCase::class, PublishCase::class, UnpublishCase::class,
            // Gedeeld
            UploadMediaFile::class, PreviewImage::class,
            // Betalingen (alleen-lezen, voor de facturatie)
            ListPayments::class,
        ]);
    }

    public function boot(): void
    {
        // Eigen (merk-)consentscherm voor de OAuth-flow, o.a. de claude.ai-connector.
        Passport::authorizationView('oauth.authorize');

        $this->registerMcpTools();
        // Vóór registerBlocks(): dat hangt "Wisselen met een ander blok" aan alle bestaande types.
        $this->registerPackageOrders();
        $this->registerBlocks();
        $this->registerBookings();
        $this->hideChatWidgetOnLandingPages();
        $this->registerLeadChecks();
        $this->registerSubmissionLayouts();
        // Schema.org-Service met de twee prijzen op /ai-coaching (FAQPage en BreadcrumbList levert de core).
        Core::seo()->pageGraph(fn (array $nodes, $page): array => AiCoaching::graph($nodes, $page));
        // Startformulier van de landingspagina "Speed to lead elektriciens".
        Core::formTypes()->register('speed_to_lead_start', 'Speed to lead: starten', 'forms.speed-to-lead-start-form', [], 'Speed to lead: starten');
    }

    /**
     * Eigen kalender (core): herkomst van de advertentie meebewaren (`herkomst` staat
     * op Integraties aan het GHL-veld "Herkomst advertentie" gekoppeld). Het Meta-event
     * Schedule stuurt de core zelf (Meta Conversions API, standaard uit).
     */
    protected function registerBookings(): void
    {
        Core::bookings()
            ->rules(AdAttribution::RULES)
            ->data(fn (Request $request): array => AdAttribution::data($request));
    }

    /**
     * Lekkencheck (blok `lead_check`; tot core 0.27 in de core): blok, aanvraagtype,
     * GHL per vraag, veldlabels en formulier. Plus de herkomst van de advertentie
     * meebewaren (zoals bij de boeking) en het Meta-serverevent "Lead" met hetzelfde event_id als de pixel.
     */
    protected function registerLeadChecks(): void
    {
        $this->app->singleton(LeadCheckExtensions::class);

        Core::blocks()
            ->register(LeadCheckForm::TYPE, 'Lekkencheck (vragen + resultaat)', [LeadCheckFields::class, 'make'])
            // Per vraag een eigen GHL-veld, de resultaatvelden en een tag per oranje/rood lek.
            ->ghl(LeadCheckForm::TYPE, LeadCheckForm::TYPE, sync: function (array $content, array $data): array {
                $fields = [];

                foreach (LeadCheck::questions($content) as $question) {
                    if (filled($question['ghl_field'])) {
                        $fields[] = ['form' => $question['key'], 'ghl' => $question['ghl_field']];
                    }
                }

                foreach ((array) ($content['ghl_result'] ?? []) as $key => $ghl) {
                    if (filled($ghl)) {
                        $fields[] = ['form' => (string) $key, 'ghl' => (string) $ghl];
                    }
                }

                return ['fields' => $fields, 'tags' => (array) ($data['leak_tags'] ?? [])];
            });

        Core::formTypes()
            ->category(LeadCheckForm::TYPE, 'Lekkencheck', fn (): bool => Core::model('page_section')::query()->where('section_type', LeadCheckForm::TYPE)->exists())
            ->fieldLabels([
                'result_year' => 'Bedrag per jaar',
                'result_month' => 'Bedrag per maand',
                'lost_clients' => 'Gemiste klanten per maand',
                'top_leak' => 'Grootste lek',
                'top_leak_advice' => 'Tip bij het grootste lek',
                'leaks' => 'Lekken',
                'score' => 'Score',
                'leak_tags' => 'Lek-tags',
            ]);

        Livewire::component(LeadCheck::COMPONENT, LeadCheckForm::class);

        LeadCheck::hooks()
            ->rules(AdAttribution::RULES)
            ->data(fn (Request $request): array => AdAttribution::data($request))
            ->submitted(fn (Request $request, Model $submission, array $contact) => ConversionsApi::recordSubmission($submission, $request->input('tracking'), 'Lead', $request));
    }

    /**
     * Het detailvenster van een omzetcheck: de vragen zoals de bezoeker ze zag (conversion-calculator.blade.php)
     * en het resultaat, in plaats van de interne sleutels. Enkel de weergave.
     */
    protected function registerSubmissionLayouts(): void
    {
        // Pas vanaf core 0.102; op een oudere core blijft het venster zoals het was.
        if (! class_exists(SubmissionLayout::class)) {
            return;
        }

        $number = function (mixed $value): string {
            if (! is_numeric($value)) {
                return (string) $value;
            }

            return preg_replace('/,00$/', '', number_format((float) $value, 2, ',', '.'));
        };

        // Sinds de vraag "van 10 aanvragen" is er `won`; het percentage (`close` = won x 10) zou dan dubbel staan.
        $layout = new class extends SubmissionLayout
        {
            public function resolve(Model $record): array
            {
                $resolved = parent::resolve($record);

                if (isset($record->data['won'])) {
                    foreach ($resolved['groups'] as &$group) {
                        $group['rows'] = array_values(array_filter($group['rows'], fn (array $row): bool => $row['key'] !== 'close'));
                    }
                }

                return $resolved;
            }
        };

        $omzetcheck = $layout
            ->group('Contact', [
                'first_name' => 'Voornaam',
                'email' => 'E-mail',
                'phone' => 'Gsm',
                'website' => 'Website',
            ])
            ->group('Wat :naam invulde', [
                'sector' => 'Wat doe je?',
                'visitors' => ['Websitebezoekers per maand', $number],
                'leads' => ['Aanvragen per maand', $number],
                'won' => ['Van 10 aanvragen, hoeveel worden er klant?', fn (mixed $value): string => $value.' op 10'],
                // Enkel bij aanvragen van vóór die vraag.
                'close' => ['Hoeveel % wordt klant', fn (mixed $value): string => $number($value).'%'],
                'value' => ['Waarde per klant', fn (mixed $value): string => '€ '.$number($value)],
            ])
            ->group('Resultaat dat :naam te zien kreeg', [
                'sector_average_used' => ['Gerekend met sectorgemiddelde', fn (mixed $value): string => $value.' op 10'],
                'amount' => ['Loopt naar schatting mis', fn (mixed $value): string => $value.' per jaar'],
                'extra_leads' => ['Extra aanvragen mogelijk', fn (mixed $value): string => $value.' per maand'],
            ])
            ->source([
                'herkomst' => 'Herkomst',
                'attribution' => [
                    'utm_source' => 'Advertentiebron',
                    'utm_medium' => 'Medium',
                    'utm_campaign' => 'Campagne',
                    'utm_content' => 'Advertentie',
                    'utm_term' => 'Zoekterm',
                    'sector' => 'Sector uit de advertentie',
                ],
            ])
            // Zelfde bedrag als `amount`.
            ->hide('yearly');

        // De kern op Leads → Acties; pas op een core die dit kent.
        if (method_exists($omzetcheck, 'summary')) {
            $omzetcheck->summary(fn (Model $record): ?string => filled($record->data['amount'] ?? null)
                ? 'loopt '.$record->data['amount'].' per jaar mis'
                : null);
        }

        Core::formTypes()->submissionLayout('omzetcheck', $omzetcheck);

        Core::formTypes()->submissionLayout(LeadCheckForm::TYPE, SubmissionLayout::make()
            // De antwoorden staan onder de sleutel van de vraag; toon de vraag uit het blok, in die volgorde.
            ->group(SubmissionLayout::ANSWERS, fn (Model $record): array => collect(LeadCheck::questions((array) $record->section?->content))
                ->mapWithKeys(fn (array $question): array => [$question['key'] => $question['question']])
                ->all())
            ->group('Resultaat dat :naam te zien kreeg', array_fill_keys(
                ['result_year', 'result_month', 'lost_clients', 'score', 'top_leak', 'top_leak_advice', 'leaks'],
                null,
            ))
            ->source(['leak_tags' => 'Lek-tags'])
            // Zelfde als de voornaam.
            ->hide('name'));
    }

    /**
     * Blokken die enkel deze site heeft, en de extra velden op core-blokken.
     * De publieke views staan in resources/views/components/site/sections.
     */
    /** Blok "Bestellen en betalen": een maandpakket kopen op de pagina zelf (App\Support\PackageOrder). */
    protected function registerPackageOrders(): void
    {
        Core::blocks()
            ->register(PackageOrder::TYPE, 'Bestellen en betalen (maandpakket)', PackageOrderFields::class)
            ->ghl(PackageOrder::TYPE, PackageOrder::TYPE);

        Core::formTypes()
            ->category(PackageOrder::TYPE, 'Bestelling pakket', fn (): bool => Core::model('page_section')::query()->where('section_type', PackageOrder::TYPE)->exists())
            ->fieldLabels([
                'package' => 'Pakket',
                'monthly' => 'Per maand',
                'payment' => 'Betaling',
                'paid_at' => 'Betaald op',
                'subscription_id' => 'Abonnement nr.',
                'vat_number' => 'Ondernemingsnummer',
            ]);

        Livewire::component(PackageOrder::COMPONENT, PackageOrderForm::class);
        Event::listen(PaymentPaid::class, [PackageOrder::class, 'onPaid']);
    }

    protected function registerBlocks(): void
    {
        Core::blocks()
            // Agenda (boeking): GoHighLevel (iframe, pop-up of eigen kalender, met de
            // formuliervelden) komt uit de core zodra "Koppeling GoHighLevel" aanstaat.
            ->extend('booking', function (array $fields): array {
                // Opmaak in dezelfde woorden en op dezelfde plek als bij het formulierblok:
                // na de tekstvelden, net vóór de agenda-instellingen. Badge en vinkjes
                // gelden voor beide opmaken (de core toont ze enkel bij "hero").
                $layout = null;
                foreach ($fields as $i => $field) {
                    if ($field instanceof Select && $field->getName() === 'layout') {
                        $layout = $field->label('Layout (op brede schermen)')->options([
                            'hero' => 'Naast de tekst (kalender rechts)',
                            'section' => 'Onder de tekst (gecentreerd)',
                        ]);
                        unset($fields[$i]);
                    }
                    if (is_object($field) && method_exists($field, 'getName') && in_array($field->getName(), ['badge', 'benefits'], true)) {
                        $field->visible(true);
                    }
                }
                $fields = array_values($fields);
                // Kleine tekst onder de agenda (prijzen, betaling, een alternatief voor wie twijfelt).
                $fields[] = Textarea::make('after_text')
                    ->label('Tekst onder de agenda (optioneel)')
                    ->helperText('Kleine tekst onder de kalender. Een lege regel start een nieuwe alinea.')
                    ->rows(3)
                    ->maxLength(1000);
                // Met wie je afspreekt (enkel bij "Naast de tekst"): kleine ronde foto + één regel onder de vinkjes.
                $fields[] = Grid::make(['default' => 1, 'md' => 2])
                    ->schema([
                        MediaPickerField::make('host_photo', 'Foto van wie je spreekt (optioneel)', required: false),
                        TextInput::make('host_text')
                            ->label('Tekst naast de foto')
                            ->placeholder('Je spreekt met Pieter, oprichter van De WebGoeroe')
                            ->maxLength(120),
                    ])
                    ->visible(fn (Get $get): bool => $get('layout') === 'hero');
                if ($layout) {
                    // Opmaak als eerste veld in het raster van Aanbieder: Opmaak | Aanbieder.
                    $providerGrid = collect($fields)->search(fn ($f) => $f instanceof Grid
                        && collect($f->getDefaultChildComponents())->contains(fn ($c) => is_object($c) && method_exists($c, 'getName') && $c->getName() === 'provider'));
                    if ($providerGrid === false) {
                        $fields[] = $layout;
                    } else {
                        $fields[$providerGrid]->schema([$layout, ...$fields[$providerGrid]->getDefaultChildComponents()]);
                    }
                }

                return $fields;
            })
            ->register('calculator', 'Calculator (gemiste omzet)', CalculatorFields::class)
            ->register('conversion_calculator', 'Calculator (website-conversie)', ConversionCalculatorFields::class)
            // Levert aanvragen van type omzetcheck: tags, bron en deal per blok (core).
            ->ghl('conversion_calculator', 'omzetcheck')
            ->register('case_results', 'Case-resultaten', CaseResultsFields::class)
            // Blokken van de homepage rond de cyclus (licht design, 12/2026).
            ->register('client_logos', 'Klantenstrook (logo\'s)', ClientLogosFields::class)
            ->register('comparison', 'Vergelijking (twee kaarten)', ComparisonFields::class)
            ->register('cycle', 'Cyclus (cirkel met stappen)', CycleFields::class)
            ->register('problem_consequence', 'Probleem en gevolg', ProblemConsequenceFields::class)
            ->register('outcomes', 'Resultaten (wat verandert er)', OutcomesFields::class)
            ->register('customer_proof', 'Klantbewijs (case met quote)', CustomerProofFields::class)
            ->register('customer_story', 'Klantverhaal (stappen met gsm)', CustomerStoryFields::class)
            ->register('system_parts', 'Systeemonderdelen (cirkel en voorbeelden)', SystemPartsFields::class)
            ->extend('text_media', fn (array $fields): array => [
                ...$fields,
                Toggle::make('list_checks')
                    ->label('Opsomming met vinkjes')
                    ->helperText('Toont de opsomming in de tekst met vinkjes in plaats van bolletjes.'),
                Toggle::make('zoom')
                    ->label('Afbeelding vergroten bij een klik')
                    ->helperText('Een klik of tik opent de afbeelding groot.'),
            ])
            ->extend('process_steps', fn (array $fields): array => [
                ...$fields,
                Select::make('layout')
                    ->label('Weergave van de stappen')
                    ->options(['numbers' => 'Grote nummers', 'path' => 'Bolletjes met stippellijn'])
                    ->default('numbers')
                    ->live(),
                Toggle::make('continues')
                    ->label('Pijl na de laatste stap')
                    ->helperText('Toont na de laatste stap een stippellijn met een pijl: het loopt verder.')
                    ->visible(fn (Get $get): bool => $get('layout') === 'path'),
                TextInput::make('cta_note')->label('Tekst onder de knop (optioneel)')->maxLength(120),
            ])
            ->register('packages', 'Pakketten (prijskaarten)', PackagesFields::class)
            ->register('feature_band', 'Tekst en tegels', FeatureBandFields::class, withBackground: false)
            // Cases-grid komt uit de module webgoeroe/cases (eigen ontwerp in
            // components/site/sections/cases-grid).
            // Contactgegevens naast het formulier (e-mail, telefoon, adres), net
            // onder de kop en vóór de formulierkeuze.
            ->extend('form', function (array $fields): array {
                array_splice($fields, max(0, count($fields) - 2), 0, [
                    Grid::make(['default' => 1, 'md' => 3])
                        ->schema([
                            TextInput::make('contact_email')
                                ->label('E-mailadres')
                                ->email()
                                ->maxLength(255),
                            TextInput::make('contact_phone')
                                ->label('Telefoonnummer')
                                ->tel()
                                ->maxLength(64),
                            TextInput::make('contact_address')
                                ->label('Adres')
                                ->maxLength(255),
                            TextInput::make('submit_label')
                                ->label('Knoptekst op deze pagina (optioneel)')
                                ->helperText('Leeg = de knoptekst van het formulier.')
                                ->maxLength(40),
                            TextInput::make('call_phone')
                                ->label('Telefoonnummer naast de knop (optioneel)')
                                ->tel()
                                ->maxLength(64),
                            TextInput::make('call_label')
                                ->label('Tekst bij dat nummer')
                                ->placeholder('Liever eerst even bellen?')
                                ->maxLength(60),
                        ]),
                ]);

                return self::formTypeAndLayoutSideBySide($fields);
            })
            // Video naast de tekst (YouTube/Vimeo of mp4), in de plaats van de
            // afbeelding. Enkel bij "Beeld naast de tekst"; leeg = de afbeelding.
            ->extend('hero', function (array $fields): array {
                $fields[] = TextInput::make('video_url')
                    ->label('Video naast de tekst (optioneel)')
                    ->helperText('YouTube-, Vimeo- of mp4-link. Toont de video in plaats van de afbeelding, enkel bij "Beeld naast de tekst". De afbeelding blijft de terugval en de SEO-afbeelding.')
                    ->url()
                    ->maxLength(255);
                $fields[] = TextInput::make('cta_note')
                    ->label('Tekst onder de knoppen (optioneel)')
                    ->helperText('Bv. de prijs, kort en op één regel.')
                    ->maxLength(160);
                // Licht design: tweede deel van de titel in paars, vertrouwensregel
                // (foto + Google-score) onder de knoppen en een kaartje op het beeld.
                $fields[] = TextInput::make('heading_accent')
                    ->label('Tweede deel van de titel, in paars (optioneel)')
                    ->maxLength(160);
                $fields[] = Section::make('Vertrouwensregel onder de knoppen (optioneel)')
                    ->collapsed()
                    ->schema([
                        MediaPickerField::make('trust_image', 'Foto', false),
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('trust_score')->label('Google-score')->placeholder('4,9')->maxLength(8),
                            TextInput::make('trust_count')->label('Aantal reviews')->placeholder('32')->maxLength(8),
                        ]),
                        TextInput::make('trust_name')->label('Naam (vet)')->maxLength(80),
                        TextInput::make('trust_text')->label('Tekst')->maxLength(160),
                    ]);
                $fields[] = Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextInput::make('badge_title')->label('Kaartje op het beeld: titel (optioneel)')->maxLength(60),
                    TextInput::make('badge_text')->label('Kaartje op het beeld: tekst')->maxLength(100),
                ]);

                return $fields;
            })
            // Knoppen en een slottekst onder de kaarten (bv. extra uitleg bij de prijzen en de knop naar de agenda).
            ->extend('cards', function (array $fields): array {
                $fields[] = RichText::make('footer')
                    ->label('Tekst onder de kaarten (optioneel)')
                    ->toolbarButtons([
                        ['bold', 'italic', 'link'],
                        ['bulletList'],
                        ['undo', 'redo'],
                    ]);
                $fields[] = CtaLinkSchema::repeater('ctas', 'Knoppen onder de kaarten');
                $fields[] = Toggle::make('zoom')
                    ->label('Afbeelding vergroten bij een klik')
                    ->helperText('Een klik of tik opent de afbeelding groot.');

                return $fields;
            })
            // Optionele afbeelding in de call-to-action: tekst links, beeld rechts.
            // Leeg = het blok blijft gecentreerd zoals voorheen.
            ->extend('cta', function (array $fields): array {
                $fields[] = MediaPickerField::make('image.src', 'Afbeelding (optioneel)', required: false);
                $fields[] = TextInput::make('image.alt')
                    ->label('Afbeelding: alt-tekst')
                    ->maxLength(255);
                // Korte regel onder de knoppen met een link naar een pagina. De regel verschijnt
                // pas zodra die pagina gepubliceerd is, dus een concept-pagina geeft geen dode link.
                $fields[] = Repeater::make('extra_lines')
                    ->label('Extra regel met link (optioneel)')
                    ->helperText('Bv. "Liever zelf leren? Bekijk onze AI-coaching." Verschijnt pas als de pagina gepubliceerd is.')
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('text')->label('Tekst voor de link')->maxLength(120),
                            TextInput::make('label')->label('Linktekst')->required()->maxLength(120),
                        ]),
                        PageLinkField::make(),
                    ])
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                    ->maxItems(1)
                    ->defaultItems(0)
                    ->collapsible()
                    ->collapsed();

                return $fields;
            })
            // Reviews klaarzetten zonder ze te tonen, bv. voorbeeldgetuigenissen
            // tot er echte zijn. pages/show slaat een verborgen blok over.
            ->extend('reviews', function (array $fields): array {
                $fields[] = Toggle::make('hidden')
                    ->label('Verbergen op de site')
                    ->helperText('Het blok blijft bewaard maar verschijnt niet op de pagina.');

                return $fields;
            });

        // Op elk bloktype: twee blokken die op dezelfde plek afwisselen, met twee
        // knoppen erboven (App\Support\SectionSwap). Bv. startformulier en agenda.
        foreach (Core::blocks()->types() as $type) {
            Core::blocks()->extend($type, fn (array $fields): array => [...$fields, self::sectionSwapFields()]);
        }
    }

    /**
     * Formulierblok: "Formulier" en "Layout (op brede schermen)" naast elkaar. In de core
     * staan ze elk in een eigen raster (naast "Telefoonnummer verplicht"); hier zetten we
     * de twee keuzes samen en de schakelaar eronder. Vindt het die velden niet (andere
     * core-versie), dan blijft alles zoals het was.
     *
     * @param  array<int, mixed>  $fields
     * @return array<int, mixed>
     */
    protected static function formTypeAndLayoutSideBySide(array $fields): array
    {
        $children = fn (mixed $c): array => $c instanceof Grid && is_array($c->getDefaultChildComponents()) ? $c->getDefaultChildComponents() : [];
        $named = fn (array $list, string $name): ?object => collect($list)->first(fn ($f) => is_object($f) && method_exists($f, 'getName') && $f->getName() === $name);

        $typeIndex = $layoutIndex = null;
        foreach ($fields as $i => $field) {
            if ($named($children($field), 'form_type')) {
                $typeIndex = $i;
            }
            if ($named($children($field), 'form_layout')) {
                $layoutIndex = $i;
            }
        }

        if ($typeIndex === null || $layoutIndex === null || $typeIndex === $layoutIndex) {
            return $fields;
        }

        $typeChildren = $children($fields[$typeIndex]);
        $type = $named($typeChildren, 'form_type');
        $layout = $named($children($fields[$layoutIndex]), 'form_layout');
        $rest = array_values(array_filter($typeChildren, fn ($f) => $f !== $type));

        $fields[$typeIndex] = Grid::make(['default' => 1, 'md' => 2])->schema([$type, $layout]);
        $fields[$layoutIndex] = $rest ? Grid::make(['default' => 1, 'md' => 2])->schema($rest) : null;

        return array_values(array_filter($fields));
    }

    /**
     * Velden "Wisselen met een ander blok". Het andere blok moet een anker hebben en
     * direct voor of na dit blok staan; anders gebeurt er niets (geen verborgen inhoud).
     */
    protected static function sectionSwapFields(): Section
    {
        return Section::make('Wisselen met een ander blok')
            ->description('Twee blokken op dezelfde plek, met twee knoppen erboven om te wisselen. Geef beide blokken een anker-ID en zet ze direct onder elkaar.')
            ->collapsible()
            ->collapsed()
            ->schema([
                Grid::make(['default' => 1, 'md' => 2])
                    ->schema([
                        TextInput::make('swap_with')
                            ->label('Wisselen met (anker-ID van het andere blok)')
                            ->placeholder('bv. afspraak')
                            ->maxLength(64)
                            ->regex('/^[a-z0-9\-]*$/i')
                            ->validationMessages(['regex' => 'Enkel letters, cijfers en streepjes.']),
                        TextInput::make('swap_label')
                            ->label('Knoptekst voor dit blok')
                            ->placeholder('bv. Ik wil starten')
                            ->helperText('Leeg = de titel van het blok.')
                            ->maxLength(60),
                    ]),
                Toggle::make('swap_hidden')
                    ->label('Eerst verborgen')
                    ->helperText('Aan = dit blok verschijnt pas na een klik op zijn knop.'),
            ]);
    }

    /**
     * Landingspagina's hebben één doel: de chatwidget (webgoeroe/chat) hoort er
     * niet op, de gewone pagina's houden hem.
     */
    protected function hideChatWidgetOnLandingPages(): void
    {
        if (! class_exists(WidgetVisibility::class)) {
            return;
        }

        WidgetVisibility::hideWhen(function (Request $request): bool {
            // Landingspagina = het vinkje `is_landing` van de core (Page::isLanding()).
            return Page::query()
                ->where('is_landing', true)
                ->where('slug', trim($request->path(), '/'))
                ->exists();
        });
    }
}
