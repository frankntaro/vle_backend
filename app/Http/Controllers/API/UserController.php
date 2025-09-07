<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Admin-only: get all users
     */
    public function index(Request $request)
    {
        $role = $request->query('role');

        $query = User::query();

        if ($role) {
            $query->role($role); // Filter users by role if provided
        }

        $users = $query->get()->map(function($user){
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first() // return first assigned role
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $users,
            'meta' => [
                'total_users' => $users->count(),
                'current_page' => 1,
                'total_pages' => 1
            ]
        ]);
    }

    /**
     * PATCH /api/users/{user}/role
     * Admin-only: update user role
     */
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['student', 'instructor', 'admin'])]
        ]);

        $roleName = $validated['role'];

        // Remove all previous roles
        $user->syncRoles([$roleName]);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $roleName
            ]
        ]);
    }
}
