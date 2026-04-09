<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
    * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        return Inertia::render('admin/roles/index', [
            'roles' => Role::with('permissions')
                ->when($request->search, function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(10)
                ->withQueryString()
                ->through(function ($role) {
                    $role->users_count = User::where('role', $role->name)->count();
                    return $role;
                }),
            'filters' => $request->only(['search']),
        ]);
    }

    /**
    * Show the form for creating a new resource.
    */
    public function create()
    {
        return Inertia::render('admin/roles/create', [
            'permissions' => Permission::latest()->get(),
        ]);
    }

    /**
    * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create(['name' => $request->name]);
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    /**
    * Show the form for editing the specified resource.
    */
    public function edit(Role $role)
    {
        return Inertia::render('admin/roles/edit', [
            'role' => $role->load('permissions'),
            'permissions' => Permission::latest()->get(),
        ]);

    }

    /**
    * Update the specified resource in storage.
    */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update(['name' => $request->name]);
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]);
        }
        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    /**
    * Remove the specified resource from storage.
    */
    public function destroy(Role $role)
    {
        // Check if any users have this role assigned
        $usersCount = User::where('role', $role->name)->count();

        if ($usersCount > 0) {
            return redirect()->route('admin.roles.index')
                ->with('error', "Cannot delete role '{$role->name}'. It is currently assigned to {$usersCount} user(s). Please reassign or remove these users first.");
        }

        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

}
