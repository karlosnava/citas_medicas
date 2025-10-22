<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index() {
        Gate::authorize('read_user');
        return view('admin.users.index');
    }

    public function create() {
        Gate::authorize('create_user');
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create_user');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'document' => 'required|string|min:8|max:12|unique:users',
            'phone' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:40',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::create($data);
        $user->roles()->attach($data['role_id']);

        if ($user->hasRole('Paciente'))
        {
            $patient = $user->patient()->create([]);
            return redirect()->route('admin.patients.edit', $patient)->with('swal', [
                'icon' => 'success',
                'title' => '¡Bien hecho!',
                'text' => 'El paciente ha sido creado correctamente.',
            ]);
        }

        if ($user->hasRole('Doctor'))
        {
            $doctor = $user->doctor()->create([]);
            return redirect()->route('admin.doctors.edit', $doctor)->with('swal', [
                'icon' => 'success',
                'title' => '¡Bien hecho!',
                'text' => 'El doctor ha sido creado correctamente.',
            ]);
        }

        return redirect()->route('admin.users.index')->with('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'El usuario ha sido creado correctamente.',
        ]);
    }

    public function show(User $user)
    {
        Gate::authorize('read_user');
        return view('admin.users.show');
    }

    public function edit(User $user)
    {
        Gate::authorize('update_user');
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update_user');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'document' => 'nullable|string|min:8|max:12|unique:users,document,' . $user->id,
            'phone' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:40',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->update($data);

        if ($request->password) {
            $user->password = bcrypt($request->password);
            $user->save();
        }

        $user->roles()->sync($data['role_id']);
        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'Todo correcto',
            'text' => 'El usuario fue actualizado correctamente.',
        ]);
        return redirect()->route('admin.users.edit', $user);
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete_user');
        $user->roles()->detach();
        $user->delete();
        session()->flash('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'El usuario ha sido eliminado correctamente.',
        ]);
        return redirect()->route('admin.users.index');
    }
}
