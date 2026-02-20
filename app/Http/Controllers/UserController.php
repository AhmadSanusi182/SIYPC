<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    /**
     * Display a listing of users (admin, kepala_sekolah only).
     */
    public function index()
    {
        $users = User::with('roles')->paginate(15);
        return response()->json([
            'message' => 'Users retrieved successfully',
            'data' => $users,
        ]);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => $user->load('roles', 'permissions'),
        ]);
    }

    /**
     * Assign role to user.
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $user->syncRoles($request->role);

        return response()->json([
            'message' => 'Role assigned successfully',
            'data' => $user->load('roles'),
        ]);
    }

    /**
     * Get current user with roles and permissions.
     */
    public function me(Request $request)
    {
        return response()->json([
            'message' => 'Current user',
            'data' => $request->user()->load('roles', 'permissions'),
        ]);
    }

    /**
     * List all available roles.
     */
    public function listRoles()
    {
        return response()->json([
            'message' => 'Roles retrieved successfully',
            'data' => Role::with('permissions')->get(),
        ]);
    }
}
