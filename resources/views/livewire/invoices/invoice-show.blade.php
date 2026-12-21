@php
    $ar = app()->getLocale() === 'ar';
    $isSale = $invoice->type === 'sale';
    $routePrefix = $isSale ? 'invoices' : 'purchases';
@endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ $invoice->number }} <span class="badge {{ $invoice->statusKey() }}" style="vertical-align:middle">{{ $invoice->statusLabel() }}</span></h1>
            <div class="sub">{{ $isSale ? ($ar ? 'فاتورة بيع' : 'Sales invoice') : ($ar ? 'فاتورة شراء' : 'Purchase invoice') }} · {{ ddate($invoice->date) }} · {{ $invoice->branch?->name() }}</div>
        </div>
        <div class="head-actions no-print">
            @if($invoice->status === 'draft' && auth()->user()->canWrite())
                <button class="btn" wire:click="post"><x-icon name="check" :size="15" /> {{ $ar ? 'ترحيل على الحسابات' : 'Post to ledger' }}</button>
                <a class="btn" href="{{ route($routePrefix.'.edit', $invoice) }}">{{ $ar ? 'تعديل' : 'Edit' }}</a>
            @endif
            <a href="{{ route($routePrefix.'.index') }}" class="btn">{{ $ar ? 'رجوع' : 'Back' }}</a>
            <button class="btn btn-primary" onclick="window.print()"><x-icon name="print" :size="15" /> {{ __('ui.print') }}</button>
        </div>
    </div>

    @if(session('ok'))
        <div class="alert ok mb-3 no-print"><x-icon name="check" :size="16" /> {{ session('ok') }}</div>
    @endif

    <div class="grid grid-2-1">
        <div class="stack">
            <div class="card">
                <div class="card-body">
                    <div class="between" style="align-items:flex-start;flex-wrap:wrap;gap:20px">
                        <div>
                            <div class="muted small">{{ $isSale ? __('ui.customer') : __('ui.supplier') }}</div>
                            <div style="font-size:16px;font-weight:800">{{ $invoice->partner?->name }}</div>
                            <div class="muted small">{{ $invoice->partner?->tax_number }} · {{ $invoice->partner?->phone }}</div>
                        </div>
                        <div style="text-align:end">
                            <div class="muted small">{{ $ar ? 'تاريخ الاستحقاق' : 'Due date' }}</div>
                            <div class="strong">{{ ddate($invoice->due_date) }}</div>
                        </div>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                        <tr>
                            <th>{{ $ar ? 'الوصف' : 'Description' }}</th>
                            <th class="num">{{ $ar ? 'الكمية' : 'Qty' }}</th>
                            <th class="num">{{ $ar ? 'السعر' : 'Price' }}</th>
                            <th class="num">{{ $ar ? 'خصم' : 'Disc.' }}</th>
                            <th class="num">{{ $ar ? 'ضريبة' : 'VAT' }}</th>
                            <th class="num">{{ $ar ? 'الصافي' : 'Net' }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($invoice->lines as $line)
                            <tr>
                                <td>
                                    <div style="font-weight:600">{{ $line->description }}</div>
                                    <div class="muted small">{{ $line->item?->code }} {{ $line->item ? '· '.$line->item->unit : '' }}</div>
                                </td>
                                <td class="num">{{ num($line->qty, 2) }}</td>
                                <td class="num">{{ money($line->unit_price) }}</td>
                                <td class="num">{{ money($line->discount) }}</td>
                                <td class="num">{{ money($line->tax_amount) }}</td>
                                <td class="num strong">{{ money($line->line_total) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">{{ $ar ? 'الإجمالي قبل الضريبة' : 'Subtotal' }}</td>
                            <td class="num">{{ money($invoice->subtotal - $invoice->discount_total) }}</td>
                        </tr>
                        <tr>
                            <td colspan="5">{{ $ar ? 'ضريبة القيمة المضافة' : 'VAT' }}</td>
                            <td class="num">{{ money($invoice->tax_total) }}</td>
                        </tr>
                        <tr>
                            <td colspan="5">{{ $ar ? 'الإجمالي المستحق' : 'Total' }}</td>
                            <td class="num" style="font-size:16px">{{ money($invoice->total) }}</td>
                        </tr>
                        <tr>
                            <td colspan="5">{{ __('ui.paid') }}</td>
                            <td class="num" style="color:var(--green)">{{ money($invoice->paid_total) }}</td>
                        </tr>
                        <tr>
                            <td colspan="5">{{ __('ui.due') }}</td>
                            <td class="num" style="color:{{ $invoice->due() > 0 ? 'var(--amber)' : 'var(--green)' }}">{{ money($invoice->due()) }}</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card no-print">
                <div class="card-head"><div class="card-title">{{ $ar ? 'تسجيل دفعة' : 'Record payment' }}</div></div>
                <div class="card-body">
                    @if($invoice->due() <= 0.009)
                        <div class="alert ok"><x-icon name="check" :size="16" /> {{ $ar ? 'الفاتورة مدفوعة بالكامل' : 'Invoice fully paid' }}</div>
                    @elseif(!auth()->user()->canWrite())
                        <div class="alert info">{{ $ar ? 'صلاحيتك للقراءة فقط' : 'Your role is read-only' }}</div>
                    @else
                        <div class="form-grid" style="align-items:end">
                            <div class="field">
                                <label>{{ $ar ? 'المبلغ' : 'Amount' }}</label>
                                <input class="input" type="number" step="0.01" wire:model="pay_amount">
                                @error('pay_amount') <span class="small" style="color:var(--red)">{{ $message }}</span> @enderror
                            </div>
                            <div class="field">
                                <label>{{ $ar ? 'الخزينة / البنك' : 'Cash / bank' }}</label>
                                <select class="input" wire:model="cash_account_id">
                                    @foreach($cashAccounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>{{ __('ui.date') }}</label>
                                <input class="input" type="date" wire:model="pay_date">
                            </div>
                            <div class="field">
                                <button class="btn btn-primary" wire:click="recordPayment"><x-icon name="check" :size="15" /> {{ $ar ? 'تسجيل الدفعة' : 'Record' }}</button>
                            </div>
                        </div>
                        <p class="hint mt-2">{{ $ar ? 'هيتعمل سند قبض/صرف وقيد يومية تلقائي، وتتحدث حالة الفاتورة.' : 'A voucher and journal entry are created automatically and the invoice status updates.' }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-head"><div class="card-title">{{ $ar ? 'القيد المحاسبي' : 'Journal entry' }}</div></div>
                <div class="card-body tight">
                    @if($invoice->journalEntry)
                        <div class="list-row">
                            <span class="list-avatar"><x-icon name="book" :size="15" /></span>
                            <span style="flex:1">
                                <a class="link" href="{{ route('journal.show', $invoice->journalEntry) }}">{{ $invoice->journalEntry->number }}</a>
                                <span class="muted small" style="display:block">{{ ddate($invoice->journalEntry->date) }}</span>
                            </span>
                        </div>
                        @foreach($invoice->journalEntry->lines as $line)
                            <div class="list-row" style="align-items:flex-start">
                                <span style="flex:1">
                                    <span style="display:block;font-size:12.6px">{{ $line->account?->code }} — {{ $line->account?->name() }}</span>
                                </span>
                                <span class="mono small" style="min-width:90px;text-align:end">{{ $line->debit > 0 ? money($line->debit) : '' }}</span>
                                <span class="mono small" style="min-width:90px;text-align:end;color:var(--muted)">{{ $line->credit > 0 ? money($line->credit) : '' }}</span>
                            </div>
                        @endforeach
                    @else
                        <div class="empty">{{ $ar ? 'مسودة - لم تُرحّل بعد' : 'Draft - not posted yet' }}</div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-head"><div class="card-title">{{ $ar ? 'الدفعات' : 'Payments' }}</div></div>
                <div class="card-body tight">
                    @forelse($invoice->payments as $payment)
                        <div class="list-row">
                            <span class="list-avatar"><x-icon name="wallet" :size="15" /></span>
                            <span style="flex:1">
                                <span style="display:block;font-size:12.8px;font-weight:700">{{ money($payment->amount) }}</span>
                                <span class="muted small">{{ ddate($payment->date) }} · {{ $payment->cashAccount?->name() }}</span>
                            </span>
                        </div>
                    @empty
                        <div class="empty">{{ $ar ? 'مفيش دفعات' : 'No payments yet' }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
