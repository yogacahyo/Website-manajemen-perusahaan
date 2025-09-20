<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosPendapatan extends Model
{
    use HasFactory;

    protected $table = 'pos_pendapatan_usaha';
    public $primaryKey = 'kode_pendapatan';
    public $timestamps = false;

}
