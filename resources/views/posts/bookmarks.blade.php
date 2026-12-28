<x-layout :title="'Bookmarks'">
    <div class="container mx-auto py-5">
        <p class="eyebrow mb-4 ">Your saved posts and liked stories are listed below.</p>
        <h3 class="editorial-title mb-4 ">Bookmarks</h3>

        <div class="mb-4 row">
            <div class="col-12 col-md-6">
                <h4 class="editorial-title mb-4 fs-5">
                    <i data-feather="bookmark" class="mb-1 text-muted"></i>
                    Your saved stories
                </h4>
                <div class="row">
                    @forelse ($savedPosts as $savedPost)
                        <div class="col-12 col-lg-6 mb-4">
                            <x-post-card :title="$savedPost->title" :description="$savedPost->sample_description" :image="$savedPost->image_url" :createdAt="$savedPost->created_at->format('F j, Y')"
                                :slug="$savedPost->slug" />
                        </div>
                    @empty
                        <p class="text-muted fs-6">
                            <i data-feather="info" class="mb-1"></i>
                            No saved stories yet.
                        </p>
                    @endforelse
                </div>
                <x-common.paginator :totalPages="$paginationPosts->getTotalPages()" :currentPage="$paginationPosts->getCurrentPage()" :baseUrl="route('bookmarks')" :pageArg="'page-saved'" />
            </div>
            <div class="col-12 col-md-6 mt-5 mt-md-0">
                <h4 class="editorial-title mb-4 fs-5">
                    <i data-feather="heart" class="text-danger mb-1"></i>
                    Your liked posts
                </h4>
                <div class="row">
                    @forelse ($likedPosts as $likedPost)
                        <div class="col-12 col-lg-6 mb-4">
                            <x-post-card :title="$likedPost->title" :description="$likedPost->sample_description" :image="$likedPost->image_url" :createdAt="$likedPost->created_at->format('F j, Y')"
                                :slug="$likedPost->slug" />
                        </div>
                    @empty
                        <p class="text-muted fs-6">
                            <i data-feather="info" class="mb-1"></i>
                            No liked stories yet.
                        </p>
                    @endforelse
                </div>
                <x-common.paginator :totalPages="$paginationLikedPosts->getTotalPages()" :currentPage="$paginationLikedPosts->getCurrentPage()" :baseUrl="route('bookmarks')" :pageArg="'page-liked'" />
            </div>
        </div>
    </div>
</x-layout>
