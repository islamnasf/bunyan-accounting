<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_total' => 'decimal:2',
    ];

    public const STATUSES = ['draft', 'sent', 'partial', 'paid', 'overdue'];

    public function lines()
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function scopeSales($q)
    {
        return $q->where('type', 'sale');
    }

    public function scopePurchases($q)
    {
        return $q->where('type', 'purchase');
    }

    public function scopePosted($q)
    {
        return $q->where('status', '!=', 'draft');
    }


    public function recalc(): void
    {
        $this->loadMissing('lines');
        $subtotal = 0.0;
        $discount = 0.0;
        $tax = 0.0;

        foreach ($this->lines as $line) {
            $gross = round((float) $line->qty * (float) $line->unit_price, 2);
            $net = round($gross - (float) $line->discount, 2);
            $lineTax = round($net * (float) $line->tax_rate / 100, 2);

            $line->line_total = $net;
            $line->tax_amount = $lineTax;
            $line->save();

            $subtotal += $gross;
            $discount += (float) $line->discount;
            $tax += $lineTax;
        }

        $this->subtotal = round($subtotal, 2);
        $this->discount_total = round($discount, 2);
        $this->tax_total = round($tax, 2);
        $this->total = round($subtotal - $discount + $tax, 2);
        $this->save();
    }

    public function due(): float
    {
        return round((float) $this->total - (float) $this->paid_total, 2);
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'draft'
            && $this->due() > 0.009
            && $this->due_date
            && $this->due_date->lt(now()->startOfDay());
    }

    public function statusLabel(): string
    {
        $labels = [
            'ar' => ['draft' => 'مسودة', 'sent' => 'مرسلة', 'partial' => 'مدفوعة جزئيًا', 'paid' => 'مدفوعة', 'overdue' => 'متأخرة'],
            'en' => ['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partially paid', 'paid' => 'Paid', 'overdue' => 'Overdue'],
        ];
        $status = $this->isOverdue() ? 'overdue' : $this->status;

        return $labels[app()->getLocale()][$status] ?? $status;
    }

    public function statusKey(): string
    {
        return $this->isOverdue() ? 'overdue' : $this->status;
    }
}
