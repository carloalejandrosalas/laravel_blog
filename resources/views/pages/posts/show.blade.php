<x-layout title="{{ $post->title . ' | Laravel Blog' }}" :description="$post->sample_description">
    @php
        $tags = $post->tags;

        if (is_string($tags)) {
            $tags = json_decode($tags, true, flags: JSON_THROW_ON_ERROR);
        }
    @endphp

    <article class="post-page container py-5">
        <header class="post-page__header mx-auto mb-4">
            <p class="eyebrow mb-2">
                <time datetime="{{ $post->created_at->toAtomString() }}">
                    {{ $post->created_at->format('F j, Y') }}
                </time>
            </p>
            <h1 class="post-page__title editorial-title display-4 mb-3">{{ $post->title }}</h1>

            @if (is_array($tags) && $tags !== [])
                <ul class="post-page__tags list-unstyled d-flex flex-wrap gap-2 mb-0">
                    @foreach ($tags as $tag)
                        <li><span class="post-page__tag badge rounded-pill">{{ $tag }}</span></li>
                    @endforeach
                </ul>
            @endif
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
