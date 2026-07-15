<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Book extends Model
{
    protected $fillable = [
        'book_name',
        'author',
        'date_of_publish',
        'category_id',
        'image',
        'pdf',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}