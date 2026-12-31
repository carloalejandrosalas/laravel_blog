<x-layout>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="eyebrow mb-2">Ideas for curious minds</p>
                <h1 class="editorial-title display-4 mb-2">Awesome stories that inspire<span
                        class="terminal-accent">.</span>
                </h1>
                <p class="text-body-secondary mb-0">Unique discoveries on each visit</p>
            </div>
            <span class="text-body-secondary small">Published posts &mdash; updated regularly</span>
        </div>

        <section id="featured" aria-labelledby="featured-heading" class="mb-5">
            <h2 id="featured-heading" class="visually-hidden">Featured articles</h2>
            <div class="row g-4">
                <div class="col-lg-8">
                    <article class="post-feature rounded-4 p-4 p-md-5 d-flex align-items-end h-100"
                        style="background-image: url('{{ $latestPost ? $latestPost->image_url : '' }}')">
                        <div class="post-feature__content">
                            <p class="post-feature__label text-uppercase small fw-semibold mb-3">Latest story
                            </p>
                            @if ($latestPost)
                                <a class="post-feature__title" href="{{ route('posts.show', $latestPost->slug) }}">
                                    <h3 class="editorial-title display-5 mb-3">{{ $latestPost->title }}</h3>
                                    <p class="post-feature__description mb-0">{{ $latestPost->sample_description }}</p>
                                </a>
                            @else
                                <p class="post-feature__description mb-0">No latest story available.</p>
                            @endif
                        </div>
                    </article>
                </div>
                <div class="col-lg-4">
                    <article class="post-feature rounded-4 p-4 d-flex align-items-end h-100"
                        style="background-image: url('{{ $editorsPick ? $editorsPick->image_url : '' }}')">
                        <div class="post-feature__content">
                            <p class="post-feature__label text-uppercase small fw-semibold mb-3">Editor's pick </p>
                            @if ($editorsPick)
                                <a class="post-feature__title" href="{{ route('posts.show', $editorsPick->slug) }}">
                                    <h3 class="editorial-title h2 mb-3">{{ $editorsPick->title }}</h3>
                                </a>
                                <p class="post-feature__description mb-0">{{ $editorsPick->sample_description }}</p>
                            @else
                                <p class="post-feature__description mb-0">No editor's pick available.</p>
                                @endelse
                            @endif
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="articles" aria-labelledby="articles-heading" class="pt-md-3 pb-2">
            <div class="mb-4">
                <p class="eyebrow mb-2">Explore the journal</p>
                <h2 id="articles-heading" class="editorial-title display-6 mb-1">More stories to discover</h2>
                <p class="text-body-secondary mb-0">Here are our highlighted stories</p>
            </div>
            <div class="row g-4">
                @foreach ($highlightedPosts as $post)
                    <div class="col-md-4">
                        <x-post-card :createdAt="$post->created_at->format('F j, Y')" :title="$post->title" :description="$post->sample_description" :image="$post->image_url"
                            :slug="$post->slug" />
                    </div>
                @endforeach
            </div>
        </section>
        <a href="{{ route('posts.index') }}"
            class="fst-italic text-decoration-underline d-block mt-4 text-body-secondary text-success:hover">
            Explore More Stories
            <i data-feather="chevron-right" class="mb-1"></i>
        </a>
    </div>
</x-layout>
