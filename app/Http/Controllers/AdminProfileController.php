<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminProfileController extends Controller
{
    public function viewProfile()
    {
        $userAdmins = User::orderBy('id')->paginate(10);

    
        return view ('dashboard-editView.Profile.listProfile',[
        'userAdmins' => $userAdmins
        ]);

    }
}
