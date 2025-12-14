<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // 👇 AÑADE ESTA PARTE PARA AUTORIZAR LOS CAMPOS 👇
    protected $fillable = [
        'title', 
        'content', 
        'is_published'
    ];
}
