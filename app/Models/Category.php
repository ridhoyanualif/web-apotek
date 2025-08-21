<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'photo',
    ];

    public function getCategoryPhotoStoragePath()
    {
        return 'photos/categories';
    }

    // Relasi ke Product (one-to-many)
    public function products()
    {
        return $this->hasMany(Product::class, 'fid_category', 'id');
    }
}

