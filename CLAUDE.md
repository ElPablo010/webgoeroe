# Webgoeroe — project CLAUDE.md

Website van De Webgoeroe (webbureau). Opgebouwd met de `new-website`-skill als
backend-fundering; publieke styling volgt via de `design-website`-skill.

---

## Project-keuzes

| Vraag | Keuze |
|-------|-------|
| Admin-UI taal | **Nederlands** |
| Meertalige publieke site | **Nee** — enkel locale `nl` |
| Domeinen in scope | **Webgoeroe / webbureau** (diensten, portfolio, blog, contact) |
| Klant-accounts | **Nee** — Filament is het enige login-systeem |
| Productie-database | **MySQL** (lokaal via Herd op `127.0.0.1`, user `root`, geen wachtwoord) |
| Hosting / deploy | **Combell shared hosting** (gebruik `deploy-combell`-skill bij go-live) |
| Primaire merkkleur | **#7C3AED** (paars) |
| Lettertype | **Inter** (via `@fontsource-variable/inter`) |

---

## Stack

- Laravel 13 + PHP 8.3
- Filament v5 (admin op `/admin`)
- Livewire 4 + Blade + Alpine.js (publieke frontend)
- Tailwind CSS v4 (via Vite)
- Pest (tests)
- MySQL (lokaal + productie)

---

## Welk AI-model waarvoor

Het model staat in [`config/services.php`](config/services.php) onder
`services.anthropic.models`, **nooit hardcoded in een service**. Eén sleutel per
soort klus, niet per klasse:

| Sleutel | Waarvoor | Nu |
|---------|----------|-----|
| `reasoning` | SEO-advies, verbeteracties, landingspagina's uitschrijven | `claude-sonnet-5` |

Te overschrijven met `ANTHROPIC_MODEL_REASONING` in `.env`, zodat je op één
project kunt afwijken zonder code te wijzigen.

**Waarom niet in de klasse:** hardcode je het model waar je het gebruikt, dan
draaien er na drie features drie verschillende modellen zonder dat iemand dat
besloot — het model dat er bij het schrijven toevallig stond, blijft jaren
staan. Dat gebeurde in de andere projecten: de vertaallaag daar defaultte naar
het duurste model dat er is, voor het omzetten van korte UI-teksten.

Een project mét vertaallaag zet er een tweede sleutel bij (`bulk`) voor het
sleurwerk — honderden korte strings, waar niets te bedenken valt en een klein
model volstaat. Deze site is eentalig, dus die sleutel staat er bewust niet:
geen dode config.

---

## Lokale development

```bash
# Server starten
php artisan serve

# Assets (watch mode)
npm run dev

# Tests
./vendor/bin/pest

# Admin
http://localhost:8000/admin
# login: pieter@dewebgoeroe.be / password (wijzigen na go-live)
```

---

## Deploy — live op Combell

De site staat op **https://dewebgoeroe.be** (Combell shared hosting, pakket LinExpress
dewebgoeroe.be). Zelfde opzet als de andere websiteprojecten (skill `deploy-combell`).

| | |
|---|---|
| SSH | `ssh dewebgoeroebe@ssh.dewebgoeroe.be` (key-auth) |
| App-map | `~/webgoeroe` (buiten de docroot) |
| Docroot | `~/www` — echte map met symlinks, elke deploy opnieuw opgebouwd |
| Branch op de server | `master` (`git pull --ff-only`) |
| PHP | 8.3 |
| Hoofd-URL | `APP_URL=https://dewebgoeroe.be` |
| Mail / wachtrij | `MAIL_MAILER=smtp`, `QUEUE_CONNECTION=database`, `LOG_LEVEL=error` |

**Elke volgende deploy** ("klaar en deploy") — eerst naar `master` pushen, dan:

```bash
ssh dewebgoeroebe@ssh.dewebgoeroe.be 'bash ~/deploy.sh'
```

