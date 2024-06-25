<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    use HasFactory;

    protected $table = 'blogs1';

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

    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }
}
