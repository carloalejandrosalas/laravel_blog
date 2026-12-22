<?php

use App\Models\User;
use App\Notifications\VerifyEmail;

it('renders the verification email with a button instead of a code block', function () {
    $user = User::factory()->make(['id' => 53]);

    $html = (string) (new VerifyEmail)->toMail($user)->render();

    expect($html)
        ->toContain('Welcome to Laravel Blog')
        ->toContain('href="'.url('/email/verify/53').'"')
        ->not->toContain('<pre')
        ->not->toContain('&lt;table');
});
