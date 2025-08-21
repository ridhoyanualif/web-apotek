<?php

namespace App\Observers;

use App\Models\Product;
use App\Traits\BarcodeGenerator;
use App\Traits\HasBarcode;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    use BarcodeGenerator;
    use HasBarcode;

    public function created(Product $product): void
    {
        //
    }

    public function creating(Product $product)
    {
        if (empty($product->barcode)) {
            $product->barcode = (string) $this->generateUniqueBarcode(); // Cast ke string
            $product->barcode_image = $this->generateBarcodeImage($product->barcode);
        }
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        //
    }
}
