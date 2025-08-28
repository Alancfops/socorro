<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jogo extends Model
{
    protected $fillable = ['titulo', 'midia', 'preco', 'estoque'];
}

