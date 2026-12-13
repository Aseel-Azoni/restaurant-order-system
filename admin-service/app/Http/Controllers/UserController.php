<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('role')
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('name', 'like', "%$s%")
                      ->orWhere('email', 'like', "%$s%");
                });
            })
            ->when($request->role_id, fn ($q, $r) => $q->where('role_id', $r))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('id')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('id')->get();

        return view('users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', __('app.user_created'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('id')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // the admin can't change their own role by mistake
        if ($user->id === auth()->id()) {
            $data['role_id'] = $user->role_id;
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', __('app.user_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', __('app.cannot_delete_self'));
        }

        $user->tokens()->delete();
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', __('app.user_deleted'));
    }
}
