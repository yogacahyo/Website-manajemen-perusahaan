<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $table        = 'Warehouses';
    public    $timestamps   = false;
    public    $primaryKey   = null;
    public    $incrementing = false;
}
