<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $primaryKey = 'member_id';

    protected $fillable = [
        'fullname',
        'phone_number',
        'address',
    ];

    // A member can have many borrowing records
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }
}
