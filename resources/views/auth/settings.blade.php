<x-layout :title="'Settings'">
    <div class="container py-5">
        <x-alert :session="session('status')" />
        <p class="eyebrow mb-4">Manage notification preferences here.</p>
        <h3 class="editorial-title mb-4">Settings</h3>

        <form method="POST" action="{{ route('settings.update') }}">
            @csrf

            <x-checkbox name="newsletter" label="Newsletter" :checked="auth()->user()->newsletter"
                helper-text="Keep posted with new stories and updates." />

            <x-checkbox name="marketing" label="Marketing" :checked="auth()->user()->marketing" helper-text="Receive promotional content." />



            <div class="d-block my-3">
                <button type="submit" class="btn btn-success">Update preferences</button>
            </div>
        </form>
    </div>
</x-layout>
