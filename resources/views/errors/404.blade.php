<x-layout title="404 Not Found">
    <section class="error-page py-5" aria-labelledby="error-page-title">
        <div class="container py-md-4">
            <div class="error-page__card row g-0 overflow-hidden rounded-4">
                <div class="error-page__visual col-md-5 d-flex align-items-center justify-content-center p-5">
                    <div class="text-center">
                        <span class="error-page__code d-block" aria-hidden="true">404</span>
                        <span class="error-page__status mt-3 d-inline-flex align-items-center gap-2">
                            <i data-feather="search" aria-hidden="true"></i>
                            Page missing
                        </span>
                    </div>
                </div>

                <div class="error-page__content col-md-7 d-flex align-items-center p-4 p-sm-5 p-lg-6">
                    <div>
                        <p class="eyebrow mb-3">Nothing here but possibility</p>
                        <h1 id="error-page-title" class="error-page__title editorial-title display-5 mb-3">
                            You found the edge of the story.
                        </h1>
                        <p class="error-page__description mb-4">
                            The page you are looking for may have moved, changed, or never made it past the draft.
                        </p>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="{{ url('/') }}" class="btn btn-success px-4 py-2">
                                <i data-feather="arrow-left" class="me-2" aria-hidden="true"></i>
                                Back to homepage
                            </a>
                            <a href="{{ route('posts.index') }}"
                                class="btn btn-ghost border border-secondary px-4 py-2">
                                Browse all stories
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
