<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Book;
class Author extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        "name",
        "bio",
        "nationality"
    ];
    public function book(){
        return $this->hasMany(Book::class,'author_id');
    }
}
