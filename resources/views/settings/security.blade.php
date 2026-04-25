@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow space-y-6">
        <h1 class="text-2xl font-bold">Xavfsizlik sozlamalari</h1>

        @if (! auth()->user()->two_factor_secret)
            <form method="POST" action="/user/two-factor-authentication">
                @csrf
                <button class="bg-blue-600 text-white px-4 py-2 rounded">2FA yoqish</button>
            </form>
        @else
            <div>
                <p class="mb-3 font-semibold">2FA yoqilgan.</p>

                <div class="border rounded p-4 bg-gray-50">
                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                </div>
            </div>

            <form method="POST" action="/user/confirmed-two-factor-authentication" class="space-y-3">
                @csrf
                <input type="text" name="code" placeholder="Authenticator kodi" class="w-full border rounded p-3" required>
                <button class="bg-green-600 text-white px-4 py-2 rounded">2FA ni tasdiqlash</button>
            </form>

            <div>
                <h2 class="font-semibold mb-2">Recovery kodlar</h2>
                <div class="grid gap-2">
                    @foreach (auth()->user()->recoveryCodes() as $code)
                        <div class="rounded bg-gray-100 px-3 py-2 font-mono text-sm">{{ $code }}</div>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="/user/two-factor-recovery-codes">
                @csrf
                <button class="bg-yellow-600 text-white px-4 py-2 rounded">Recovery code yangilash</button>
            </form>

            <form method="POST" action="/user/two-factor-authentication">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 text-white px-4 py-2 rounded">2FA o‘chirish</button>
            </form>
        @endif
    </div>
@endsection
