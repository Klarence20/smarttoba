<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS DI BAWAH INI
    protected $fillable = ['name', 'location', 'price'];
}
