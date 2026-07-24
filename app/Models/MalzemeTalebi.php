<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MalzemeTalebi extends Model
{
    use HasFactory;

    // 1. Laravel'in 's' takısı eklemesini ezip doğru tabloyu gösteriyoruz
    protected $table = 'malzeme_talepleri';

    // 2. Güvenlik için hangi alanların doldurulabileceğini belirtiyoruz (Mass Assignment)
    protected $guarded = []; 

    // 3. Talebi yapan personeli (User) bağlayan ilişki
    public function kullanici()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}