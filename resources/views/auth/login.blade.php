<x-auth-layout>
    <x-slot name="title">Login</x-slot>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <div class="container">
        <div class="form-container">
            <!-- Logo -->
            <img src="{{ asset('images/blue.png') }}" 
                 alt="BSU Logo" 
                 class="img-fluid" 
                 style="max-height: 140px; margin-top: 1px;">

            <h2>Login Your Account</h2>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="inputbox">
                    <input type="email" name="email" id="email" required>
                    <label for="email">Email</label>
                </div>

                <div class="inputbox">
                    <input type="password" name="password" id="password" minlength="6" required>
                    <label for="password">Password</label>
                </div>

                <button type="submit">Login</button>
            </form>

            <p>Don't have an account? 
                <a href="{{ route('register.form') }}">Register here</a>
            </p>
        </div>
    </div>
</x-auth-layout>
