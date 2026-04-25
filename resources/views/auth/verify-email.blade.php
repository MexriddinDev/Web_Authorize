@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow space-y-4">
        <h1 class="text-xl font-bold">Emailni tasdiqlang</h1>
        <p>Email’ingizga yuborilgan linkni bosing. Link kelmagan bo‘lsa, qayta yuborishingiz mumkin.</p>

        <form method="POST" action="/email/verification-notification">
            @csrf
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Qayta yuborish</button>
        </form>
    </div>
@endsection
