<?php

namespace App\Livewire\Invoices;

use App\Models\CashAccount;
use App\Models\Invoice;
use App\Services\Ledger;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class InvoiceShow extends Component
{
    public Invoice $invoice;

    public string $pay_amount = '';

    public ?int $cash_account_id = null;

    public string $pay_date = '';

    public function mount(Invoice $invoice)
    {
        $this->invoice = $invoice->load('lines.item', 'partner', 'branch', 'payments.cashAccount', 'journalEntry.lines.account');
        $this->pay_amount = (string) $this->invoice->due();
        $this->pay_date = now()->toDateString();
        $this->cash_account_id = CashAccount::orderBy('id')->value('id');
    }

    public function post()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        if ($this->invoice->status === 'draft') {
            $this->invoice->status = 'sent';
            $this->invoice->save();
            Ledger::postInvoice($this->invoice);
            session()->flash('ok', app()->getLocale() === 'ar' ? 'تم ترحيل الفاتورة' : 'Invoice posted');
        }
        $this->invoice->refresh()->load('journalEntry.lines.account');
    }

    public function recordPayment()
    {
        abort_unless(auth()->user()->canWrite(), 403);

        $this->validate([
            'pay_amount' => 'required|numeric|min:0.01',
            'cash_account_id' => 'required|exists:cash_accounts,id',
            'pay_date' => 'required|date',
        ]);

        if ((float) $this->pay_amount > $this->invoice->due() + 0.01) {
            $this->addError('pay_amount', app()->getLocale() === 'ar' ? 'المبلغ أكبر من المتبقي على الفاتورة' : 'Amount exceeds the remaining balance');

            return null;
        }

        Ledger::recordPayment($this->invoice, (float) $this->pay_amount, (int) $this->cash_account_id, $this->pay_date);
        $this->invoice->refresh()->load('payments.cashAccount', 'journalEntry.lines.account');
        $this->pay_amount = (string) $this->invoice->due();
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم تسجيل الدفعة وإنشاء سند القبض والقيد' : 'Payment recorded with voucher and journal entry');

        return null;
    }

    public function render()
    {
        return view('livewire.invoices.invoice-show', [
            'cashAccounts' => CashAccount::orderBy('id')->get(),
        ]);
    }
}
