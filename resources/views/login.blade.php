<x-app-layout>
    @section('guest')
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <div class="container-fluid d-flex justify-content-center align-items-center vh-100 bg-transparent"
            style="
    background-image: url({{ asset('images/asset/background.jpg') }}); 
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
    background-size: cover;">
            <div class="card shadow-lg border-0"
                style="width: 28rem; border-radius: 15px; background-color: rgba(0, 0, 0, 0.85); color: #f0f0f0;">
                <div class="card-body px-5 py-4">
                    <!-- Logo -->
                    <div class="text-center mb-4">
                        <a href="{{ route('home.page') }}"><img src="{{ asset('images/bahana-logo.png') }}"
                                alt="Logo Smart Library" width="50%" class="mb-3"></a>
                    </div>
                    <!-- Form -->
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold" style="color: #dcdcdc;">Username</label>
                            <input type="email" name="email" id="email"
                                class="form-control bg-dark text-white shadow-sm border-0" placeholder="Masukkan username"
                                required>
                        </div>
                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold" style="color: #dcdcdc;">Password</label>
                            <input type="password" name="password" id="password"
                                class="form-control bg-dark text-white shadow-sm border-0" placeholder="Masukkan password"
                                required>
                        </div>
                        <!-- Login Button -->
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">Login</button>
                    </form>
                </div>
            </div>
        </div>
    @endsection
</x-app-layout>
