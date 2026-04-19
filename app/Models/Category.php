<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $hidden = ['id'];
    protected $fillable = [
        'name',
    ];

    // Relacionamento
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}