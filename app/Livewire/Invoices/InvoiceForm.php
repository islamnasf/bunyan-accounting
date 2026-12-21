<?php

namespace App\Livewire\Invoices;

use App\Models\Branch;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Partner;
use App\Services\Ledger;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class InvoiceForm extends Component
{
    public ?Invoice $invoice = null;

    public string $type = 'sale';

    public ?int $partner_id = null;

    public ?int $branch_id = null;

    public string $date = '';

    public string $due_date = '';

    public string $status = 'sent';

    public string $notes = '';

    public array $lines = [];

    public function mount(?Invoice $invoice = null)
    {
        $this->type = str_contains(request()->route()->getName() ?? '', 'purchases') ? 'purchase' : 'sale';
        abort_unless(auth()->user()->canWrite(), 403);

        if ($invoice && $invoice->exists) {
            $this->invoice = $invoice;
            $this->type = $invoice->type;
            $this->partner_id = $invoice->partner_id;
            $this->branch_id = $invoice->branch_id;
            $this->date = $invoice->date->toDateString();
            $this->due_date = optional($invoice->due_date)->toDateString() ?? '';
            $this->status = $invoice->status;
            $this->notes = (string) $invoice->notes;
            foreach ($invoice->lines as $line) {
                $this->lines[] = [
                    'item_id' => $line->item_id,
                    'description' => $line->description,
                    'qty' => (float) $line->qty,
                    'unit_price' => (float) $line->unit_price,
                    'discount' => (float) $line->discount,
                    'tax_rate' => (float) $line->tax_rate,
                ];
            }
        } else {
            $this->date = now()->toDateString();
            $this->due_date = now()->addDays(30)->toDateString();
            $this->branch_id = Branch::orderBy('id')->value('id');
            $this->lines = [$this->blankLine()];
        }
    }

    private function blankLine(): array
    {
        return ['item_id' => null, 'description' => '', 'qty' => 1, 'unit_price' => 0, 'discount' => 0, 'tax_rate' => (float) config('bunyan.vat_rate')];
    }

    public function addLine()
    {
        $this->lines[] = $this->blankLine();
    }

    public function removeLine(int $index)
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
        if (count($this->lines) === 0) {
            $this->lines = [$this->blankLine()];
        }
    }

    public function updatedLines($value, $key)
    {
        $parts = explode('.', (string) $key);
        if (count($parts) === 2 && $parts[1] === 'item_id' && $value) {
            $item = Item::find($value);
            if ($item) {
                $index = (int) $parts[0];
                $this->lines[$index]['description'] = $item->name_ar;
                $this->lines[$index]['unit_price'] = $this->type === 'sale' ? (float) $item->sale_price : (float) $item->cost_price;
            }
        }
    }

    public function save()
    {
        abort_unless(auth()->user()->canWrite(), 403);

        $this->validate([
            'partner_id' => 'required|exists:partners,id',
            'branch_id' => 'required|exists:branches,id',
            'date' => 'required|date',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'required|string',
            'lines.*.qty' => 'required|numeric|min:0.001',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.tax_rate' => 'required|numeric|min:0|max:100',
        ]);

        if ($this->invoice && $this->invoice->status !== 'draft') {
            session()->flash('err', app()->getLocale() === 'ar' ? 'الفواتير المرحّلة لا تُعدّل.' : 'Posted invoices cannot be edited.');

            return null;
        }

        $invoice = $this->invoice ?? new Invoice();
        $invoice->fill([
            'type' => $this->type,
            'partner_id' => $this->partner_id,
            'branch_id' => $this->branch_id,
            'date' => $this->date,
            'due_date' => $this->due_date ?: null,
            'status' => $this->status === 'draft' ? 'draft' : 'sent',
            'notes' => $this->notes,
            'created_by' => auth()->id(),
        ]);

        if (! $invoice->number) {
            $prefix = $this->type === 'sale' ? 'INV' : 'PUR';
            $invoice->number = Ledger::nextNumber($prefix, Invoice::class);
        }

        $invoice->save();
        $invoice->lines()->delete();

        foreach ($this->lines as $line) {
            $invoice->lines()->create([
                'item_id' => $line['item_id'] ?: null,
                'description' => $line['description'],
                'qty' => $line['qty'],
                'unit_price' => $line['unit_price'],
                'discount' => $line['discount'] ?: 0,
                'tax_rate' => $line['tax_rate'] ?: 0,
            ]);
        }

        $invoice->recalc();
        $invoice = $invoice->refresh();

        if ($invoice->status !== 'draft') {
            Ledger::postInvoice($invoice);
        }

        $route = $this->type === 'sale' ? 'invoices.show' : 'purchases.show';

        return redirect()->route($route, $invoice);
    }

    public function render()
    {
        $totals = ['subtotal' => 0.0, 'discount' => 0.0, 'tax' => 0.0, 'total' => 0.0];
        foreach ($this->lines as $line) {
            $gross = round(((float) ($line['qty'] ?? 0)) * ((float) ($line['unit_price'] ?? 0)), 2);
            $net = round($gross - (float) ($line['discount'] ?? 0), 2);
            $tax = round($net * ((float) ($line['tax_rate'] ?? 0)) / 100, 2);
            $totals['subtotal'] += $gross;
            $totals['discount'] += (float) ($line['discount'] ?? 0);
            $totals['tax'] += $tax;
        }
        $totals['total'] = round($totals['subtotal'] - $totals['discount'] + $totals['tax'], 2);

        return view('livewire.invoices.invoice-form', [
            'partners' => Partner::query()
                ->when($this->type === 'sale', fn ($q) => $q->customers(), fn ($q) => $q->suppliers())
                ->orderBy('name')->get(),
            'branches' => Branch::orderBy('id')->get(),
            'items' => Item::orderBy('code')->get(),
            'totals' => $totals,
        ]);
    }
}
