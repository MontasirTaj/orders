<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account', ['user' => $request->user()]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $user->password = $validated['password']; // hashed via casts()
        $user->must_change_password = false;
        $user->save();

        return back()->with('success', __('تم تحديث كلمة المرور بنجاح'));
    }

    public function updatePhoto(Request $request)
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user = $request->user();
        $file = $validated['photo'];
        // Ensure avatars directory exists
        $dir = public_path('avatars');
        if (!\Illuminate\Support\Facades\File::exists($dir)) {
            \Illuminate\Support\Facades\File::makeDirectory($dir, 0755, true);
        }
        $ext = $file->getClientOriginalExtension();
        $filename = 'user-'.$user->id.'.'.$ext;
        $file->move($dir, $filename);
        $user->profile_photo_path = 'avatars/'.$filename;
        $user->save();

        return back()->with('success', __('تم تحديث الصورة الشخصية'));
    }
}
