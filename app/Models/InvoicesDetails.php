<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoicesDetails extends Model
{
    use HasFactory;
//    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'invoice_id',
        'product',
        'status',
        'section',
        'value_status',
        'note',
        'user',
        'payment_date'
    ];

}
