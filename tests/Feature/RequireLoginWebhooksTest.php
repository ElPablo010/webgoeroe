<?php

// De testsite is enkel zichtbaar na inloggen, maar doorgestuurde meldingen van Meta moeten er wel binnen.
it('laat meldingen van Meta door op een afgeschermde testsite', function () {
    config(['app.require_login' => true]);

    $this->get('/')->assertRedirect('/admin/login');
    $this->postJson('/core/webhooks/meta-leads/doorgestuurd', [])->assertForbidden();
});
