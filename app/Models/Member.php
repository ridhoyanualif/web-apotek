<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'telephone',
        'point',
        'status',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'fid_member', 'id');
    }
}
