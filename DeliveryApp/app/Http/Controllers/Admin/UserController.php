<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('admin/users/index', [
            'users' => User::query()
                ->when($request->search, function ($query, $search) {
                    $query->where(function ($q) use ($search): void {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
                })
                ->when($request->role, fn ($query, $role) => $query->where('role', $role))
                ->when($request->status !== null && $request->status !== '', fn ($query) => $query->where('status', (int) $request->status))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/users/create', [
            'roles' => Role::pluck('name')->toArray(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->getValidatedData($request);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'status' => $validated['status'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);
        $user->assignRole($validated['role']);
        return redirect()->route('admin.users.index')
        ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return Inertia::render('admin/users/edit', [
            'user' => $user,
            'roles' => Role::pluck('name')->toArray(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $this->getValidatedData($request, $user);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'status' => $validated['status'],
            'role' => $validated['role'],
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    private function getValidatedData(Request $request, ?User $user = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'.($user ? ','.$user->id : '')],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'role' => ['required', 'exists:roles,name'],
            'status' => ['required', 'integer'],
        ];

        if ($request->isMethod('post')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } elseif ($request->filled('password')) {
            $rules['password'] = ['string', 'min:8', 'confirmed'];
        }

        return $request->validate($rules);
    }
}

