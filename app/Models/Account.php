<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_group' => 'bool',
        'is_active' => 'bool',
    ];

    public const TYPES = ['asset', 'liability', 'equity', 'revenue', 'expense'];

    public function name(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id')->orderBy('code');
    }

    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }

    public function scopePostable($q)
    {
        return $q->where('is_group', false);
    }

    public function typeLabel(): string
    {
        $labels = [
            'ar' => ['asset' => 'أصول', 'liability' => 'التزامات', 'equity' => 'حقوق ملكية', 'revenue' => 'إيرادات', 'expense' => 'مصروفات'],
            'en' => ['asset' => 'Assets', 'liability' => 'Liabilities', 'equity' => 'Equity', 'revenue' => 'Revenue', 'expense' => 'Expenses'],
        ];

        return $labels[app()->getLocale()][$this->type] ?? $this->type;
    }
}
