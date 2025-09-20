<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReturDet extends Model
{
    use HasFactory;
    protected $table = 'sales_retur_details';
    public $primaryKey = 'Sales_Retur_Details_ID';
    public $timestamps = false;
}
