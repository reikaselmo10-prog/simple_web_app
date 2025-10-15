<x-auth-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="container text-center mt-5">
        <h1>Welcome, {{ Auth::user()->name }} 🎉</h1>
        <p class="lead">You’re successfully logged in!</p>

        <div class="card mt-4 mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Member Since:</strong> {{ Auth::user()->created_at->format('F d, Y') }}</p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</x-auth-layout>
