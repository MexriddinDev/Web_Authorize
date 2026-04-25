@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-4">Kirish</h1>

        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email" class="w-full border rounded p-3" required>
            <input type="password" name="password" placeholder="Parol" class="w-full border rounded p-3" required>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember">
                Eslab qolish
            </label>

            <button class="w-full bg-blue-600 text-white p-3 rounded">Kirish</button>
        </form>

        <div class="mt-4 text-sm flex justify-between">
            <a href="/forgot-password" class="text-blue-600">Parolni unutdingizmi?</a>
            <a href="/register" class="text-blue-600">Ro‘yxatdan o‘tish</a>
        </div>
    </div>
@endsection
