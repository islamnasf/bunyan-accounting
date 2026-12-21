<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function cashAccount()
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function typeLabel(): string
    {
        $ar = $this->type === 'receipt';

        return app()->getLocale() === 'ar'
            ? ($ar ? 'سند قبض' : 'سند صرف')
            : ($ar ? 'Receipt' : 'Payment');
    }
}
