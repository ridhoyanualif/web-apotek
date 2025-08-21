<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Discount;
use App\Models\Category;
use App\Traits\BarcodeGenerator;
use Illuminate\Support\Facades\Storage;
use App\Traits\HasBarcode;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    //
    use BarcodeGenerator;
    use HasBarcode;

    public function index()
    {
        $categories = Category::select('id', 'name', 'photo')->get();
        $products = Product::with('category', 'discount')->get();

        return view('admin.products.index', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'nullable',
            'name' => 'required|string|max:255|unique:products,name',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kadaluarsa' => 'nullable|date|after:now',
            'stok' => 'required|integer',
            'modal' => 'required|numeric',
            'harga_jual' => 'required|numeric|gt:modal',
            'kategori' => 'required|exists:categories,id',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'photos/products'; // 'photos/profiles'

        $file->storeAs($path, $filename, 'public');

        $barcode = $request->filled('barcode')
            ? (string)$request->barcode
            : $this->generateUniqueBarcode();

        Product::create([
            'barcode' => $barcode,
            'name' => $request->name,
            'photo' => $filename,
            'expired_date' => $request->kadaluarsa,
            'stock' => $request->stok,
            'modal' => $request->modal,
            'selling_price' => $request->harga_jual,
            'profit' => $request->harga_jual - $request->modal,
            'description' => $request->description,
            'fid_category' => $request->kategori,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function UnduhLabel()
    {
        $products = Product::with('category')->get();

        foreach ($products as $product) {
            if (empty($product->barcode)) {
                $product->barcode = $this->generateUniqueBarcode();
            }

            // Generate barcode image if not exists
            $barcodePath = 'barcodes/' . $product->barcode . '.png';
            if (!Storage::disk('public')->exists($barcodePath)) {
                $product->barcode_image = $this->generateBarcodeImage($product->barcode);
            } else {
                // $product->barcode_image = Storage::disk('public')->url($barcodePath);
                $product->barcode_image = Storage::disk('public')->get($barcodePath);
            }
        }

        $pdf = PDF::loadView('labels.product_labels', compact('products'));

        return $pdf->download('products_labels_' . now()->format('Y-m-d') . '.pdf');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::select('id', 'name')->get();
        $discounts = Discount::select('id', 'name', 'cut')->get();
        return view('admin.products.show', compact('product', 'categories', 'discounts'));
    }

    public function updatePhoto(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'photo' => 'image|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $product->getProductPhotoStoragePath(); // 'photos/categories'

        // Hapus foto lama jika ada
        if ($product->photo && Storage::disk('public')->exists($path . '/' . $product->photo)) {
            Storage::disk('public')->delete($path . '/' . $product->photo);
        }

        // Simpan file baru
        $file->storeAs($path, $filename, 'public');

        // Simpan hanya nama filenya ke DB
        $product->photo = $filename;
        $product->save();

        return redirect()->back()->with('success', 'Foto produk berhasil diubah.');
        // return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'name' => 'sometimes|string|max:255|unique:products,name,' . $id,
            'description' => 'sometimes|string',
            'kadaluarsa' => 'sometimes|date|after:now',
            'stok' => 'sometimes|integer',
            'modal' => 'sometimes|numeric',
            'harga_jual' => 'sometimes|numeric|gt:modal',
            'kategori' => 'sometimes|exists:categories,id',
            'potongan' => 'nullable|exists:discounts,id',
        ]);
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'expired_date' => $request->kadaluarsa,
            'stock' => $request->stok,
            'modal' => $request->modal ?? $product->modal,
            'selling_price' => $request->harga_jual,
            'profit' => $request->harga_jual - $request->modal,
            'fid_category' => $request->kategori,
        ]);

        if ($request->has('potongan')) {
            if ($request->filled('potongan')) {
                $discount = Discount::findOrFail($request->potongan);
                if (empty($product->selling_price_before)) {
                    $product->selling_price_before = $product->selling_price;
                }
                $product->fid_discount = $discount->id;
                $product->selling_price = $product->selling_price_before * (1 - ($discount->cut / 100));
            } else {
                $product->fid_discount = null;
                $product->selling_price = $product->selling_price_before ?? $product->selling_price;
                $product->selling_price_before = null;
            }
            $product->profit = $product->selling_price - $product->modal;
            $product->save();
        }
        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $path = $product->getProductPhotoStoragePath(); // 'photos/categories'
        if ($product->stock === 0) {
            // Hapus foto lama jika ada
            if ($product->photo && Storage::disk('public')->exists($path . '/' . $product->photo)) {
                Storage::disk('public')->delete($path . '/' . $product->photo);
            }
            $barcodePath = 'barcodes/' . $product->barcode . '.png';
            // Hapus barcode image jika ada
            if ($product->barcode && Storage::disk('public')->exists($barcodePath)) {
                Storage::disk('public')->delete($barcodePath);
            }
            $product->delete();
            return redirect()->back()->with('success', 'Produk berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Persediaan produk harus kosong');
        }
    }
}
