<?php

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders a post selected by its slug', function () {
    $post = Post::factory()->create([
        'slug' => 'a-thoughtful-story',
        'title' => 'A Thoughtful Story',
        'content' => 'The complete story content.',
        'sample_description' => 'A short story summary.',
        'tags' => ['ideas', 'writing'],
        'image_url' => 'https://example.test/a-thoughtful-story.jpg',
    ]);

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertViewIs('pages.posts.show')
        ->assertSee($post->title)
        ->assertSee($post->content)
        ->assertSee('A short story summary.')
        ->assertSee('https://example.test/a-thoughtful-story.jpg')
        ->assertSee('ideas');
});

it('returns not found for an unknown post slug', function () {
    $this->get('/posts/no-such-post')->assertNotFound();
});

it('renders tags from legacy double-encoded values', function () {
    $post = Post::factory()->create([
        'slug' => 'legacy-tags',
        'tags' => json_encode(['legacy', 'encoded']),
    ]);

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('legacy')
        ->assertSee('encoded');
});
