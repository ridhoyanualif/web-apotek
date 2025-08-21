<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    //
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role', 'photo')
            ->where('id', '!=', Auth::user()->id)
            ->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,kasir',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'), // default password
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show($id)
    {
        $user = User::select('id', 'name', 'email', 'role', 'photo')->get()->where('id', $id)->first();
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|in:admin,kasir',
        ]);

        $user->fill($validated)->save();

        return redirect()->back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function updatePassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'password_baru' => 'required|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->is_logged_in == true) {
            return redirect()->back()->withErrors(['user' => 'Pengguna sedang aktif. Tidak dapat menghapus pengguna yang sedang aktif.']);
        }

        if ($user->id === Auth::id()) {
            return redirect()->back()->withErrors(['user' => 'Tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->photo) {
            $path = $user->getProfilePhotoStoragePath();
            if (Storage::disk('public')->exists($path . '/' . $user->photo)) {
                Storage::disk('public')->delete($path . '/' . $user->photo);
            }
        }

        $user->delete();
        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function updatePhoto(Request $request, $id)
    {
        $user = User::findOrFail($id);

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

    public function deletePhoto($id)
    {
        $user = User::findOrFail($id);

        $path = $user->getProfilePhotoStoragePath(); // 'photos/profiles'

        if ($user->photo && Storage::disk('public')->exists($path . '/' . $user->photo)) {
            Storage::disk('public')->delete($path . '/' . $user->photo);
            $user->photo = null;
            $user->save();
        }

        return redirect()->back();
    }
}
