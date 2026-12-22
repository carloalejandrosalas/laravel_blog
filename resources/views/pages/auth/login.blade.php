<x-layout>

    <div class="container py-5">
        @if (session('status'))
            <div class="alert alert-success mb-3">
                {{ session('status') }}
            </div>
        @endif
        <p class="eyebrow mb-4">More features await you</p>
        <h3 class="editorial-title mb-4">Login</h3>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div>
                <a class="text-black text-body-secondary" href="{{ route('login.show') }}">Forgot your password?</a>

            </div>
            <div>
                <a class="text-black text-body-secondary" href="{{ route('register.show') }}">Don't have an account?
                    Register</a>

            </div>
            <div class="d-block my-3">
                <button type="submit" class="btn btn-success">Login</button>
            </div>
        </form>
    </div>
</x-layout>
