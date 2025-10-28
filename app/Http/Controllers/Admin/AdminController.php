<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function adminDashboard()
    {
        return view('admin.admin_dashboard');
    }

    //User Management Methods
    public function listUsers()
    {
        $users = User::orderBy('id', 'desc')->get();
        return view('admin.users_index', compact('users'));
    }

    // ➕ Create User Form
    public function createUser()
    {
        return view('admin.users_form', ['user' => null]);
    }

    // 💾 Store New User
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role_id'  => 'required|in:1,2,3',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'status'   => 'required|boolean',
            // 'profile_picture' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('password', 'profile_picture', 'password_confirmation');
        $data['password'] = Hash::make($request->password);
        $data['role_type'] = $this->getRoleName($request->role_id);

        // if ($request->hasFile('profile_picture')) {
        //     $data['profile_picture'] = $request->file('profile_picture')->store('profile_images', 'public');
        // }

        User::create($data);
        return redirect()->route('admin.users.list')->with('success', 'User created successfully!');
    }

    // ✏️ Edit User
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users_form', compact('user'));
    }

    // 🔁 Update User
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role_id'  => 'required|in:1,2,3',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'status'   => 'required|boolean',
            // 'profile_picture' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('password', 'profile_picture');
        $data['role_type'] = $this->getRoleName($request->role_id);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // if ($request->hasFile('profile_picture')) {
        //     if ($user->profile_picture) {
        //         Storage::disk('public')->delete($user->profile_picture);
        //     }
        //     $data['profile_picture'] = $request->file('profile_picture')->store('profile_images', 'public');
        // }

        $user->update($data);
        return redirect()->route('admin.users.list')->with('success', 'User updated successfully!');
    }

    // ❌ Delete User
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        // if ($user->profile_picture) {
        //     Storage::disk('public')->delete($user->profile_picture);
        // }
        $user->delete();

        return redirect()->route('admin.users.list')->with('success', 'User deleted successfully!');
    }

    // 🧩 Helper to get role name
    private function getRoleName($role_id)
    {
        return match ($role_id) {
            1 => 'Admin',
            2 => 'Pharmacist',
            3 => 'Staff',
            default => 'User',
        };
    }
}
