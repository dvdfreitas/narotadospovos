<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Need extends Model
{
    use HasFactory;

    // Pela ordem das colunas da tabela.
    protected $fillable = ['quantity', 'product_id', 'priority'];

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
