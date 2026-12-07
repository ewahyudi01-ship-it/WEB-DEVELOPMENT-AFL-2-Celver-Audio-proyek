<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminProfileController extends Controller
{
    public function viewProfile()
    {
        $userAdmins = User::orderBy('id')->paginate(10);

        return view('dashboard-editView.Profile.listProfile', [
            'userAdmins' => $userAdmins
        ]);
    }

    public function edit(User $userAdmin)
    {
        return view('dashboard-editView.Profile.updateProfile', [
            'userAdmin' => $userAdmin
        ]);
    }

    public function update(Request $request, User $userAdmin)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userAdmin->id,
            'password' => 'required|string|max:100',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $userAdmin->update($data);

        return redirect()->route('profile-route');
    }
}