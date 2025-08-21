<?php

namespace App\Traits;

use Picqer\Barcode\BarcodeGeneratorPNG;
use Illuminate\Support\Facades\Storage;

trait HasBarcode
{
    /**
     * Generate barcode image and return storage path
     */

    public function generateBarcodeImage(string $barcode): string
    {
        $generator = new BarcodeGeneratorPNG();
        $barcodeImage = $generator->getBarcode($barcode, $generator::TYPE_CODE_128);

        $filename = 'barcodes/' . $barcode . '.png';
        Storage::disk('public')->put($filename, $barcodeImage);

        return Storage::url($filename);
    }

    public function getBarcodeImageAttribute()
    {
        if (empty($this->barcode)) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($this->generateBarcodeContent($this->barcode));
    }

    /**
     * Generate barcode image content (raw PNG data)
     */
    public function generateBarcodeContent(string $barcode): string
    {
        $generator = new BarcodeGeneratorPNG();
        return $generator->getBarcode($barcode, $generator::TYPE_CODE_128);
    }
}
