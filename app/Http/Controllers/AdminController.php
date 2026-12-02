<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all(); 
        return view('admin.dashboard', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Вы не можете изменить свою собственную роль.');
        }

        $request->validate([
            'role' => 'required|in:user,author,manager,admin',
        ]);

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Роль успешно обновлена на ' . $request->role);
    }

    public function toggleBlock(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Вы не можете заблокировать самого себя.');
        }

        $currentStatus = $user->status ?? 'active';
        $user->status = ($currentStatus === 'active') ? 'blocked' : 'active';
        $user->save();

        $msg = $user->status === 'active' ? 'Пользователь разблокирован.' : 'Пользователь заблокирован.';
        return back()->with('success', $msg);
    }
}