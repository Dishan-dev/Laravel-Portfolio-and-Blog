<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'content1',
        'subtitle1',
        'content2',
        'content3',
        'subtitle2',
        'content4',
        'author',
        'image',
    ];
}
