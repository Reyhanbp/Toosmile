<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.users.index', [
            'title' => 'Data Admin',
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.users.form', [
            'title' => 'Tambah Admin',
            'user' => new User(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()->route('admin-users.index')->with('status', __('Admin account created successfully.'));
    }

    public function edit(User $admin_user): View
    {
        return view('pages.admin.users.form', [
            'title' => 'Edit Admin',
            'user' => $admin_user,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, User $admin_user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$admin_user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (filled($validated['password'] ?? null)) {
            $admin_user->password = $validated['password'];
        }

        $admin_user->name = $validated['name'];
        $admin_user->email = $validated['email'];
        $admin_user->save();

        return redirect()->route('admin-users.index')->with('status', __('Admin account updated successfully.'));
    }

    public function destroy(User $admin_user): RedirectResponse
    {
        if ($admin_user->is(auth()->user())) {
            return back()->withErrors(['admin' => __('You cannot delete the account you are currently using.')]);
        }

        if (User::count() <= 1) {
            return back()->withErrors(['admin' => __('At least one admin account must remain.')]);
        }

        $admin_user->delete();

        return redirect()->route('admin-users.index')->with('status', __('Admin account deleted successfully.'));
    }
}
