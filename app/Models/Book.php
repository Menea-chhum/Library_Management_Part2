<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $primaryKey = 'book_id';

    
protected $fillable = [
    'ISBN',
    'Category',
    'Title',
    'Author',
    'year',
    'quantity',
    'shelf',
];


    // A book can have many borrowing records
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
