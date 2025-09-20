<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modules extends Model
{
    use HasFactory;

    protected $table= 'modules';
    public    $primaryKey = 'Modul_ID';
    public    $timestamps = false;
}
