<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'is_posted' => 'bool',
    ];

    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function totalDebit(): float
    {
        return round((float) $this->lines->sum('debit'), 2);
    }

    public function totalCredit(): float
    {
        return round((float) $this->lines->sum('credit'), 2);
    }

    public function sourceLabel(): string
    {
        return match ($this->source_type) {
            'invoice_sale' => app()->getLocale() === 'ar' ? 'فاتورة بيع' : 'Sales invoice',
            'invoice_purchase' => app()->getLocale() === 'ar' ? 'فاتورة شراء' : 'Purchase invoice',
            'voucher_receipt' => app()->getLocale() === 'ar' ? 'سند قبض' : 'Receipt voucher',
            'voucher_payment' => app()->getLocale() === 'ar' ? 'سند صرف' : 'Payment voucher',
            default => app()->getLocale() === 'ar' ? 'قيد يدوي' : 'Manual entry',
        };
    }
}
