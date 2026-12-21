<?php

namespace App\Livewire\Cash;

use App\Models\CashAccount;
use App\Models\Voucher;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class CashOverview extends Component
{
    use WithPagination;

    #[Url]
    public string $type = '';

    public function render()
    {
        $accounts = CashAccount::with('account', 'branch')->get()->map(fn ($c) => [
            'model' => $c,
            'name' => $c->name(),
            'type' => $c->type,
            'branch' => $c->branch?->name(),
            'balance' => $c->balance(),
            'bank' => $c->bank_name,
        ]);

        $vouchers = Voucher::with('partner', 'cashAccount')
            ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
            ->orderByDesc('date')->orderByDesc('id')->paginate(12);

        return view('livewire.cash.cash-overview', [
            'accounts' => $accounts,
            'vouchers' => $vouchers,
            'total' => $accounts->sum('balance'),
        ]);
    }
}
