<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    public function index() {
        Gate::authorize('read_role');
        return view('admin.roles.index');
    }

    public function create() {
        Gate::authorize('create_role');
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create_role');
        $request->validate([
            'name' => 'required|unique:roles,name'
        ]);
        Role::create(['name' => $request->name]);
        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'El rol ha sido creado correctamente.',
        ]);
        return redirect()->route('admin.roles.index');
    }

    public function show(Role $role) {
        Gate::authorize('read_role');
        return view('admin.roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        Gate::authorize('update_role');
        if ($role->id <= 4) {
            session()->flash('swal', [
                'icon' => 'error',
                'title' => 'Mmm...',
                'text' => 'Este rol está restringido.',
            ]);
            return view('admin.roles.index');
        }
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        Gate::authorize('update_role');
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id
        ]);
        $role->update(['name' => $request->name]);
        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'El rol ha sido actualizado correctamente.',
        ]);
        return redirect()->route('admin.roles.edit', $role);
    }

    public function destroy(Role $role)
    {
        Gate::authorize('delete_role');
        if ($role->id <= 4) {
            session()->flash('swal', [
                'icon' => 'error',
                'title' => 'Mmm...',
                'text' => 'Este rol está restringido.',
            ]);
            return view('admin.roles.index');
        }
        
        $role->delete();
        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'El rol ha sido eliminado correctamente.',
        ]);
        return redirect()->route('admin.roles.index');
    }
}
