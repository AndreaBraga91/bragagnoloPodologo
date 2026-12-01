<x-layout
    title="Accesso Admin - Studio Podologico AB"
    description="Area riservata alla gestione del blog."
    robots="noindex, nofollow"
    page="admin-login">
    <section class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="col-12 col-sm-9 col-md-6 col-lg-4">
            <div class="contatti-card">
                <h1 class="display-6 title1 mb-4 text-center w-100">Area Admin</h1>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Ricordami</label>
                    </div>
                    <button type="submit" class="btn-custom w-100 text-center">Accedi</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>
