<?php

use App\Models\Post;
use App\Models\User;
use App\Models\Visitor;
use App\PostStatusEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('creates one visitor and reuses the cookie on subsequent requests', function () {
    Post::factory()->create(['status' => PostStatusEnum::PUBLISHED]);

    $response = $this->get('/');

    $response->assertOk();
    $this->assertDatabaseCount('visitors', 1);
    $visitorKey = Visitor::sole()->visitor_key;
    $response->assertCookie('visitor_key', $visitorKey);

    $this->withCookie('visitor_key', $visitorKey)
        ->get('/')
        ->assertOk();

    $this->assertDatabaseCount('visitors', 1);
    $this->assertDatabaseHas('visitors', ['visitor_key' => $visitorKey]);
});

it('expires a new visitor 30 days after creation', function () {
    $this->freezeTime();

    $visitor = Visitor::create(['visitor_key' => (string) Str::uuid()]);

    expect($visitor->fresh()->expires_at->toDateTimeString())
        ->toBe(now()->addDays(30)->toDateTimeString());
});

it('does not register an authenticated user as an anonymous visitor', function () {
    Post::factory()->create(['status' => PostStatusEnum::PUBLISHED]);
    $user = User::factory()->create();

    $this->actingAs($user)->get('/')
        ->assertOk()
        ->assertCookieMissing('visitor_key');

    $this->assertDatabaseCount('visitors', 0);
});

it('does not register a visitor for the health check', function () {
    $this->get('/up')->assertOk();

    $this->assertDatabaseCount('visitors', 0);
});
