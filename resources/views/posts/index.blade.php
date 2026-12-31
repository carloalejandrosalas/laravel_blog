<x-layout title="All Stories">
    <div class="container py-5">
        <x-alert :session="session('status')" />
        <p class="eyebrow mb-4">More stories from our collection</p>
        <h3 class="editorial-title mb-4">All Stories</h3>

        <div class="row g-4 mb-5">
            @foreach ($posts as $post)
                <div class="col-6">
                    <x-post-card :createdAt="$post->created_at->format('F j, Y')" :description="$post->sample_description" :image="$post->image_url" :title="$post->title"
                        :excerpt="$post->excerpt" :slug="$post->slug" />
                </div>
            @endforeach
        </div>
        <x-common.paginator pageArg="page" :totalPages="$paginator->getTotalPages()" :currentPage="$paginator->getCurrentPage()" baseUrl="{{ route('posts.index') }}"
            :emptyMessage="'No stories available'"></x-paginator>
    </div>

</x-layout>
