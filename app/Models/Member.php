<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Borrowing;

class Member extends Model
{
    /** @use HasFactory<\Database\Factories\MemberFactory> */
    use HasFactory;

    protected $fillable = [
        "name",
        "email",
        "whatsApp_number",
        "address",
        "membership_data",
        "status",
    ];

    protected $casts = [
        "membership_data"=>"data"
    ];
    public function borrowing(){
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowing(){
        return $this->borrowing()->where('status','borrowed');
            }
}
