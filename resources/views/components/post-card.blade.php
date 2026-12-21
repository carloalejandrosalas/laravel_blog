@props(['createdAt' => '', 'title' => '', 'description' => '', 'image' => '', 'slug' => ''])
<article class="post-card rounded-4 overflow-hidden h-100">
    <div class="post-card__image"
        @if ($image) style="background-image: url('{{ $image }}')" @endif aria-hidden="true">
    </div>
    <div class="p-4">
        <p class="eyebrow mb-2">{{ $createdAt }}</p>
        <a class="post-card__title h4" href="{{ route('posts.show', $slug) }}">
            <h3>{{ $title }}</h3>
        </a>
        <p class="text-body-secondary mb-0">{{ $description }}</p>
    </div>
</article>
