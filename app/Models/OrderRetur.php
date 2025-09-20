<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderRetur extends Model
{
    use HasFactory;
    protected $table = 'order_retur';
    public $primaryKey = 'Order_Retur_ID';
    public $timestamps = false;
}
