<?php

use App\Models\Post;
use App\PostStatusEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

it('renders highlighted posts when the ids are served from the cache', function () {
    $post = Post::factory()->create(['status' => PostStatusEnum::PUBLISHED]);

    $this->get('/')->assertOk();
    expect(Cache::get('highlightedPostIds'))->toBe([$post->id]);

    $this->get('/')->assertOk()->assertSee($post->title);
});

it('does not highlight draft posts', function () {
    Post::factory()->create(['status' => PostStatusEnum::PUBLISHED]);
    $draft = Post::factory()->create(['status' => PostStatusEnum::DRAFT]);

    $this->get('/')->assertOk();

    expect(Cache::get('highlightedPostIds'))->not->toContain($draft->id);
});
