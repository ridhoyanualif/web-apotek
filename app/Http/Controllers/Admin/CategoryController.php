<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::select('id', 'photo', 'name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'photos/categories'; // 'photos/categories'

        $file->storeAs($path, $filename, 'public');

        Category::create([
            'photo' => $filename,
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name',
        ]);

        $category->name = $request->name;
        $category->save();

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function updatePhoto(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'photo' => 'image|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $category->getCategoryPhotoStoragePath(); // 'photos/categories'

        // Hapus foto lama jika ada
        if ($category->photo && Storage::disk('public')->exists($path . '/' . $category->photo)) {
            Storage::disk('public')->delete($path . '/' . $category->photo);
        }

        // Simpan file baru
        $file->storeAs($path, $filename, 'public');

        // Simpan hanya nama filenya ke DB
        $category->photo = $filename;
        $category->save();

        return redirect()->back()->with('success', 'Foto kategori berhasil diubah.');
        // return redirect()->back();
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return redirect()->back()->withErrors(['error' => 'Kategori tidak dapat dihapus karena masih memiliki produk.']);
        }

        $path = $category->getCategoryPhotoStoragePath(); // 'photos/categories'

        // Hapus foto lama jika ada
        if ($category->photo && Storage::disk('public')->exists($path . '/' . $category->photo)) {
            Storage::disk('public')->delete($path . '/' . $category->photo);
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}
