<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','description','sku','price','stock','category_id'];

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
