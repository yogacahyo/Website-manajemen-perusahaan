<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendapatanUsaha extends Model
{
    protected $table = 'pendapatan_usaha';
    public $primaryKey = 'Pendapatan_Usaha_ID';
    public $timestamps = false;
}
