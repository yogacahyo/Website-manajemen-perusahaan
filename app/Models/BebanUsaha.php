<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BebanUsaha extends Model
{
    use HasFactory;

    protected $table = 'beban_usaha';
    public $primaryKey = 'Beban_Usaha_ID';
    public $timestamps = false;
}
