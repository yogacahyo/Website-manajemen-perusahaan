<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranBeli extends Model
{
    use HasFactory;

    protected $table   = "order_payment";
    public $primaryKey = 'pay_o_id';
    public $timestamps = false;
}
