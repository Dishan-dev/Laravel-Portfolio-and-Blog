<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mainblog extends Model
{
    use HasFactory;

    protected $table = 'mainblogs';

    protected $fillable = [
        'title',
        'content',
        'author',
        'image',
    ];
}
