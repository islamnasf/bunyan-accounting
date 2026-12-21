<?php

namespace App\Livewire\Cash;

use App\Models\Branch;
use App\Models\CashAccount;
use App\Models\Partner;
use App\Models\Voucher;
use App\Services\Ledger;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class VoucherForm extends Component
{
    public string $type = 'receipt';

    public string $date = '';

    public ?int $partner_id = null;

    public ?int $cash_account_id = null;

    public ?int $branch_id = null;

    public string $amount = '';

    public string $method = 'cash';

    public string $reference = '';

    public string $notes = '';

    public function mount()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->date = now()->toDateString();
        $this->cash_account_id = CashAccount::orderBy('id')->value('id');
        $this->branch_id = Branch::orderBy('id')->value('id');
    }

    public function save()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->validate([
            'type' => 'required|in:receipt,payment',
            'date' => 'required|date',
            'cash_account_id' => 'required|exists:cash_accounts,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $voucher = Voucher::create([
            'number' => Ledger::nextNumber($this->type === 'receipt' ? 'RV' : 'PV', Voucher::class),
            'type' => $this->type,
            'date' => $this->date,
            'partner_id' => $this->partner_id ?: null,
            'cash_account_id' => $this->cash_account_id,
            'branch_id' => $this->branch_id,
            'amount' => $this->amount,
            'method' => $this->method,
            'reference' => $this->reference,
            'notes' => $this->notes,
            'created_by' => auth()->id(),
        ]);

        Ledger::postVoucher($voucher);

        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم إنشاء السند وترحيله' : 'Voucher created and posted');

        return redirect()->route('cash.index');
    }

    public function render()
    {
        return view('livewire.cash.voucher-form', [
            'cashAccounts' => CashAccount::orderBy('id')->get(),
            'partners' => Partner::orderBy('name')->get(),
            'branches' => Branch::orderBy('id')->get(),
        ]);
    }
}
