<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserController extends Controller
{
    public function index() {
        $users = User::with(['roles','store'])->orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create() {
        $roles  = Role::all();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.create', compact('roles','stores'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'store_id' => 'nullable|exists:stores,id',
        ]);
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'store_id' => $data['store_id'],
            'email_verified_at' => now(),
        ]);
        $user->assignRole($data['role']);
        return redirect()->route('admin.users.index')->with('success', __('messages.user_created'));
    }

    public function edit(User $user) {
        $roles  = Role::all();
        $stores = Store::where('is_active', true)->orderBy('name')->get();
        return view('admin.users.edit', compact('user','roles','stores'));
    }

    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'store_id' => 'nullable|exists:stores,id',
        ]);
        $user->update(array_filter([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'store_id' => $data['store_id'],
            'password' => $data['password'] ? Hash::make($data['password']) : null,
        ]));
        $user->syncRoles($data['role']);
        return redirect()->route('admin.users.index')->with('success', __('messages.user_updated'));
    }

    public function destroy(User $user) {
        abort_if($user->isSuperAdmin(), 403);
        $user->delete();
        return back()->with('success', __('messages.user_deleted'));
    }

    public function toggleStatus(User $user) {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', __('messages.user_toggled'));
    }

    public function assignAdmin(Request $request) {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::findOrFail($request->user_id);
        $user->syncRoles('admin');
        return back()->with('success', __('messages.role_assigned'));
    }
}
