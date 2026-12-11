<?php

use App\Models\User;

it('leaves the public site open when require_login is off', function () {
    config(['app.require_login' => false]);

    $this->get('/up')->assertOk();
    expect($this->get('/')->status())->not->toBe(302);
});

it('sends guests to the admin login when require_login is on', function () {
    config(['app.require_login' => true]);

    $this->get('/contact')->assertRedirect(url('/admin/login'));
    $this->get('/admin/login')->assertOk();
});

it('shows the public site to a logged-in user when require_login is on', function () {
    config(['app.require_login' => true]);

    $user = User::factory()->create();

    expect($this->actingAs($user)->get('/')->status())->not->toBe(302);
});
