<x-layout title="{{ $post->title . ' | Laravel Blog' }}" :description="$post->sample_description">
    <article class="post-page container py-5">
        <header class="post-page__header mx-auto mb-4">
            <p class="eyebrow mb-2">
                <time datetime="{{ $post->created_at->toAtomString() }}">
                    {{ $post->created_at->format('F j, Y') }}
                </time>
            </p>
            <h1 class="post-page__title editorial-title display-4 mb-3">{{ $post->title }}</h1>

            @if (is_array($post->tags) && $post->tags !== [])
                <ul class="post-page__post->tags list-unstyled d-flex flex-wrap gap-2 mb-0">
                    @foreach ($post->tags as $tag)
                        <li><span class="post-page__tag badge rounded-pill">{{ $tag }}</span></li>
                    @endforeach
                </ul>
            @endif

            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-4" aria-label="Post actions">
                    <button x-data="likePost({{ auth()->check() ? 'true' : 'false' }}, {{ $post->isLiked ? 'true' : 'false' }}, '{{ route('posts.toggle-like', $post) }}', '{{ csrf_token() }}', {{ $post->likes->count() }})" id="post-like-button" type="button"
                        class="btn btn-outline-success d-inline-flex align-items-center gap-2 {{ $post->isLiked ? 'active' : '' }}"
                        aria-pressed="{{ $post->isLiked ? 'true' : 'false' }}" x-on:click="toggle"
                        :class="{ 'active': liked }" :aria-pressed="liked.toString()" :disabled="isProcessing"
                        aria-label="Like post" aria-describedby="post-like-count">
                        <i data-feather="heart" aria-hidden="true"></i>
                        Likes
                        <span id="post-like-count" aria-live="polite" x-text="likes">{{ $post->likes->count() }}</span>
                    </button>
                    <button x-data="savePost({{ auth()->check() ? 'true' : 'false' }}, {{ $isSaved ? 'true' : 'false' }}, '{{ route('posts.toggle-saved', $post) }}', '{{ csrf_token() }}')" id="post-saved-button" type="button"
                        class="btn btn-outline-success d-inline-flex align-items-center gap-2 {{ $isSaved ? 'active' : '' }}"
                        aria-pressed="{{ $isSaved ? 'true' : 'false' }}" x-on:click="toggle"
                        :class="{ 'active': isSaved }" :aria-pressed="isSaved.toString()">
                        <i data-feather="bookmark" aria-hidden="true"></i>
                        <span id="post-saved-text" x-text="isSaved ? 'Saved' : 'Read later'">
                            {{ $isSaved ? 'Saved' : 'Read later' }}
                        </span>
                    </button>
                </div>
            </div>

        </header>

        @if ($post->image_url)
            <figure class="post-page__cover rounded-4 mb-5">
                <img class="post-page__image" src="{{ $post->image_url }}" alt="{{ $post->title }}">
            </figure>
        @endif

        <div class="post-page__body mx-auto">
            @if ($post->sample_description)
                <p class="post-page__description">{{ $post->sample_description }}</p>
            @endif

            <div class="post-page__content">{{ $post->content }}</div>
        </div>
    </article>
</x-layout>
