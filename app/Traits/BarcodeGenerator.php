<?php

namespace App\Traits;

use App\Models\Product;

trait BarcodeGenerator
{
    private function generateUniqueBarcode(): string
    {
        do {
            $prefix = '20'; // Pastikan prefix adalah string
            $base = $prefix . str_pad((string) mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
            $sum = array_sum(array_map(
                fn($digit, $index) => $digit * ($index % 2 ? 3 : 1),
                str_split($base),
                array_keys(str_split($base))
            ));
            $barcode = $base . ((10 - ($sum % 10)) % 10);
        } while (Product::where('barcode', $barcode)->exists());

        return (string) $barcode; // Pastikan di-cast ke string
    }
}
