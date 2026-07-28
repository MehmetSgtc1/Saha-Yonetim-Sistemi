<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Malzeme extends Model {
    use SoftDeletes;

    protected $table = 'malzemeler';
    protected $fillable = ['isim', 'stok_miktari', 'birim'];
}