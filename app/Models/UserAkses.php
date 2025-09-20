<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAkses extends Model
{
    use HasFactory;

    protected $table      = 'user_akses';
    public    $primaryKey = 'Akses_ID';
    public    $timestamps = false;
}
