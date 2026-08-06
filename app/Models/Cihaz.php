<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cihaz extends Model
{
    use HasFactory;

    protected $table = 'cihazlar';
    protected $fillable = ['isim'];
}
