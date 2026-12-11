<?php

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

it('sends every mail to the staging address when MAIL_ALWAYS_TO is set', function () {
    config(['mail.default' => 'array', 'mail.to' => ['address' => 'test@example.com', 'name' => null]]);
    app('mail.manager')->forgetMailers();

    $sent = null;
    Event::listen(MessageSent::class, function ($event) use (&$sent) {
        $sent = $event->message;
    });

    Mail::raw('Hallo', fn ($m) => $m->to('klant@example.com')->bcc('eigenaar@example.com')->subject('Test'));

    expect(collect($sent->getTo())->map->getAddress()->all())->toBe(['test@example.com'])
        ->and($sent->getBcc())->toBe([]);
});

it('leaves recipients alone without MAIL_ALWAYS_TO', function () {
    config(['mail.default' => 'array', 'mail.to' => null]);
    app('mail.manager')->forgetMailers();

    $sent = null;
    Event::listen(MessageSent::class, function ($event) use (&$sent) {
        $sent = $event->message;
    });

    Mail::raw('Hallo', fn ($m) => $m->to('klant@example.com')->subject('Test'));

    expect(collect($sent->getTo())->map->getAddress()->all())->toBe(['klant@example.com']);
});
