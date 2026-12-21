<?php

namespace App\Livewire\Invoices;

use App\Models\Branch;
use App\Models\Invoice;
use App\Models\Partner;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class InvoiceList extends Component
{
    use WithPagination;

    public string $type = 'sale';

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $branch = '';

    public function mount(?string $type = null)
    {
        $this->type = str_contains(request()->route()->getName() ?? '', 'purchases') ? 'purchase' : 'sale';
    }

    public function updating($field)
    {
        if (in_array($field, ['search', 'status', 'branch'], true)) {
            $this->resetPage();
        }
    }

    public function markSent(int $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        abort_unless(auth()->user()->canWrite(), 403);

        if ($invoice->status === 'draft') {
            $invoice->status = 'sent';
            $invoice->save();
            \App\Services\Ledger::postInvoice($invoice);
            session()->flash('ok', app()->getLocale() === 'ar' ? 'تم ترحيل الفاتورة على الحسابات' : 'Invoice posted to the ledger');
        }
    }

    public function render()
    {
        $query = Invoice::query()->with('partner', 'branch')->where('type', $this->type);

        if ($this->search !== '') {
            $term = '%'.$this->search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('number', 'like', $term)
                    ->orWhereHas('partner', fn ($p) => $p->where('name', 'like', $term));
            });
        }

        if ($this->status === 'overdue') {
            $query->where('status', '!=', 'draft')->whereRaw('total - paid_total > 0.01')->whereDate('due_date', '<', now()->toDateString());
        } elseif ($this->status !== '') {
            $query->where('status', $this->status);
        }

        if ($this->branch !== '') {
            $query->where('branch_id', $this->branch);
        }

        $totals = (clone $query)->selectRaw('COALESCE(SUM(total),0) as total, COALESCE(SUM(paid_total),0) as paid')->first();

        return view('livewire.invoices.invoice-list', [
            'invoices' => $query->orderByDesc('date')->orderByDesc('id')->paginate(14),
            'branches' => Branch::orderBy('id')->get(),
            'totals' => $totals,
        ]);
    }
}
