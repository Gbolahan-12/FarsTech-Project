<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class ProfileController extends Controller
{
    
public function edit()
{
    $user = FacadesAuth::user();
    $profile = $user->profile;

    return match ($user->access) {
        'student' => view('profile.edit-student', compact('profile')),
        'admin' => view('profile.edit-admin', compact('profile')),
        'instructor' => view('profile.edit-instructor', compact('profile')),
        default => abort(403, 'Unauthorized'),
    };
}


    public function update(Request $request)
{
    $data = $request->validate([
        'first_name' => ["nullable","string","max:255"], // i tried to use array here
        'last_name'  => 'nullable|string|max:50',
        'phone'      => 'nullable|string|max:255',
        'address'    => 'nullable|string|max:255',
        'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $user = Auth::user();

    // Get existing profile or create a new one
    $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

    // Assign all validated fields to the profile
    $profile->first_name = $data['first_name'] ?? null;
    $profile->last_name  = $data['last_name'] ?? null;
    $profile->phone      = $data['phone'] ?? null;
    $profile->address    = $data['address'] ?? null;

    // Handle image upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $fileExtension = $image->extension();

        // Delete old image if exists
        if ($profile->image && file_exists(public_path($profile->image))) {
            unlink(public_path($profile->image));
        }

        $fileName = 'profile_' . time() . '.' . $fileExtension;
        $uploadPath = public_path('uploads/profiles');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $image->move($uploadPath, $fileName);
        $profile->image = 'uploads/profiles/' . $fileName;
    }

    $profile->save();

    return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
}

}
