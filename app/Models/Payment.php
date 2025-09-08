<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Events\PaymentAdded;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['personal_id', 'payment_method', 'amount','currency','payment_date','reference'];
    public function personal()
    {
        return $this->belongsTo(Personal::class, 'personal_id', 'cedula');
    }
}
