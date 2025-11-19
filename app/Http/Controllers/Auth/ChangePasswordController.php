<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    //

    public function changePasswordView(){
        return view('dashboards.students.password.change-password');
    }

    public function changePassword(Request $request){
        $userId = Auth::id();
        $user = User::where('id',$userId)->first();
        if(Hash::check($request->oldPass, $user->password)){
                $user->password = Hash::make($request->newPass);
                $user->save();
            return redirect()->back()->with('success', 'Password changed successfully');
        }else{
             return redirect()->back()->with('error', 'Wrong password');
        }

    }
}
