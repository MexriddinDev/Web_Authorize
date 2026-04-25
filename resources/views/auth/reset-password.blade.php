@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">Yangi parol</h1>

        <form method="POST" action="/reset-password" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <input type="email" name="email" value="{{ request('email') }}" placeholder="Email" class="w-full border rounded p-3" required>
            <input type="password" name="password" placeholder="Yangi parol" class="w-full border rounded p-3" required>
            <input type="password" name="password_confirmation" placeholder="Parol tasdig‘i" class="w-full border rounded p-3" required>

            <button class="w-full bg-blue-600 text-white p-3 rounded">Parolni yangilash</button>
        </form>
    </div>
@endsection
