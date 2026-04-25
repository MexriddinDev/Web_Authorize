@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold mb-6">Foydalanuvchilar boshqaruvi</h1>

        <div class="space-y-4">
            @foreach ($users as $user)
                <div class="border rounded p-4">
                    <div class="mb-3">
                        <div class="font-semibold">{{ $user->name }} - {{ $user->email }}</div>
                        <div class="text-sm text-gray-600">
                            Role: {{ $user->getRoleNames()->join(', ') ?: 'yo‘q' }} |
                            Status: {{ $user->status }}
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')

                            <select name="role" class="border rounded p-2 flex-1">
                                @foreach ($roles as $role)
                                    <option value="{{ $role }}" {{ $user->hasRole($role) ? 'selected' : '' }}>
                                        {{ $role }}
                                    </option>
                                @endforeach
                            </select>

                            <button class="bg-blue-600 text-white px-3 py-2 rounded">Role saqlash</button>
                        </form>

                        <form method="POST" action="{{ route('admin.users.status', $user) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')

                            <select name="status" class="border rounded p-2 flex-1">
                                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>active</option>
                                <option value="blocked" {{ $user->status === 'blocked' ? 'selected' : '' }}>blocked</option>
                            </select>

                            <button class="bg-yellow-600 text-white px-3 py-2 rounded">Status saqlash</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
@endsection
