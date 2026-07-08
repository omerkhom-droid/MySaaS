<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'language',
        'timezone',
        'date_format',
        'decimal_places',
        'currency_code',
        'multi_branch',
        'allow_negative_stock',
        'is_active',

        'quotation_prefix',
        'sales_prefix',
        'sales_return_prefix',
        'purchase_prefix',
        'purchase_return_prefix',
        'receipt_prefix',
        'payment_prefix',
        'journal_prefix',
        'transfer_prefix',
        'adjustment_prefix',
        'pos_prefix',

        'quotation_next_number',
        'sales_next_number',
        'sales_return_next_number',
        'purchase_next_number',
        'purchase_return_next_number',
        'receipt_next_number',
        'payment_next_number',
        'journal_next_number',
        'transfer_next_number',
        'adjustment_next_number',
        'pos_next_number',
    ];

    protected $casts = [
        'multi_branch' => 'boolean',
        'allow_negative_stock' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    
}