<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoices extends Model
{
    use HasFactory;
    use softDeletes;


protected $fillable = [
    'invoice_number',
    'invoice_date',
    'due_date',
    'product',
    'section_id',
    'amount_collection',
    'amount_commission',
    'discount',
    'value_vat',
    'rate_vat',
    'total',
    'status',
    'value_status',
    'note',
    'payment_date',
];

public function sections()
{
    return$this->belongsTo(Section::class, 'section_id');
}

    public function attachments(){
        return $this->hasMany(InvoicesAttachments::class, 'invoice_id');
    }

    public function details()
    {
        return $this->hasMany(InvoicesDetails::class , 'invoice_id');
    }

}
