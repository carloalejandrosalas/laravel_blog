@props(['title' => '', 'description' => 'A Laravel Blog for curious minds.'])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description }}">
    <title>
        @if ($title === '')
            Laravel Blog
        @else
            {{ $title }} - Laravel Blog
        @endif
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    @vite(['resources/css/app.scss', 'resources/js/app.ts'])
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="blog d-flex flex-column min-vh-100">
    <header class="site-header border-bottom">
        <nav class="navbar navbar-expand-md container py-3" aria-label="Main navigation">
            <a class="site-brand d-inline-flex align-items-center gap-2 text-decoration-none me-4" href="/">
                <span class="site-brand__mark fw-bold" aria-hidden="true">&gt;_</span>
                <span class="fw-bold fs-5">Laravel Blog<span class="terminal-accent">.</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navigation"
                aria-controls="main-navigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="main-navigation">
                <div class="navbar-nav ms-auto align-items-md-center gap-md-4 pt-3 pt-md-0">
                    <a class="nav-link site-link fw-semibold" href="/">Home</a>
                    <a class="nav-link site-link fw-semibold" href="/#featured">Featured</a>
                    <a class="nav-link site-link fw-semibold" href="/#articles">Highlights</a>
                    <a class="nav-link site-link fw-semibold" href="{{ route('posts.index') }}">All Stories</a>
                    <a class="nav-link site-link fw-semibold" href="#newsletter">Newsletter</a>
                    @auth
                        <li class="nav-item dropdown">
                            <button class="btn border-1 border-dark dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item dropdown-item-" href="{{ route('settings') }}">Settings</a></li>
                                <li><a class="dropdown-item dropdown-item-" href="{{ route('profile') }}">Profile</a></li>
                                <li><a class="dropdown-item dropdown-item-" href="{{ route('bookmarks') }}">Bookmarks</a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                            </ul>
                        </li>
                    @endauth
                    @guest
                        <a class="nav-link site-link fw-semibold" href="{{ route('login') }}">Login</a>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1">
        {{ $slot }}
    </main>

    <section id="newsletter" class="newsletter py-5">
        <div class="container py-md-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="eyebrow mb-2">A note from us</p>
                    <h2 class="editorial-title display-6 mb-2">Good reads, straight to your inbox.</h2>
                    <p class="text-body-secondary mb-0">Keep posted with our latest stories and updates.</p>
                </div>
                <div class="col-lg-5">
                    <form id="newsletter-form">
                        <label class="form-label fw-semibold small" for="newsletter-email">Email address</label>
                        <div class="input-group">
                            <input id="newsletter-email" type="email" class="form-control form-control-lg"
                                placeholder="you@example.com" autocomplete="email" aria-describedby="newsletter-message"
                                required>
                            <button class="btn btn-success px-4" type="submit">Subscribe</button>
                        </div>
                        <p id="newsletter-message" class="small text-body-secondary mt-2 mb-0" role="status">
                            You won't regret subscribing 😉.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="site-footer border-top d-flex flex-column flex-md-row justify-content-between gap-3 py-4">
                <div>
                    <span class="fw-bold">Laravel Blog<span class="terminal-accent">.</span></span>
                    <span class="text-body-secondary small ms-2">Made for curious minds.</span>
                </div>
                <nav class="d-flex flex-wrap gap-4 small" aria-label="Footer navigation">
                    <a class="site-link text-decoration-none" href="/">Home</a>
                    <a class="site-link text-decoration-none" href="/#featured">Featured</a>
                    <a class="site-link text-decoration-none" href="/#articles">Articles</a>
                    <a class="site-link text-decoration-none" href="#newsletter">Newsletter</a>
                    <a class="site-link text-decoration-none" href="{{ route('login') }}">Account</a>
                </nav>
            </div>
        </div>
    </footer>


    <div class="modal fade account-required-modal" id="accountRequiredModal" tabindex="-1" aria-hidden="true"
        aria-labelledby="accountRequiredModalLabel" aria-describedby="accountRequiredModalDescription">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content account-required-modal__modal-content">
                <button type="button" class="btn-close account-required-modal__close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <div class="modal-body account-required-modal__body">
                    <span class="account-required-modal__icon mb-4" aria-hidden="true">
                        <i data-feather="bookmark"></i>
                    </span>
                    <p class="eyebrow mb-2">A little more for dedicated readers</p>
                    <h2 class="modal-title editorial-title account-required-modal__title mb-3"
                        id="accountRequiredModalLabel">Keep the good stories close.</h2>
                    <p class="account-required-modal__description mb-4" id="accountRequiredModalDescription">
                        Create a free account or sign in to save, like and organize your favorite stories for later.
                    </p>
                    <div class="d-grid d-sm-flex gap-2">
                        <a href="{{ route('register.show') }}" class="btn btn-success px-4">Create an account</a>
                        <button type="button" class="btn btn-ghost text-secondary border border-secondary px-4"
                            data-bs-dismiss="modal">
                            Maybe later
                        </button>
                    </div>
                    <p class="account-required-modal__signin mb-0 mt-4">
                        Already have an account? <a class="site-link fw-semibold" href="{{ route('login') }}">Sign
                            in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        feather.replace();
    </script>
    <script>
        document.getElementById('newsletter-form').addEventListener('submit', (event) => {
            event.preventDefault();
            document.getElementById('newsletter-message').textContent =
                'This is a preview. Your subscription was not saved.';
        });
    </script>
</body>

</html>
