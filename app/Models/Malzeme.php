<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Malzeme extends Model {
    protected $table = 'malzemeler';
    protected $fillable = ['isim', 'stok_miktari', 'birim'];
}