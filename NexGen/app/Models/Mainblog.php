<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mainblog extends Model
{
    use HasFactory;

    protected $table = 'mainblogs1';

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
