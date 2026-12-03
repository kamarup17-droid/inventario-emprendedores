<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        User::create($request->validated()); // la contraseña se encripta sola

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        // Si la contraseña viene vacía, se conserva la actual
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        // El administrador no puede quitarse a sí mismo el rol (evita quedarse sin acceso)
        if ($user->is($request->user())) {
            $data['role'] = $user->role;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return redirect()->route('users.index')->with('error', 'No puedes eliminar tu propio usuario.');
        }

        if ($user->sales()->exists() || $user->stockMovements()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'No se puede eliminar: el usuario tiene ventas o movimientos registrados.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}