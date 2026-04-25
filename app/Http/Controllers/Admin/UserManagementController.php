<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        $roles = Role::pluck('name');

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
        ]);

        $user->syncRoles([$data['role']]);

        return back()->with('status', 'Rol yangilandi.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'blocked'])],
        ]);

        $user->update([
            'status' => $data['status'],
        ]);

        if ($data['status'] === 'blocked') {
            $user->tokens()->delete();
        }

        return back()->with('status', 'Holat yangilandi.');
    }
}
