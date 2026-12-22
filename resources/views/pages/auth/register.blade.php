<x-layout>
    <div class="container py-5">
        <p class="eyebrow mb-4">Keep track of your favorite stories and comments</p>
        <h3 class="editorial-title mb-4">Register</h3>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="row mb-3 gy-3">
                <div class="col-12">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                    @error('name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="email" class="form-label fw-semibold">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <small class="text-muted">Minimum 8 characters</small>
                </div>

                <div class="col-12 col-md-6">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        required>
                </div>
            </div>
            <div>
                <a class="text-black text-body-secondary" href="{{ route('login.show') }}">You already have an
                    account?
                    Login</a>

            </div>
            <div class="d-block my-3">
                <button type="submit" class="btn btn-success">Register</button>
            </div>
        </form>
    </div>
</x-layout>
