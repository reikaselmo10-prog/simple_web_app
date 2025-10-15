<x-auth-layout>
    <x-slot name="title">Register</x-slot>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <div class="container">
        <div class="form-container">
            <!-- Logo -->
            <img src="{{ asset('images/blue.png') }}" 
                 alt="BSU Logo" 
                 class="img-fluid" 
                 style="max-height: 120px; margin-top: 1px;">

            <h2>Create Your New Account</h2>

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

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="inputbox">
                    <input type="text" name="name" id="name" required>
                    <label for="name">Full Name</label>
                </div>

                <div class="inputbox">
                    <input type="email" name="email" id="email" required>
                    <label for="email">Email</label>
                </div>

                <div class="inputbox">
                    <input type="password" name="password" id="password" minlength="6" required>
                    <label for="password">Password</label>
                </div>

                <div class="inputbox">
                    <input type="password" name="password_confirmation" id="password_confirmation" minlength="6" required>
                    <label for="password_confirmation">Confirm Password</label>
                </div>

                <button type="submit">Register</button>
            </form>

            <p>Already have an account? 
                <a href="{{ route('login.form') }}">Login here</a>
            </p>
        </div>
    </div>
</x-auth-layout>

