<?php

use App\Models\Post;
use App\Models\SavedPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the save button and account dialog for guests', function () {
    $post = Post::factory()->create();

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('savePost(false, false,', false)
        ->assertSee('class="modal fade account-required-modal" id="accountRequiredModal"', false);
});

it('renders the saved state for an authenticated reader', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();
    SavedPost::create(['user_id' => $user->id, 'post_id' => $post->id]);

    $this->actingAs($user)->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('savePost(true, true,', false);
});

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
        ->assertSee('ideas')
        ->assertSee('Like')
        ->assertSee('Read later')
        ->assertSee('0 likes');
});

it('wires the like button to its Alpine action', function () {
    $post = Post::factory()->create();

    $this->get(route('posts.show', $post->slug))
        ->assertOk()
        ->assertSee('x-on:click="toggle"', false)
        ->assertSee(':aria-pressed="liked.toString()"', false);
});

it('creates and removes a post like from the requested state', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();
    $likeUrl = route('posts.toggle-like', $post);

    $this->actingAs($user);

    $this->postJson($likeUrl, ['liked' => true])
        ->assertOk()
        ->assertJson(['liked' => true, 'likes_count' => 1]);

    $this->postJson($likeUrl, ['liked' => true])
        ->assertOk()
        ->assertJson(['liked' => true, 'likes_count' => 1]);

    $this->assertDatabaseHas('likeables', [
        'user_id' => $user->id,
        'likeable_type' => Post::class,
        'likeable_id' => $post->id,
    ]);
    $this->assertDatabaseCount('likeables', 1);

    $this->postJson($likeUrl, ['liked' => false])
        ->assertOk()
        ->assertJson(['liked' => false, 'likes_count' => 0]);

    $this->assertDatabaseCount('likeables', 0);
});

it('rejects unauthenticated post likes', function () {
    $post = Post::factory()->create();

    $this->postJson(route('posts.toggle-like', $post), ['liked' => true])
        ->assertUnauthorized();

    $this->assertDatabaseCount('likeables', 0);
});

it('requires a boolean liked state', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    $this->actingAs($user)
        ->postJson(route('posts.toggle-like', $post), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['liked']);

    $this->assertDatabaseCount('likeables', 0);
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
