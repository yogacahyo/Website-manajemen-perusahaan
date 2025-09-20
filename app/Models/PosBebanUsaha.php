<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosBebanUsaha extends Model
{
    use HasFactory;

    protected $table = 'pos_beban_usaha';
    public $primaryKey = 'kode_beban';
    public $timestamps = false;
}
