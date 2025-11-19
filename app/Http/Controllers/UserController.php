<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Optional: Prevent deleting admins
        if ($user->access === 'admin') {
            return redirect()->back()->with('error', 'Cannot delete admin user.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function suspendUser($id){
        $exactUser = User::where('id',$id)->first();

        if($exactUser->status === 'suspended'){
            return redirect()->back()->with('error', 'This user has already been suspended');

        }else{
            $exactUser->update([
            'status' => 'suspended'
        ]);
            return redirect()->back()->with('success', 'User suspended successfully');

        };

    }

    public function activateUser($id){
        $exactUser = User::where('id',$id)->first();

        if($exactUser->status === 'active'){
            return redirect()->back()->with('error', 'This user has already been activated');

        }else{
            $exactUser->update([
            'status' => 'active'
        ]);
            return redirect()->back()->with('success', 'User activate successfully');

        };

    }
}
