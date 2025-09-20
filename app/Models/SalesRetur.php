<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesRetur extends Model
{
    use HasFactory;
    protected $table = 'sales_retur';
    public $primaryKey = 'Sales_Retur_ID';
    public $timestamps = false;
}
