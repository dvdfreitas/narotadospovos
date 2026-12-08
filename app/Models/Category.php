<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Pela ordem das colunas da tabela.
    protected $fillable = ['name', 'description', 'slug'];

    public function stories()
    {
        return $this->belongsToMany(Story::class);
    }
}