`~/deploy.sh` staat enkel op de server (niet in git): pull → `composer install --no-dev`
→ `npm ci && npm run build` → `~/www` opnieuw opbouwen → `optimize:clear`, `migrate --force`,
`optimize` → rechten (`chmod 600` op de Passport-sleutels). Controleer dat het eindigt met
"✅ Deploy klaar." en dat de site daarna nog werkt. Content (pagina's, instellingen, media)
reist niet mee met een deploy: zie "Database & media" hierboven. `.env` staat enkel op de server.
Uitzondering: een **content-migratie** (zoals `create_ai_coaching_page`) draait wel mee via
`migrate --force`, en maakt dan live de pagina aan.

---

## Site-basis — package webgoeroe/core

De basis (modellen, page-builder en core-blokken, media, menu's, redirects,
header/footer/algemene instellingen, inzendingen, sitemap/robots/llms,
catch-all, contactformulier, admin-chrome) komt uit **`webgoeroe/core`** (code
in `Internal OS/Modules/repo/core`, zie de README daar). Pas die nooit hier
aan: een verbetering of fix gaat in de package, met een nieuwe versie.
Hier blijft wat eigen is aan deze site:

- **Design**: layout, header, footer, meta, cookiebanner, de contactformulier-view
  en álle sectieviews in `resources/views` (die gaan voor op de standaardviews
  van de core), plus `sitemap.blade.php` (zonder xhtml-namespace). De
  "Bekijk website"-knop in de admin is de WebGoeroe-variant:
  `resources/views/vendor/core/filament/admin/view-site.blade.php`.
- **Modellen** in `app/Models` zijn dunne subklassen (`Page extends
  Webgoeroe\Core\Models\Page`); `FormSubmission::TYPE_LABELS` staat hier.
  `Post` en `CaseStudy` zijn van deze site.
- **`config/core.php`**: achtergronden (donker standaard; alles behalve wit is
  donker), geen host-redirect, blokopties (klantreis op cards en
  probleemherkenning, reviews zonder kolommen/intro, cards zonder badge,
  tekst-en-media zonder beeldvorm, editor met tabellen op het tekstblok),
  favicon op de Header-pagina, geen LinkedIn in de footer, pixelbudget 12 MP.
- **`AppServiceProvider`**: de eigen blokken `calculator` (gemiste oproepen),
  `conversion_calculator` (website-conversie, sectorkeuze + `?sector=` uit de URL),
  `case_results`, de contactvelden (e-mail/telefoon/adres) op het form-blok, de
  sectie "Landingspagina's" op Instellingen → Algemeen (`Core::generalSettings()`;
  landingspagina's = zonder menu en footer, via `App\Support\LandingPages` in de layout),
  op de paginatabel een kolom "Landingspagina" en een filter "Type" (`Core::pageTable()`,
  `registerPageTable()`). Blog en cases (met hun SEO): zie "Blog, cases en de
  CTA-banner (modules)".
- Blog en cases (resources, controllers, MCP-server, `MediaPath`, `MediaUrl`)
  zijn volledig van deze site.
- De standaardtests van de core draaien mee (`tests/Pest.php`, `phpunit.xml`).

- **Eén hoofd-URL** (core 0.5, `RedirectToCanonicalUrl`, globaal): hoofdhost =
  host van `APP_URL` (`dewebgoeroe.be`). `www.dewebgoeroe.be`, `/index.php(/…)` en een slash achteraan
  gaan in één 301 naar de canonieke URL (ook `/admin`, 404's; enkel GET/HEAD; niet
  lokaal/in tests). Daarom géén www- of trailing-slash-regels in `public/.htaccess`
  en geen statische `public/robots.txt` (robots komt uit de core). http → https
  doet Combell zelf, vóór PHP.
  `/home` → `/` blijft een route in `routes/web.php` (op www: twee hops).

Composer: op branch `core-0.5` staat de core als path-repository (`../../Modules/repo/core`,
`@dev`, core v0.5.0 lokaal getagd). Vóór een deploy: core v0.5.0 pushen en de
VCS-repository `ElPablo010/core` met `^0.5` zetten.

## Nieuwe sectietype toevoegen

Drie plekken:

1. `resources/views/components/site/sections/<type-met-streepjes>.blade.php`
2. `app/Filament/Schemas/Sections/<Type>Fields.php` met `static make(): array`
   (bouwstenen zoals `HeadingFields`, `CtaLinkSchema`, `MediaPickerField` uit
   `Webgoeroe\Core\Filament\Schemas\…`)
3. `Core::blocks()->register('<type_snake_case>', '<Label>', <Type>Fields::class)`
   in `AppServiceProvider::registerBlocks()`. De builder toont de blokken
   alfabetisch op label.

### Bloknamen volgen de gedeelde core-standaard

Sinds 07/10/2026 (migratie `2026_10_07_120000_align_section_types_with_core`)
heten de blokken zoals in de andere sites, als voorbereiding op een gedeeld
`core`-package:

| Type | Was | Content-sleutels |
|------|-----|------------------|
| `text` (Tekst) | `rich_text` | eyebrow, heading, body |
| `reviews` (Reviews) | `testimonials` | items[]: highlight, quote, name, role, rating, image |
| `booking` (Agenda (boeking)) | `calendly` + `booking_hero` | layout (`section`/`hero`), provider, url, height, badge + benefits (enkel hero), button_label, privacy_note |
| `hero` | — | `height`: compact / medium / tall (was `size`: compact / default) |

Achtergrond-sleutels (`background`) zijn bewust níét hernoemd. Maak geen nieuwe
secties meer aan met de oude namen: er is geen view meer voor, dus de pagina
geeft een 500.

---

## Probleem en gevolg

Blok `problem_consequence`: grote rijen, om en om tekst en een getekend beeld, het probleem en in het rood het gevolg.
De beeldjes staan in `App\Support\ProblemVisual` (keuzes en standaardteksten) en `components/site/partials/problem-visual.blade.php`;
hun teksten zijn per kaart aan te passen (één per regel, `|` voor een uur of aantal). Nieuw beeldje = op beide plekken toevoegen.

---

## Blokken van de vakmannenpagina

Stijl in `resources/css/klantensysteem.css` (prefix `ks-`). Blokken: `problem_consequence` (rijen in het rood),
`outcomes` (wat verandert er + paars vlak), `customer_proof` (case met quote, enkel quotes waar de klant mee akkoord is) en
`system_parts` (rijen met stippellijntjes ertussen, optionele cirkel en slotzin `loop_text`; getekende voorbeelden in `partials/system-visual`, keuzes en onderschriften in `SystemPartsFields`),
`customer_story` (stappen met een uur naast één gsm die meeverandert, op gsm één stap tegelijk met balkjes, pijlen en vegen; schermen in `partials/story-screen`, keuzes in `CustomerStoryFields`).
Opties op bestaande blokken: `process_steps.layout = path`, `text_media.list_checks` (vinkjes), `zoom` op `text_media` en `cards` (klik opent de afbeelding groot, `resources/js/zoom.js`), `packages.cta_position = below`, en op `form` een eigen knoptekst
(`submit_label`) en belregel (`call_phone`, `call_label`), gelezen via `App\Support\FormBlockTexts`. Tests: `VakmannenPageTest`.

---

## Lekkencheck

Het blok **Lekkencheck** (`lead_check`) zat tot core 0.27 in de core; sinds core
0.28 staat het in deze site (enkel De WebGoeroe gebruikt het). Registratie in
`AppServiceProvider::registerLeadChecks()` (blok, GHL per vraag, aanvraagtype,
veldlabels, Livewire `lead-check`, haakjes voor herkomst en het Meta-serverevent
"Lead"). Code: `App\Support\LeadCheck`, `App\Livewire\LeadCheckForm`,
`App\Filament\Schemas\Sections\LeadCheckFields`, views
`components/site/sections/lead-check.blade.php` en `livewire/lead-check.blade.php`.
Werking en campagnes: `wiki/lekkencheck-werking.md` en `wiki/lekkencheck.md` van het project.

---

## Bestellen en betalen (maandpakket)

Blok **Bestellen en betalen** (`package_order`): één maandpakket met een optionele uitbreiding, meteen online
betaald. Code: `App\Support\PackageOrder` (prijs, bedrijf, betaling, na de betaling), `App\Livewire\PackageOrderForm`,
`PackageOrderFields`, views `components/site/sections/package-order.blade.php` en `livewire/package-order.blade.php`.

- **Prijs** komt altijd uit het blok op de server. Houd ze gelijk met de pakketkaarten (`packages`) op de pagina.
- **Betalen** = een abonnement van de core (`method: auto`, `start_mode: manual`) met een eerste betaling als mandaat.
  De maand begint bij de betaling, niet bij de oplevering. Nodig: modules Betalingen en Abonnementen en Mollie of
  Stripe; anders komt de bestelling binnen als aanvraag en wordt er niets aangerekend.
- **Na de betaling** (`PaymentPaid`): aanvraag op gewonnen (Meta Purchase), mail naar klant en eigenaar. De factuur
  maakt de core. Opnieuw bestellen zonder te betalen hergebruikt hetzelfde abonnement en dezelfde betaalpagina.
- **Afspraken** (`App\Support\PackageBooking`): `onboarding_type` = agenda meteen na de betaling, gegevens ingevuld, link ook in de
  mail. `talk_type` = gesprek vooraf voor wie twijfelt, in hetzelfde blok; de tweede knop onder de pakketten (`talk_label`) opent
  het met het browserevent `package-talk`. Enkel gratis soorten uit Agenda → Instellingen.
- **Kaarten koppelen**: `choose_field: package_order` op het blok Pakketten en anker `aanvraag` op dit blok; een kaart
  met een andere naam dan het pakket vinkt de uitbreiding aan.
- Tests: `tests/Feature/PackageOrderTest.php`.

---

## Blog, cases en de CTA-banner (modules)

Blog en cases komen sinds november 2026 uit de modules **`webgoeroe/blog`** en
**`webgoeroe/cases`** (`Modules/repo/blog`, `Modules/repo/cases`): model,
admin (Website → Blog/Cases), routes (`/blog`, `/cases`), SEO (sitemap, llms.txt,
`Seo::fromPost()`/`fromCaseStudy()`) en het blok `cases_grid`. Deze site houdt:

- de config (`config/blog.php`, `config/cases.php`: model = `App\Models\Post`
  en `App\Models\CaseStudy`, dunne subklassen voor MCP en seeders);
- het ontwerp: `resources/views/vendor/blog`, `resources/views/vendor/cases`,
  `components/site/sections/cases-grid.blade.php` en de banner in
  `resources/views/vendor/core/components/cta-banner.blade.php`;
- de MCP-server (blog + cases) in `app/Mcp`.

De **CTA-banner** onder elk artikel en elke case (titel, tekst, primaire en
secundaire knop) stel je in op **Instellingen → Blog** en **Instellingen →
Cases** (instellingen `blog_cta`, `cases_cta`; bouwblok `CtaBanner` uit de core).
Een case kan titel, tekst en eigen knoppen overschrijven (tab Inhoud → Call to
action; `content.cta`), bv. de offerte als primaire knop bij een websitecase.
Leeg = de instelling. De vroegere sectie op Instellingen → Algemeen (`SiteCta`,
sleutel `cta`) is weg; de migratie `move_cta_to_blog_and_cases_modules` zette
haar inhoud over. Wijzig de CTA-tekst dus niet in de views.

---

## Database & media: lokaal werken, dan naar live pushen

Een deploy (`deploy.sh`) synct **enkel code** via git. Content (pagina's, secties,
posts, cases, menu's, instellingen, redirects, media) leeft in de database en in
`storage/app/public`, en die twee omgevingen lopen dus uit elkaar zodra je ergens
iets bewerkt. Twee scripts houden ze gelijk:

| Richting | Commando | Wat |
|----------|----------|-----|
| live → lokaal | `scripts/db-pull.sh` | **Volledige** live-DB vervangt de lokale (lokale backup eerst in `storage/db-backups/`), media erbij gehaald. |
| lokaal → live | `scripts/db-push.sh` | Enkel de **content-tabellen** (`PUSH_TABLES` in `scripts/db-common.sh`) vervangen op live; volledige live-backup eerst op de server in `~/db-backups/`. Vraagt om `LIVE` te typen. |

Werkwijze voor een reeks content-aanpassingen:

1. `scripts/db-pull.sh` — vertrek van de actuele live-inhoud.
2. **Bevries live-bewerkingen**: niets meer aanpassen in de live admin of via de
   MCP-connector (die wijst naar `dewebgoeroe.be`) tot de push gebeurd is. Wat
   live tussendoor verandert in de content-tabellen wordt bij de push overschreven.
3. Werk lokaal (admin op `webgoeroe.test/admin`).
4. `scripts/db-push.sh` — en daarna eventueel "klaar en deploy" als er ook code wijzigde.

Nooit meegepusht (live is daarvoor de bron): `form_submissions`, `leads`, `gsc_*`, alle `seo_*`-tabellen,
`users`, `oauth_*`, `personal_access_tokens`, `sessions`, `cache*`, `jobs*`, `migrations`.
Media-sync voegt toe en overschrijft, maar **verwijdert nooit** (in beide richtingen).
`--no-media` slaat de mediastap over.

## Deploy — live op Combell

De site staat op **https://dewebgoeroe.be** (Combell shared hosting, pakket LinExpress
dewebgoeroe.be). Zelfde opzet als de andere websiteprojecten (skill `deploy-combell`).

| | |
|---|---|
| SSH | `ssh dewebgoeroebe@ssh.dewebgoeroe.be` (key-auth) |
| App-map | `~/webgoeroe` (buiten de docroot) |
| Docroot | `~/www` — echte map met symlinks, elke deploy opnieuw opgebouwd |
| Branch op de server | `master` (`git pull --ff-only`) |
| PHP | 8.3 |
| Hoofd-URL | `APP_URL=https://dewebgoeroe.be` |
| Mail / wachtrij | `MAIL_MAILER=smtp`, `QUEUE_CONNECTION=database`, `LOG_LEVEL=error` |

**Elke volgende deploy** ("klaar en deploy") — eerst naar `master` pushen, dan:

```bash
ssh dewebgoeroebe@ssh.dewebgoeroe.be 'bash ~/deploy.sh'
```

`~/deploy.sh` staat enkel op de server (niet in git): pull → `composer install --no-dev`
→ `npm ci && npm run build` → `~/www` opnieuw opbouwen → `optimize:clear`, `migrate --force`,
`optimize` → rechten (`chmod 600` op de Passport-sleutels). Controleer dat het eindigt met
"✅ Deploy klaar." en dat de site daarna nog werkt. Content (pagina's, instellingen, media)
reist niet mee met een deploy: zie "Database & media" hierboven. `.env` staat enkel op de server.

**Voor de deploy van betaalde afspraken (AI-coaching)**, eenmalig:
- `composer.json` staat op core `^0.32.2`; de VCS-repository `ElPablo010/core` moet die tag hebben
  (staat gepusht) en de server moet erbij kunnen (deploy-key/GitHub-token zoals voor de andere modules).
- Betalen en de bevestigingsmails lopen via de scheduler (`schedule:run` elke minuut: draait
  `queue:work --stop-when-empty` en `core:agenda-expire`). Nagekeken op 20/11/2026: de
  `~/.crontab` op de server heeft er geen regel voor, maar `schedule:list` toont de geplande taken
  en de `jobs`-tabel is leeg (0 wachtende, 0 mislukte), dus de cron staat waarschijnlijk in het
  Combell-paneel. Controleer bij de eerste echte betaling dat de bevestigingsmail binnenkomt; zo niet,
  zet `* * * * * php ~/webgoeroe/artisan schedule:run >> /dev/null 2>&1` in `~/.crontab`.
- De Mollie-sleutel zet je in de live admin (Instellingen → Betalingen), de beschikbare uren
  bij Instellingen → Agenda; nooit in `.env`.

---

## Admin-chrome (zijbalk en topbalk)

De chrome komt uit `CorePlugin` (webgoeroe/core); `AdminPanelProvider` regelt
de groepsvolgorde, de kleur en de favicon (`SiteHeader::favicon()`):

- **Groepsvolgorde ligt vast**: `navigationGroups(['Website', 'Groei',
  'Instellingen'])`. Zonder die regel sorteert Filament op de volgorde waarin hij
  pagina's ontdekt, en wandelt Instellingen naar boven zodra er een pagina
  bijkomt. Instellingen hoort onderaan — dat open je zelden.
- **Uitlogknop onderaan de zijbalk** (core, render hook `SIDEBAR_NAV_END`).
  Uitloggen zat al in het accountmenu rechtsboven, maar dat moet je eerst
  openklappen.
- **Oogje naar de site** (core, `USER_MENU_BEFORE`), in de WebGoeroe-variant:
  `resources/views/vendor/core/filament/admin/view-site.blade.php`.

Vastgelegd in `tests/Feature/AdminSidebarTest.php`, dat óók de volgorde in de
gerenderde HTML controleert. Let op bij het schrijven van zo'n test: "Uitloggen"
staat twee keer op de pagina, want het accountmenu heeft het ook. De zijbalk-knop
is de láátste.

## Meta-pixel en serverevents (advertentiemeting)

Sinds 26/11/2026 komt dit uit de **Meta Conversions API van de core** (0.54, `docs/meta-conversions.md` daar);
de eigen `ConversionsApi`-service, de `->booked(...)`-haak en het eigen pixel-component zijn weg.

- **Aan/uit**: `.env` `CORE_META_CAPI=true` + `META_PIXEL_ID` (dataset "De WebGoeroe", 24465117833184736) + `META_CAPI_TOKEN`
  (Events Manager → dataset → Instellingen → Conversions API); `META_TEST_EVENT_CODE` enkel tijdens het testen.
  Standaard uit: zonder `CORE_META_CAPI=true` laadt er geen pixel en gaat er niets naar Meta.
- **Pixel**: `<x-core::meta-pixel />` in `<head>` van de layout (pas na marketingtoestemming). Zet `window.wgTracking`.
  Daarna `<x-site.tracking-attribution />`: voegt de herkomst uit de URL (utm_* + sector) toe aan `payload()`.
- **Events**: `Lead` (contactformulier en omzetcheck via `ConversionsApi::recordSubmission` in
  [`OmzetcheckController`](app/Http/Controllers/OmzetcheckController.php); Lekkencheck via de `->submitted(...)`-haak in
  `registerLeadChecks()`), `Schedule` (boeking, door de core zelf), `QualifiedLead` en `Purchase` (kwaliteit/status van een aanvraag, core). Via de wachtrij.
- **Herkomst** ([`AdAttribution`](app/Support/AdAttribution.php)): UTM + sector worden altijd bewaard in de inzending (`data.attribution`)
  en, met `GHL_FIELD_ATTRIBUTION`, als "bron | campagne | advertentie | sector" op het GHL-contact. Ads linken met
  `?sector=<sleutel>&utm_source=meta&utm_campaign=…&utm_content=<adnaam>`.
- Tests: `tests/Feature/MetaTrackingTest.php`. Live aanzetten = env invullen + deploy; daarna controleren in Events Manager → Test events.

## Omzetcheck-gate (website-conversiecalculator)

Het blok `conversion_calculator` vraagt eerst voornaam + e-mail (+ verplicht gsm, veld `phone`, sinds 28/11/2026: om te bellen en voor de WhatsApp-opvolging in Make) vóór het resultaat
(schakelaar "require_contact" in de blokvelden, standaard aan). Flow:
`POST /omzetcheck` ([`OmzetcheckController`](app/Http/Controllers/OmzetcheckController.php))
rekent het resultaat server-side opnieuw uit (zelfde formule als de Alpine-code in
`conversion-calculator.blade.php`; houd ze gelijk), bewaart een `FormSubmission`
van type `omzetcheck` (telt automatisch als lead, met de velden `amount` ("€ 72.000"),
`extra_leads` ("2,5"), `sector` en `herkomst`). Naar GoHighLevel gaat ze via de
**GHL-koppeling van de core** (Instellingen → Modules: "Koppeling GoHighLevel";
Instellingen → Integraties: per formuliertype aan/uit en velden; tags, bron en deal
per blok, onderaan het calculatorblok → GoHighLevel, core 0.15.7), net als
`speed_to_lead_start`. Het blok gaat mee als `section` in de POST (`page_section_id`). De core zet eerst het contact met de velden en daarna pas de tags
`campagne-websites` en `omzetcheck-ingevuld` (die laatste start de GHL-workflow
"Omzetcheck ingevuld"; zo kent mail 1 het bedrag al). De beginstand komt uit de migratie
`2026_11_05_090000_ghl_via_core_koppeling`. Faalt GHL voor een type zonder opvolging op
de site, dan mailt de core zelf de eigenaar; de fout staat bij de aanvraag (knop "Opnieuw").
GHL-fouten blokkeren de
bezoeker nooit. Sleutel: Instellingen → Integraties, anders `.env` `GHL_API_TOKEN` en
`GHL_LOCATION_ID`; de eigen kalender (core) en de offerte-webhooks (`OpportunityStage`)
gebruiken dezelfde sleutel via de core-`Client`.
De vraag is "Van 10 aanvragen, hoeveel worden er klant?" (`won`, 0-10, vooraf het sectorgemiddelde:
`close_rate` / 10, afgerond). `close` blijft het percentage (`won` x 10). Bij 0 aanvragen of `won` = 0
rekenen browser en server met het sectorgemiddelde uit het blok (bewaard als `sector_average_used`,
x op 10); terugval 3 op 10. Een oude open pagina stuurt nog `close` en rekent zoals voorheen.
De route is zonder CSRF (publieke leadvorm, pagina kan gecachet zijn; uitsluiten via
`withoutMiddleware(PreventRequestForgery::class)`, niet `ValidateCsrfToken`: in Laravel 13 gaf dat live
een 419 terwijl de tests slaagden): honeypot
`website` + throttle. `bootstrap/app.php` rendert JSON-fouten voor `/omzetcheck`,
anders wordt een validatiefout een redirect (de gate zou dan ten onrechte openen).
Een tweede inzending met hetzelfde e-mailadres zet de tag niet opnieuw, dus de
workflow start dan niet nog eens. Tests: `tests/Feature/OmzetcheckGateTest.php`.

## Eigen kalender (boeking-blok, GoHighLevel)

De logica zit sinds core 0.14.2 in **webgoeroe/core** (zie `docs/werking.md` daar):
aanbieder GoHighLevel verschijnt in het boeking-blok zodra "Koppeling GoHighLevel" aanstaat,
met weergave `iframe`, `popup` of `own` (eigen kalender), de formuliervelden per sectie
(`content.form_fields`, elk met een GHL-`target`), afspraaktitel en inleiding. Routes
`booking.slots` en `booking.store`, `BookingController`, `CalendarBooking`, `ContactFields`
en `BookingForm` zijn van de core.

Hier blijft enkel wat eigen is aan deze site:
- **Opmaak**: [`booking.blade.php`](resources/views/components/site/sections/booking.blade.php)
  (iframe, pop-up, voorinvullen vanuit de omzetcheck) en
  [`booking-own.blade.php`](resources/views/components/site/sections/booking-own.blade.php)
  (maandkalender in de huisstijl, `window.wgTracking` voor de pixel).
- **`AppServiceProvider::registerBookings()`** (`Core::bookings()`): trackingregels, herkomst
  (`attribution` + `herkomst`) in de inzending en (Schedule stuurt de core zelf).
- Inleiding in de uitnodiging: per sectie, anders `services.gohighlevel.booking.description`.

De boeking maakt zelf contact en afspraak in GHL en bewaart het contact bij de aanvraag
(`ghl_contact_id`) en het blok (`page_section_id`). Op Integraties staat type "Boeking"
aan met enkel `herkomst` → het GHL-veld "Herkomst advertentie"; tags, bron en deal stel je
per agenda in, onderaan het boeking-blok → GoHighLevel (core 0.15.7). Een bestaande open deal
van het contact schuift door naar die stap. Token-scopes: `calendars.readonly`,
`calendars/events.write`, `locations/customFields.readonly` + `.write`. Op Combell staat
`LOG_LEVEL=error`, dus GHL-fouten loggen als error.
Tests: `tests/Feature/OwnBookingTest.php` (en `CoreBookingTest` in de core).

## AI-coaching (/ai-coaching)

Pagina in de ik-vorm (bewuste uitzondering), gebouwd met de migratie
`create_ai_coaching_page` en enkel bestaande blokken. Eigen aan deze site:

- **Agenda** = eigen agenda van de core (`provider: agenda`) met twee **betaalde** soorten afspraak
  (`startsessie` 120 min € 250, `vervolguur` 60 min € 75, excl. btw, 21% btw). Eén boeking-blok met
  `agenda_types` (de bezoeker kiest, startsessie voorgeselecteerd) en betaalt via Mollie (core 0.32,
  module Betalingen). De migraties `create_ai_coaching_page` en `ai_coaching_paid_sessions` zetten
  module, soorten, prijzen en publicatie; de beschikbare uren en de Mollie-sleutel (Instellingen →
  Betalingen, nooit `.env`) stelt Pieter in de admin in. De sitevariant `booking.blade.php` heeft
  daarvoor een `agenda`-tak.
- **Extra velden** (`AppServiceProvider::registerBlocks()`): hero `cta_note`, cards
  `footer` + `ctas`, booking `after_text`, cta `extra_lines` (regel met pagina-link die pas
  verschijnt als die pagina gepubliceerd is).
- **Concept = onzichtbaar**: de pagina is gepubliceerd; de header verbergt menu-items naar een concept-pagina.
- **Schema**: `App\Support\AiCoaching` voegt de Service met twee Offers toe (FAQPage en
  BreadcrumbList komen uit de core). Prijzen staan ook in de prijskaarten: wijzig beide.
- Tests: `tests/Feature/AiCoachingPageTest.php`.

## Wisselen met een ander blok

Elk bloktype heeft onderaan "Wisselen met een ander blok" (`swap_with`, `swap_label`,
`swap_hidden`, toegevoegd in `AppServiceProvider::sectionSwapFields()`). Twee blokken
met een anker die direct onder elkaar staan en naar elkaar verwijzen, worden in
`pages/show.blade.php` één groep met twee knoppen erboven; er is altijd één blok
zichtbaar (Alpine, `#anker` in de URL opent het juiste). Logica in
[`SectionSwap`](app/Support/SectionSwap.php): een onbekend anker of blokken die niet
naast elkaar staan vormen geen paar, er verdwijnt dus nooit inhoud.
Voorbeeld: startformulier + agenda op `/speed-to-lead-elektriciens`.
Tests: `tests/Feature/SectionSwapTest.php`. Nieuwe Tailwind-klassen in een
nieuwe view: lokaal `npm run build` (en `public/hot` weg als er geen Vite draait).
Tests: `tests/Feature/OwnBookingTest.php`.

---

## Harde regels (overerfd van new-website-skill)

- **Media-velden**: altijd `MediaPickerField`, nooit kaal URL-veld.
- **Tabel-rij-acties**: icon-only (`->button()->hiddenLabel()->tooltip(...)`).
- **Titelkolom**: via `Webgoeroe\Core\Filament\Tables\Columns\TitleColumn::make(<Resource>::class)`
  — klikbaar naar het bewerkscherm, met `wrap()` + een inline `max-width` zodat
  één lange titel de volgende kolommen niet wegduwt. Chain er gerust extra's
  achteraan (bv. het homepage-icoontje in `PagesTable`).
- **Geen kolom voor een vlag die maar op één rij staat** (bv. `is_homepage`):
  hang de markering als icoon aan de titelkolom, en geen filter erop.
- **Dropdowns**: alfabetisch ordenen.
- **Buttons**: `cursor-pointer` (+ `disabled:cursor-not-allowed`).
- **Elk conversiepunt is een lead** (Groei-meetlaag, zie hieronder). Formulieren
  lopen via `FormSubmission` en tellen automatisch (hook in het model). Bouw je
  een conversie die géén formulier is — boeking, betaling, aanmelding via een
  externe koppeling — dan roep je `Lead::record()` aan op het punt waar ze
  definitief wordt, bínnen de idempotency-guard als er een webhook in het spel is.
- Code/commits in het Engels; admin-UI + validatie in het Nederlands.

---

## Groei — SEO-module + leads-meetlaag

De sidebar-groep **Groei** (`/admin`) bundelt de SEO-module uit de
`seo-analytics`-skill (Overzicht, Verkeer, Keywords, Acties, SEO-instellingen)
én het **Leads**-scherm. Interne namen blijven `Seo*` / `seo_*`; enkel het
zichtbare label heet Groei — dat is wat we verkopen: verkeer → leads, aantoonbaar
sinds de livegang. Geïnstalleerd/bijgewerkt op 04/09/2026 naar de stand van de skill.

**Instelwerk en cijfers staan strikt gescheiden** (sinds 14/09/2026). Álles wat je
invult staat op **Groei → SEO-instellingen** (`SeoSettings`): de Google-koppeling
met client-ID/secret en omleidings-URI, de knoppen "Verbinden met Google",
"Andere site kiezen", "Andere property kiezen" en "Koppeling verbreken", het
GA4-meet-ID en property-ID, de DataForSEO-credentials, de GEO-prompts en de
rapport-ontvanger. De koppelknoppen hangen als `Section::headerActions()` aan de
sectie waar ze over gaan, niet als losse kopknoppen.

Het item heet bewust **"SEO-instellingen"** en niet "Instellingen": de sidebar
heeft al een gróep met die naam, en twee items "Instellingen" naast elkaar leest
als een fout. Het **Verkeer**-scherm houdt enkel de twee ververs-knoppen plus een
doorverwijzing; z'n lege toestanden linken naar `SeoSettings::getUrl()`. De
OAuth-callback keert ook daarheen terug.

- **Herkomst**: `CaptureFirstTouch` (web-groep, ná `HandleRedirects`) legt bij
  het eerste GET van een sessie kanaal, landingspagina, referrer en utm's vast
  (`App\Support\Attribution`, sessiekey `wg_first_touch`). Sessie-only, geen
  cookie, bots (UA-match) krijgen niets. Bewust geen GA4.
- **Leads**: `FormSubmission::booted()` schrijft bij élke inzending een `Lead`
  (type = formuliertype, morph naar de inzending). `Lead::record()` faalt nooit
  hard — een fout in de meting mag geen formulier blokkeren. Labels: eerst
  `Lead::TYPE_LABELS`, dan `FormSubmission::TYPE_LABELS` (`Lead::typeLabel()`).
- **Leads-scherm** (`SeoLeads`, `/admin/seo-leads`): kop-cijfers t.o.v. het
  maanddoel, leads per maand met doellijn en livegang-markering, verdeling per
  kanaal/type/landingspagina (90 d.), recentste 50, en de nulmeting-velden
  (`seo_live_since`, `seo_goal_leads_month`, `seo_leads_baseline` in
  `Setting`). Alle cijfers uit `App\Support\LeadStats` — de enige bron.
  Zonder `leads`-tabel toont het scherm een migratie-melding i.p.v. te crashen.
- **Verkeer** (`SearchConsole`, `/admin/search-console`): het **gemeten**
  verkeer uit twee bronnen, met de kerncijfers van allebei bóven een tabstrip
  en enkel de detailtabellen erachter. `$tab` is Livewire-state en `tables()`
  haalt enkel op wat het actieve tabblad toont.
  - Tabblad **Uit Google Zoeken** (Search Console, niet de DataForSEO-schatting):
    clicks, vertoningen, CTR en positie (28 d. t.o.v. 28 d. ervoor, gewogen op
    vertoningen), weekverloop met livegang-markering, top-zoektermen/-pagina's
    en "kansen" (≥ 20 vertoningen, positie 4-20). Property in `gsc_site_url`
    (na koppelen automatisch gekozen: domein-property > https > www). Sync:
    `seo:sync-search-console` dagelijks 6:00 (`GscCollector`: 16 maanden
    backfill bij de eerste run, daarna rollend 7-dagenvenster met upsert per dag).
  - Tabblad **Op de site** (Analytics): sessies, bezoekers, weergaven en
    betrokkenheid, de meest bekeken pagina's en de kanalen. Property-ID in
    `ga4_property_id` — het **getal**, niet het `G-XXXX` meet-ID uit de
    meetcode. Sync: `seo:sync-analytics` dagelijks 6:15 (`Ga4Collector`, zelfde
    rollende venster). Zie ook "Analytics op de site" hieronder.
- **Eén Google-koppeling voor beide** (`App\Services\Google\GoogleApiClient`).
  Het volledige inlogwerk — consent-URL, code inwisselen, access token halen en
  cachen, `invalid_grant` afvangen, JWT voor een service account, de HTTP-laag —
  staat in die basisklasse; `GoogleSearchConsoleService` en
  `GoogleAnalyticsService` vullen enkel `serviceAccountScope()`, `apiBase()` en
  `label()` in. Consent-flow via `SearchConsoleOAuthController`
  (`/admin/search-console/oauth/redirect|callback`, `auth` + panel-check, state
  in sessie); **die route- en klassenaam blijven bewust "gsc"** omdat de
  omleidings-URI zo in Google Cloud geregistreerd staat.
  - `CONSENT_SCOPES` vraagt beide rechten in één keer; Google's antwoord landt
    in `google_oauth_scopes`, zodat `hasGrantedScope()` weet of Analytics
    meekwam. Een koppeling van vóór deze uitbreiding heeft dat recht niet — het
    scherm toont dan "Analytics hangt er nog niet aan" en vraagt om opnieuw te
    verbinden. Een lege scope-lijst betekent "enkel Search Console".
  - Inloggegevens staan onder `google_*` (client-ID, secret, refresh token,
    service-account-JSON). Ze heetten vroeger `gsc_*`; de migratie
    `move_google_credentials_to_shared_keys` verplaatst ze en verwijdert de oude
    rijen, zodat er geen tweede kopie van een refresh token blijft staan.
  - Valkuilen: `access_type=offline` + `prompt=consent` zijn verplicht (anders
    geen refresh token), de OAuth-app moet in Google Cloud op "In productie"
    staan (anders vervalt het token na 7 dagen), en voor Analytics moeten daar
    ook de **Data API én de Admin API** aan staan. Bij `invalid_grant` wist de
    service het token zelf.
  - **Een ververs-knop die niets oplevert zegt nu waaróm.** `GoogleApiClient`
    houdt de laatste fout bij (`lastError()`, met Google's eigen
    `error.message` erin), de collectors geven die door als `error` in hun
    `sync()`-resultaat, en het Verkeer-scherm splitst dat in twee meldingen:
    "Google weigerde de opvraging" (+ de reden — instelfout, zelf oplossen) en
    "Nog geen cijfers bij Google" (koppeling werkt, gewoon wachten). Zelfde
    reden als de gescheiden bronnen hierboven: op gedeelde hosting sla je
    `storage/logs/laravel.log` niet even open. `php artisan seo:sync-analytics`
    / `seo:sync-search-console` drukken diezelfde reden af en geven exitcode 1.
    En let op bij het debuggen via het log: op Combell staat `LOG_LEVEL=error`
    in `.env`, dus een mislukte Google-call wordt met opzet als **error**
    gelogd — als warning zou je 'm daar nooit zien, en dan lijkt een lege
    grep ten onrechte op "er ging niets mis".
- **Analytics op de site** (`resources/views/components/site/analytics.blade.php`):
  het meet-ID (`G-XXXX`) staat op Groei → SEO-instellingen (`google_analytics_id`),
  leeg = er gaat **geen enkel** verzoek naar Google. gtag.js wordt pas opgehaald
  nadat de bezoeker analytische cookies aanvaardt; intrekken schakelt GA uit en
  wist de `_ga`-cookies. Het script staat in `<head>` vóór Alpine, zodat de
  listener op `cookie-consent-changed` klaarstaat wanneer de banner een eerder
  bewaarde keuze doorgeeft. **Analytics heeft geen terugwerkende kracht**: het
  toont niets van vóór de dag dat de meetcode draaide — anders dan de 16 maanden
  die Search Console bij het koppelen meegeeft.
- **De cijfers sluiten niet op elkaar aan, en dat hoort zo.** Analytics telt
  enkel wie cookies aanvaardde, Search Console telt elke klik, en de Leads-laag
  telt iedereen. Vergelijk dus verhoudingen binnen één bron, geen absolute
  aantallen tussen bronnen. Om die reden staat er (nog) géén conversiegraad per
  pagina: leads delen door GA4-bezoeken geeft een structureel te hoog percentage.
- **Keyword-onderzoek**: knop "Stel keywords voor" op Keywords dispatcht
  `SuggestKeywordsJob` (queue, rate-limit 10 min); de voorstellen staan in
  Setting `seo_keyword_suggestions` en verschijnen als checkbox-blok
  (`SeoKeywordSuggestions`-widget) boven de tabel. Aangevinkt = opgevolgd, nooit
  automatisch: elke keyword kost wekelijks een SERP-meting.
  - **De stand van dat onderzoek staat in `settings`**, niet in een
    Livewire-property: [`App\Support\JobStatus`](app/Support/JobStatus.php) onder
    de sleutel `seo_keyword_suggestions_status` (`queued` → `running` → `done`
    of `failed`). Bewust persistent — je start het onderzoek, gaat weg en komt
    een kwartier later terug; dán moet het scherm nog kunnen zeggen dat het
    loopt. Het blok ververst zichzelf met `wire:poll.10s` zolang de taak bezig is.
  - **`JobStatus` kantelt zelf naar "vastgelopen"** na 3 minuten in `queued`
    (of 15 in `running`). Dat is geen kosmetiek maar de enige manier om een
    niet-draaiende queue-worker te zíén: een job die nooit opgepikt wordt faalt
    ook nooit, dus zonder die grens blijft de melding eeuwig "bezig" zeggen. Het
    blok wijst dan meteen naar de cron/`queue:work` als oorzaak.
  - **Niets gevonden is een fout, geen stilte.** `suggestKeywords()` zet
    `lastError()` (zelfde patroon als `GoogleApiClient`) met de échte reden —
    ontbrekende Anthropic-key, een Anthropic-status, of DataForSEO's eigen
    `status_message` via de nieuwe `DataForSeoService::lastError()`. Vroeger
    schreef een mislukte run gewoon een lege lijst weg, waarna het widget zich
    verborg en je naar een leeg scherm keek zonder enige aanwijzing.
  - **`php artisan seo:suggest-keywords`** doet hetzelfde onderzoek synchroon,
    drukt de reden af en geeft exitcode 1. Daarmee sluit je op de server in één
    minuut uit of de knop faalt (credentials/saldo) of de wachtrij (worker).
- **Acties lopen over de queue** (`GenerateSeoActionsJob`), niet meer synchroon
  in de knop — de scheduler-worker (`queue:work --stop-when-empty`, elke minuut)
  moet dus draaien, ook op Combell. Loopt die cron niet, dan blijven die jobs
  zonder één foutmelding in de `jobs`-tabel staan. Het Acties-scherm gebruikt
  daarom dezelfde `JobStatus` (sleutel `seo_actions_status`) en dezelfde banner
  als Keywords: [`<x-admin.job-status-banner>`](resources/views/components/admin/job-status-banner.blade.php).
  Voeg je nog zo'n knop toe, hergebruik dan die twee — niet opnieuw een eigen
  melding schrijven.
- **Staat er nog één actie open, dan genereert de wekelijkse run niets.**
  [`ActionBacklog`](app/Services/Seo/ActionBacklog.php) bewaakt dat. Is de
  lijst leeg, dan komen er hoogstens `seo_actions_max_open` (standaard 5)
  nieuwe bij; `storeActions()` sorteert eerst op prioriteit, zodat wat
  sneuvelt het minst belangrijke voorstel is en niet toevallig het laatste.
  Twee regels dus: **leeg = vijf nieuwe, niet leeg = niets.** Bewust geen
  aanvullen-tot-vijf: dan komt de lijst nooit op nul en ben je nooit klaar.
  - **Waarom dit er is:** het probleem was niet dat voorstellen op elkaar
    leken, maar dat ze bleven aangroeien. Liep je een paar weken achter, dan
    keek je naar twintig kaarten met twee keer dezelfde FAQ voor dezelfde
    pagina ertussen — want de fingerprint keek alleen naar de *inhoud* van een
    voorstel, en een andere formulering telde als nieuw. Met een korte lijst
    verdwijnt die overlap vanzelf: een tweede voorstel voor dezelfde pagina kan
    alleen ontstaan zolang het eerste nog openstaat. Vandaar géén slimmere
    dedup — wél een kortere lijst.
  - **De blokkade zit vóór de AI-call.** Een overgeslagen week kost dus niets,
    waar hij vroeger een volledige generatie betaalde (het model schrijft
    landingspagina's uit) om de uitkomst daarna als duplicaat weg te gooien.
  - **Onbeoordeelde voorstellen vervallen** na `seo_actions_expire_days`
    (standaard 60) naar status `expired`. Dat is geen opruimkosmetiek maar de
    reden dat de regel veilig is: zonder verval legt één blijver de module
    voorgoed stil. En een actie van twee maanden oud is gebouwd op posities
    die intussen verschoven zijn, dus die wil je sowieso niet meer uitvoeren.
    Terugzetten kan; `reopened_at` herstart dan de vervalklok, anders zou het
    voorstel bij de eerstvolgende run meteen opnieuw vervallen.
  - **De weekmail blijft altijd gaan** — alleen het voorstellen-blok vervalt.
    In een geblokkeerde week somt hij de openstaande items op met hun ouderdom
    en de datum waarop de oudste vanzelf verdwijnt. Een kaal "niets nieuws"
    lees je na de derde week niet meer.
  - **De knop "Genereer acties nu" blokkeert niet**, hij bevestigt: dat is de
    handmatige noodrem en die moet bruikbaar blijven. Forceren negeert de
    blokkade, niet het maximum aantal nieuwe acties.
  - Bulkknop "Negeer oude voorstellen" (ouder dan `SeoActions::STALE_DAYS`,
    30 dagen) om de lijst in één klik vlot te trekken.
- **⚠️ Lees een Anthropic-antwoord nooit als `content.0.text`.** Het model heeft
  adaptive thinking aan, dus blok 0 is een *thinking*-blok met lege tekst.
  Gebruik `SeoAdvisorService::firstTextBlock()` (of `firstWhere('type', 'tool_use')`
  bij tool-use). Dit heeft het keyword-onderzoek maandenlang stilzwijgend
  gesloopt: nul seeds → DataForSEO kreeg enkel het kale domein → nul voorstellen
  → een leeg scherm zonder één foutmelding. Vastgelegd in
  `tests/Feature/SeoKeywordSuggestTest.php`.
- **Een gegenereerde landingspagina volgt een sjabloonpagina**, niet een lijst
  in code. Je wijst er één aan op Groei → SEO-instellingen → Landingspagina-sjabloon
  (Setting `seo_landing_template_slug`, standaard `sales-automation`);
  [`LandingPageBlueprint`](app/Services/Seo/LandingPageBlueprint.php) leest die
  pagina en bouwt de nieuwe pagina op haar beeld.
  - **Strikte scheiding skelet/inhoud.** Het sjabloon levert *vorm*: welke
    secties, in welke volgorde, met welke `background`, welke `section_id`, en
    per sectie hoeveel knoppen met welke `variant` en welke **bestemming**.
    Het model levert *alle tekst* — inclusief de knoplabels. Dat laatste is de
    hele reden voor deze splitsing: vroeger werd de knoptekst letterlijk van de
    homepage gekopieerd, waardoor twee keer dezelfde zin op de pagina stond,
    over een onderwerp waar ze niet bij hoorde.
  - **De knopbestemming blijft een paginakoppeling** (`link_type: page` +
    `page_id`), niet een uitgerekend pad. Zelfde reden als bij de CTA-banner (`CtaBanner` in de core):
    hernoem je de slug van de bottleneck-scan, dan volgen alle gegenereerde
    knoppen mee. De oude generator platste dit tot een kale `href` en leverde
    dus bróósere pagina's op dan wat je met de hand bouwt.
  - **Onderwerpgebonden velden reizen bewust niet mee**: `filter_tags` en
    `filter_industry` van de cases-grid blijven achter, anders toont een pagina
    over telefonie de cases van het sjabloononderwerp.
  - **Lege secties vallen weg.** Levert het model niets voor een blok, dan komt
    dat blok er niet — een kortere kloppende pagina verslaat een volledige met
    lege blokken. Ankerknoppen (`#aanpak`) verdwijnen automatisch mee met de
    sectie waar ze heen scrollen, anders scrollen ze nergens heen.
  - **Zonder sjabloon** valt de opbouw terug op de generieke hero → `text`
    → faq → cta. Die terugval is er voor een verse installatie en voor andere
    projecten: de sectietypes van dit project (`problem_recognition`,
    `advantages`, `process_steps`, `cases_grid`) bestaan daar niet.
  - **Nieuw sectietype in de blueprint?** Twee plekken: `FILLABLE` + een arm in
    `contentFor()` in de blueprint, en een veldbeschrijving in
    `landingSchemaProperties()` + een regel in `landingPromptInstructions()` in
    [`SeoAdvisorService`](app/Services/SeoAdvisorService.php). De prompt somt
    enkel de secties op die het sjabloon écht heeft.
  - Let op bij het **bewerkformulier** op het Acties-scherm: de velden "Titel" en
    "Introtekst" hangen aan het `text`-blok. Een sjabloonpagina heeft dat
    niet, dus die velden verbergen zich dan (`editForm['has_text']`) — anders
    zou wat je intikt als los tekstblok áchter de afsluitende CTA belanden.
- Datums in deze schermen altijd `dd/mm/jjjj`.

Vastgelegd in `tests/Feature/LeadAttributionTest.php`,
`tests/Feature/SeoLeadsPageTest.php`, `tests/Feature/SearchConsoleTest.php`,
`tests/Feature/SeoKeywordSuggestTest.php`,
`tests/Feature/SeoLandingBlueprintTest.php` (de sjabloon-gestuurde landingspagina),
`tests/Feature/SeoActionBacklogTest.php` (de grens op openstaande acties, het
vervallen en de geblokkeerde weekmail), `tests/Feature/GoogleApiClientTest.php`
(de gedeelde inloglaag, op een verzonnen subklasse zodat ze echt losstaat van
één API), `tests/Feature/AnalyticsCollectorTest.php` (de GA4-sync en het tweede
tabblad) en `tests/Feature/AnalyticsSnippetTest.php` (geen meet-ID = geen
verzoek naar Google, en gtag.js nooit vóór toestemming).

---

## Content via MCP — Claude beheert blog + cases

Blog en cases kunnen door elke Claude-client (Code, desktop, claude.ai/Cowork)
beheerd worden via de **MCP-koppeling van de core** (sinds core 0.36 / `laravel/mcp ^1.2`),
die in de Laravel-app zelf draait — geen apart proces, rolt mee met de gewone deploy.

- **Opzet (sinds core 0.36)**: de eigen `CmsServer` en `routes/ai.php` zijn weg. De core
  registreert `POST /mcp` (route `core.mcp`); de config staat in `config/core.php` → `mcp`
  (`enabled: true`, `middleware: ['auth:sanctum,api']`, `oauth: true`, de instructies voor
  Claude). De site meldt zijn tools aan in `AppServiceProvider::registerMcpTools()`
  (`Core::mcpTools()->add([...])`). Naast onze tools biedt de core er zelf `list_pages`,
  `get_page`, `create_page`, `update_page`, menu's en `upload_media_from_url` (de eigen versie
  is vervallen). Schakelaar ook op Instellingen → Claude (overschrijft `enabled`).
  Tests lopen via `Webgoeroe\Core\Mcp\CoreServer::actingAs(...)`. `bootstrap/app.php` rendert
  JSON-fouten voor `expectsJson()` én `/mcp`.
- **Endpoint**: `POST /mcp`.
- **Tools** (in [app/Mcp/Tools/](app/Mcp/Tools/)), 13 eigen + 10 uit de core; `tools/list` is gepagineerd (15 per pagina):
  - Blog: `list_posts`, `create_post`, `update_post`, `publish_post`, `unpublish_post`
  - Cases: `list_cases`, `create_case`, `update_case`, `publish_case`, `unpublish_case`
  - Gedeeld: `upload_media_file` (base64 of data-URI, bv. een foto
    opgeladen vanuit het Contentoverzicht-artifact; zelfde opslag als een admin-upload),
    `preview_image` (read-only: verkleinde data-URI's van een Higgsfield-/Pexels-/eigen beeld,
    want het Contentoverzicht-artifact mag zelf geen externe beelden laden; vaste lijst hosts)
  - Betalingen: `list_payments` (read-only, voor de facturatie): betaalde betalingen sinds `since` (standaard 14 dagen) met klant, bedrijfsnaam + btw-nummer (uit de optionele boekingsvelden "Bedrijfsnaam" en "Btw-nummer" van /ai-coaching), omschrijving, bedragen, provider en betaal-id. De ochtendroutine (stap A3 van `ochtendbrief-melding`) zet er per betaling een rij van in Notion Te factureren.
- **Veiligheid**: `create_post`/`create_case` publiceren **niet** standaard
  (`published:false`); zet expliciet `published:true` om live te gaan.
  `unpublish_*` is het vangnet. Elke actie geeft de publieke `url` terug.
- **Annotaties**: elke tool declareert MCP-hints (`readOnlyHint`, `destructiveHint`,
  `idempotentHint`, `openWorldHint`) zodat clients weten wat veilig auto-approvebaar
  is. `list_*` is read-only; `update_*` is destructief; `upload_media_from_url` is
  open-world (haalt een externe URL op). **Nooit een schrijvende tool als read-only
  markeren** om een goedkeuringsprompt te omzeilen — die prompt is de bescherming.

### Blog

Body geef je als **Markdown**; wordt server-side via `Str::markdown()` naar HTML
omgezet (h2-id's voor de TOC voegt de blade-view zelf toe). Helpers in
[InteractsWithPosts](app/Mcp/Concerns/InteractsWithPosts.php).

Deelafbeelding: `create_post`/`update_post` nemen ook `seo_image_url` +
`seo_image_alt` (og:image). Optioneel: leeg = de blog-module valt terug op de cover.

### Cases

Let op: een case werkt **anders dan een post**. `CaseStudy::$content` is een
**gestructureerde JSON-array** (geen HTML-string), met een vast stramien dat
het case-formulier van de module `webgoeroe/cases` en de
publieke view verwachten:

```
content: {
  challenge:   { body }                        // verplicht
  goals:       [ { text } ]
  approach:    { steps: [ { title, body } ] }
  solution:    { body, image_url, image_alt }  // body verplicht
  results:     { intro, metrics: [ { label, value } ] }
  testimonial: { quote, name, role, avatar_url }
  reflection:  { body, website_url }
  cta:         { title, body, button_label, button_url }
}
```

Dat contract staat op één plek — [InteractsWithCases](app/Mcp/Concerns/InteractsWithCases.php)
levert zowel `contentRules()` (validatie) als `contentSchema()` (MCP-inputschema),
zodat beide niet uit elkaar kunnen lopen. **Wijzigt de form? Werk de concern bij.**

`update_case` met `content` vervangt het **volledige** content-blok (geen deep merge).

### Naamgeving cases

In de admin heet dit **"Cases"** en staat het op **`/admin/cases`** (via
`$slug = 'cases'` op de resource). Het **model (`CaseStudy`), de klassen en de tabel
(`case_studies`) heten bewust nog steeds "case study"** — hernoemen daarvan vraagt
een migratie en een brede refactor zonder functionele winst. Alleen de weergave en
de URL zijn hernoemd.

### Afbeeldingen via MCP (`upload_media_from_url`)

Claude mag **nooit** rechtstreeks naar een externe afbeelding linken: `upload_media_from_url`
downloadt de afbeelding en zet ze via `WebsiteMediaService::storeFromUrl()` in de
library (WebP + JPG-fallback, max 2400 px). De teruggegeven `/storage/...`-URL gebruik
je als `cover_url`.

Omdat de URL van buitenaf komt (een MCP-client kiest 'm), is de fetch afgeschermd —
zie `Webgoeroe\Core\Services\WebsiteMediaService` (core):

- **SSRF**: enkel `http(s)`, en enkel publieke IP's. Loopback, privé-ranges en
  cloud-metadata (`169.254.169.254`) worden geweigerd — óók per redirect-hop, zodat
  een publieke URL je niet alsnog naar binnen stuurt.
- **Decompression bomb**: naast de 15 MB byte-cap geldt een **pixel-cap van 12 MP**
  (`config/core.php` → `media.max_pixels`). Een klein JPEG kan enorme afmetingen hebben; GD houdt een afbeelding
  onverpakt in het geheugen (b×h×4 bytes), dus zonder deze check blaast een 10000×8000
  bron het PHP-geheugen op de server op. De header wordt via `getimagesize()` gelezen
  vóór GD decodeert.
- Content-Type moet `image/*` zijn, en de bytes moeten écht decodeerbaar zijn.

**Let op bij media-URL's**: de library slaat **relatieve** URL's op (`/storage/...`),
niet absolute. Velden die media aannemen valideren daarom met [`App\Rules\MediaUrl`](app/Rules/MediaUrl.php)
(volledige http(s)-URL **of** een `/storage/`-pad) — de kale `url`-regel keurt een
library-pad af.

De pixel-cap raakt ook gewone admin-uploads (zelfde `storeFromPath`). Beeldverwerking
vraagt geheugen: `phpunit.xml` zet `memory_limit=512M` voor de tests.

### Auth — twee wegen op één route

De `/mcp`-route draait op guard-lijst `auth:sanctum,api` (zie
`config/core.php` → `mcp.middleware`): Sanctum wordt eerst geprobeerd, dan Passport.
Volgorde is bewust — omgekeerd (`api,sanctum`) faalt het Sanctum-token met 401.

**1. Sanctum bearer-token — Claude Code / desktop**

- Token genereren: `php artisan mcp:token "<label>"` — koppelt aan de eerste
  beheerder (of `--email=`). Token wordt éénmalig getoond.
- Client stuurt `Authorization: Bearer <token>`.

**2. OAuth 2.1 (Passport) — claude.ai custom connector**

- `Mcp::oauthRoutes()` publiceert `.well-known/oauth-*` (metadata), `/oauth/register`
  (dynamische client-registratie, RFC 7591) en de Passport authorize/token-endpoints.
  claude.ai registreert zichzelf en doorloopt authorization-code + PKCE.
- Toegestane callback-domeinen staan in [config/mcp.php](config/mcp.php)
  (`redirect_domains`: enkel `claude.ai`/`claude.com` + localhost).
- De `api`-guard (Passport) staat in [config/auth.php](config/auth.php).
- Consentscherm: eigen merk-view [resources/views/oauth/authorize.blade.php](resources/views/oauth/authorize.blade.php),
  geregistreerd via `Passport::authorizationView('oauth.authorize')` in
  `AppServiceProvider`. De gebruiker moet ingelogd zijn (web-guard → Filament-login;
  de `login`-route redirect naar `/admin/login`).

Onbeveiligde requests krijgen 401 + `WWW-Authenticate` (geregeld via
`shouldRenderJsonWhen` op `mcp` in [bootstrap/app.php](bootstrap/app.php) — nodig
zodat MCP-clients geen 302 naar `/login` krijgen).

### Combell-deploy — eenmalige OAuth-stappen

Passport-encryptiesleutels (`storage/oauth-*.key`) zijn **gitignored** en worden
dus **niet** meegedeployed. Op de server, éénmalig na de eerste deploy:

```bash
php artisan migrate --force          # oauth-tabellen
php artisan passport:keys            # genereert storage/oauth-*.key op de server
```

Draai `passport:keys` **niet** opnieuw bij latere deploys — dat maakt bestaande
tokens ongeldig. Daarna in claude.ai: connector toevoegen met URL
`https://dewebgoeroe.be/mcp` — de rest (registratie + inloggen + toestemming) loopt
via de browser.

#### ⚠️ Sleutelrechten vs. `deploy.sh` (dit brak het al een keer)

`league/oauth2-server` **weigert** de sleutels als ze ruimer dan 600/660 staan en
gooit dan een `ErrorException` — resultaat: OAuth valt om, claude.ai krijgt een
serverfout en ziet géén tools (ook de bestaande niet).

De laatste stap van `deploy.sh` is `chmod -R 775 storage bootstrap/cache`, en die
`-R` zet **ook `storage/oauth-*.key` op 775**. Elke deploy breekt de OAuth dus
opnieuw. Zorg dat `~/deploy.sh` op de server dit erachteraan zet:

```bash
chmod -R 775 storage bootstrap/cache
# Passport-sleutels moeten strikter: 775 laat oauth2-server hard falen.
chmod 600 "$APP_DIR"/storage/oauth-*.key 2>/dev/null || true
```

Symptoom in `storage/logs/laravel.log`:
`Key file ".../oauth-private.key" permissions are not correct, recommend changing to 600 or 660`.

De code zelf is hierdoor niet te betrappen: [BlogMcpOAuthFlowTest](tests/Feature/BlogMcpOAuthFlowTest.php)
loopt de volledige authorization-code + PKCE-flow door en slaagt lokaal — dit is
puur een bestandsrechten-kwestie op de server.

### Deploy van de overstap naar core 0.36

Bestaande Sanctum-tokens en de claude.ai-koppeling (Passport-client + tokens) blijven werken:
zelfde pad `/mcp`, zelfde guards, geen nieuwe tabellen voor tokens (de core-migratie slaat
`personal_access_tokens` over als ze er al is). Controleer na de deploy: `POST /mcp` zonder
token = 401, en in claude.ai een tool laten draaien (bv. `list_posts`). De Passport-sleutels
moeten nog steeds chmod 600 zijn. Let op: de core zet `serverInfo.name` op "Website-CMS"
(attribuut wint van `core.mcp.name`); dat verandert niets aan de bestaande koppeling.

### Nieuwe blog-tool toevoegen

`php artisan make:mcp-tool <Naam>`, `use InteractsWithPosts`, registreren in
`AppServiceProvider::registerMcpTools()`. Validatie in `handle()` via `$request->validate()`,
inputschema in `schema()`.
