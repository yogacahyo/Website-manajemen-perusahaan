<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderReturDet extends Model
{
    use HasFactory;
    protected $table = 'order_retur_details';
    public $primaryKey = 'Order_Retur_Details_ID';
    public $timestamps = false;
}

