<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Discount;
use App\Models\Product;

class DiscountController extends Controller
{
    //
    public function index()
    {
        $discounts = Discount::select('id', 'name', 'description', 'cut', 'start_datetime', 'end_datetime')
            ->orderBy('created_at', 'desc')
            ->get();
        $products = Product::select('id', 'name', 'fid_category')->get();
        return view('admin.discounts.index', compact('discounts', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:225',
            'description' => 'nullable|string|max:500',
            'cut' => 'required|numeric|min:0|max:100',
            'start_datetime' => 'required|date|after_or_equal:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'produk' => 'required|array',
            'produk.*' => 'exists:products,id',
        ]);

        $discount = Discount::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'cut' => $validated['cut'],
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $validated['end_datetime'],
        ]);

        // Update products
        Product::whereIn('id', $validated['produk'])
            ->each(function ($product) use ($discount) {
                $originalPrice = $product->selling_price;
                $discountedPrice = $originalPrice * (1 - ($discount->cut / 100));

                $product->update([
                    'fid_discount' => $discount->id,
                    'selling_price_before' => $originalPrice,
                    'selling_price' => $discountedPrice,
                    'profit' => $discountedPrice - $product->modal,
                ]);
            });

        return redirect()->back()->with('success', 'Potongan berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $discount = Discount::findOrFail($id);
        $request->validate([
            'name' => 'sometimes|string|max:225',
            'description' => 'sometimes|nullable|string|max:500',
            'cut' => 'sometimes|numeric|min:0|max:100',
            'start_datetime' => 'sometimes|date|after_or_equal:now',
            'end_datetime' => 'sometimes|date|after:start_datetime',
        ]);
        $discount->update([
            'name' => $request->name,
            'description' => $request->description,
            'cut' => $request->cut,
            'start_datetime' => $request->start_datetime,
            'end_datetime' => $request->end_datetime,
        ]);

        $products = Product::where('fid_discount', $discount->id)->get();
        foreach ($products as $product) {
            $originalPrice = $product->selling_price_before;
            $discountedPrice = $originalPrice * (1 - ($discount->cut / 100));
            $product->update([
                'selling_price' => $discountedPrice,
                'profit' => $discountedPrice - $product->modal,
            ]);
        }
        return redirect()->back()->with('success', 'Potongan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $discount = Discount::findOrFail($id);
        $products = Product::where('fid_discount', $discount->id)->get();
        foreach ($products as $product) {
            $product->update([
                'selling_price' => $product->selling_price_before,
                'selling_price_before' => null,
                'fid_discount' => null,
                'profit' => $product->selling_price_before - $product->modal,
            ]);
        }
        $discount->delete();
        return redirect()->back()->with('success', 'Potongan berhasil dihapus');
    }
}
