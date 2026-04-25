@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">2FA tasdiqlash</h1>

        <form method="POST" action="/two-factor-challenge" class="space-y-4">
            @csrf
            <input type="text" name="code" placeholder="Authenticator kodi" class="w-full border rounded p-3">
            <input type="text" name="recovery_code" placeholder="yoki recovery code" class="w-full border rounded p-3">
            <button class="w-full bg-blue-600 text-white p-3 rounded">Tasdiqlash</button>
        </form>
    </div>
@endsection
