<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $guarded = [];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'is_active' => 'bool',
    ];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }

    public function scopeCustomers($q)
    {
        return $q->whereIn('type', ['customer', 'both']);
    }

    public function scopeSuppliers($q)
    {
        return $q->whereIn('type', ['supplier', 'both']);
    }

    public function balance(): float
    {
        $invoiced = (float) $this->invoices()->where('status', '!=', 'draft')->sum('total');
        $paid = (float) $this->invoices()->sum('paid_total');

        return round($invoiced - $paid, 2);
    }
}
