@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">Parolni tiklash</h1>

        <form method="POST" action="/forgot-password" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email" class="w-full border rounded p-3" required>
            <button class="w-full bg-blue-600 text-white p-3 rounded">Reset link yuborish</button>
        </form>
    </div>
@endsection
