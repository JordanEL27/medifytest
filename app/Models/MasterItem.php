<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    public function categories()
    {
        // Mengatakan bahwa Item ini punya banyak kategori melalui tabel category_item
        return $this->belongsToMany(Category::class, 'category_item', 'master_item_id', 'category_id');
    }
}
