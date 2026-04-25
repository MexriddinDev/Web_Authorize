@extends('layouts.app')

@section('content')
    <div class="grid gap-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-4">SMS OTP sozlash</h2>
            <form method="POST" action="{{ route('security.factors.sms') }}" class="space-y-4">
                @csrf
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone', $factor->phone) }}"
                    placeholder="+998901234567"
                    class="w-full border rounded p-3"
                >

                <label class="flex items-center gap-2">
                    <input type="checkbox" name="sms_enabled" value="1" {{ $factor->sms_enabled ? 'checked' : '' }}>
                    SMS faktorni yoqish
                </label>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">Saqlash</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-4">Yuz omilini sozlash</h2>

            <form method="POST" action="{{ route('security.factors.face') }}" data-face-form class="space-y-4">
                @csrf
                <video id="face-video-enroll" autoplay muted playsinline class="w-full rounded border"></video>
                <input type="hidden" name="descriptor_json" data-face-descriptor>

                <button type="button" data-face-capture class="bg-gray-200 px-4 py-2 rounded">
                    Yuzni o‘qish
                </button>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Yuzni saqlash
                </button>
            </form>

            @if($factor->face_enabled)
                <form method="POST" action="{{ route('security.factors.face.delete') }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-4 py-2 rounded">O‘chirish</button>
                </form>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-4">Rasmli parol sozlash</h2>

            <form method="POST" action="{{ route('security.factors.graphical') }}" data-graphical-form class="space-y-4">
                @csrf

                <input type="hidden" name="graphical_image" value="challenge-1.jpg">

                <div class="relative inline-block">
                    <img
                        src="{{ asset('security/challenge-1.jpg') }}"
                        alt="Graphical password image"
                        data-auth-image
                        class="max-w-full rounded border cursor-crosshair"
                    >
                    <canvas data-auth-canvas class="absolute inset-0 pointer-events-none"></canvas>
                </div>

                <div class="text-sm text-gray-600">
                    Tanlangan nuqtalar: <span data-click-count>0</span>/3
                </div>

                <input type="hidden" name="points_json" data-auth-points>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Rasmli parolni saqlash
                </button>
            </form>

            @if($factor->graphical_enabled)
                <form method="POST" action="{{ route('security.factors.graphical.delete') }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-4 py-2 rounded">O‘chirish</button>
                </form>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold mb-4">Kalit so‘z sozlash</h2>

            <form method="POST" action="{{ route('security.factors.secret') }}" class="space-y-4">
                @csrf

                <select name="secret_question" id="secret-question" class="w-full border rounded p-3">
                    <option value="">Savol tanlang</option>
                    <option value="pet" @selected(old('secret_question', $factor->secret_question) === 'pet')>Birinchi uy hayvoniningiz nomi?</option>
                    <option value="school" @selected(old('secret_question', $factor->secret_question) === 'school')>Birinchi maktabingiz nomi?</option>
                    <option value="city" @selected(old('secret_question', $factor->secret_question) === 'city')>Tug‘ilgan shahringiz?</option>
                    <option value="mother" @selected(old('secret_question', $factor->secret_question) === 'mother')>Onangizning qiz familiyasi?</option>
                    <option value="teacher" @selected(old('secret_question', $factor->secret_question) === 'teacher')>Sevimli o‘qituvchingiz ismi?</option>
                    <option value="custom" @selected(old('secret_question', $factor->secret_question) === 'custom')>O‘z savolim</option>
                </select>

                <input
                    type="text"
                    name="secret_question_custom"
                    value="{{ old('secret_question_custom', $factor->secret_question_custom) }}"
                    placeholder="O‘z savolingiz"
                    class="w-full border rounded p-3"
                >

                <input
                    type="text"
                    name="secret_answer"
                    value="{{ old('secret_answer') }}"
                    placeholder="Javob"
                    class="w-full border rounded p-3"
                >

                <button class="bg-blue-600 text-white px-4 py-2 rounded">Saqlash</button>
            </form>

            @if($factor->secret_answer)
                <form method="POST" action="{{ route('security.factors.secret.delete') }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-4 py-2 rounded">O‘chirish</button>
                </form>
            @endif
        </div>
    </div>
@endsection
