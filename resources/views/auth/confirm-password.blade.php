@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">Parolni tasdiqlang</h1>

        <form method="POST" action="/user/confirm-password" class="space-y-4">
            @csrf
            <input type="password" name="password" placeholder="Joriy parol" class="w-full border rounded p-3" required>
            <button class="w-full bg-blue-600 text-white p-3 rounded">Tasdiqlash</button>
        </form>
    </div>
@endsection
