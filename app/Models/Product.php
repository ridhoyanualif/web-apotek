<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'barcode',
        'name',
        'photo',
        'expired_date',
        'stock',
        'modal',
        'selling_price',
        'selling_price_before',
        'profit',
        'fid_category',
        'fid_discount',
        'description',
    ];

    public function getProductPhotoStoragePath()
    {
        return 'photos/products';
    }

    // Relasi ke Category (one-to-many / many-to-one)
    public function category()
    {
        return $this->belongsTo(Category::class, 'fid_category', 'id');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'product_id', 'id');
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class, 'fid_discount', 'id');
    }
}
