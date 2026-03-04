<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['kode', 'nama'];

    public function items()
    {
        // Sebaliknya, Kategori ini punya banyak item
        return $this->belongsToMany(MasterItem::class, 'category_item', 'category_id', 'master_item_id');
    }
}
