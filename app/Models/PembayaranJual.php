<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranJual extends Model
{
    use HasFactory;

    protected $table   = "sales_payment";
    public $primaryKey = 'pay_s_id';
    public $timestamps = false;
}
