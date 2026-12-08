<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    /** @use HasFactory<\Database\Factories\PersonFactory> */
    use HasFactory;

    // Pela ordem das colunas da tabela.
    protected $fillable = ['name', 'username', 'email', 'birth_date', 'phone', 'photo', 'description'];
}
