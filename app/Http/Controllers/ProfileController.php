<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'password_saat_ini' => 'required|min:8',
            'password_baru' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->password_saat_ini, $user->password)) {
            return back()->withErrors(['password_saat_ini' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }

    public function updatePhoto(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate([
            'profile_img' => 'image|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        $file = $request->file('profile_img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $user->getProfilePhotoStoragePath(); // 'photos/profiles'

        // Hapus foto lama jika ada
        if ($user->photo && Storage::disk('public')->exists($path . '/' . $user->photo)) {
            Storage::disk('public')->delete($path . '/' . $user->photo);
        }

        // Simpan file baru
        $file->storeAs($path, $filename, 'public');

        // Simpan hanya nama filenya ke DB
        $user->photo = $filename;
        $user->save();

        // return redirect()->back()->with('success', 'Foto profil berhasil diubah.');
        return redirect()->back();
    }

    // public function getProfilePhoto($id = null)
    // {
    //     $userId = $id ?? Auth::id();

    //     // Find the user
    //     $user = User::find($userId);

    //     if (!$user) {
    //         abort(404, 'User not found');
    //     }

    //     if (!$user->photo) {
    //         abort(404, 'No profile photo exists');
    //     }

    //     $filePath = $user->getProfilePhotoStoragePath() . '/' . $user->photo;
    //     $fullPath = storage_path('app/private/' . $filePath);

    //     if (!file_exists($fullPath)) {
    //         abort(404, 'File not found');
    //     }

    //     $headers = [
    //         'Content-Type' => mime_content_type($fullPath),
    //         'Content-Length' => filesize($fullPath),
    //         'Cache-Control' => 'private, max-age=3600'
    //     ];

    //     return response()->file($fullPath, $headers);
    // }

    public function deletePhoto()
    {
        $user = User::find(Auth::id());

        $path = $user->getProfilePhotoStoragePath(); // 'photos/profiles'

        if ($user->photo && Storage::disk('public')->exists($path . '/' . $user->photo)) {
            Storage::disk('public')->delete($path . '/' . $user->photo);
            $user->photo = null;
            $user->save();
        }

        return redirect()->back();
    }
}
