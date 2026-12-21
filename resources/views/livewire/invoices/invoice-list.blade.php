@php
    $ar = app()->getLocale() === 'ar';
    $isSale = $this->type === 'sale';
    $routePrefix = $isSale ? 'invoices' : 'purchases';
@endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ $isSale ? __('ui.sales_invoices') : __('ui.purchase_invoices') }}</h1>
            <div class="sub">{{ $isSale ? ($ar ? 'فواتير البيع وترحيلها التلقائي على حساب العملاء والإيرادات والضريبة' : 'Sales invoices with automatic posting to AR, revenue and VAT') : ($ar ? 'فواتير المشتريات وترحيلها على الموردين والمشتريات والضريبة' : 'Purchase invoices posted to AP, purchases and VAT') }}</div>
        </div>
        <div class="head-actions">
            @if(auth()->user()->canWrite())
                <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary"><x-icon name="plus" :size="15" /> {{ $ar ? 'فاتورة جديدة' : 'New invoice' }}</a>
            @endif
        </div>
    </div>

    @if(session('ok'))
        <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div>
    @endif

    <div class="card">
        <div class="card-head">
            <div class="search">
                <x-icon name="search" :size="16" />
                <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $ar ? 'ابحث برقم الفاتورة أو اسم الجهة...' : 'Search by number or party...' }}">
            </div>
            <select class="input" style="max-width:170px" wire:model.live="status">
                <option value="">{{ $ar ? 'كل الحالات' : 'All statuses' }}</option>
                <option value="draft">{{ $ar ? 'مسودة' : 'Draft' }}</option>
                <option value="sent">{{ $ar ? 'مرسلة' : 'Sent' }}</option>
                <option value="partial">{{ $ar ? 'مدفوعة جزئيًا' : 'Partially paid' }}</option>
                <option value="paid">{{ $ar ? 'مدفوعة' : 'Paid' }}</option>
                <option value="overdue">{{ $ar ? 'متأخرة' : 'Overdue' }}</option>
            </select>
            <select class="input" style="max-width:190px" wire:model.live="branch">
                <option value="">{{ $ar ? 'كل الفروع' : 'All branches' }}</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}">{{ $b->name() }}</option>
                @endforeach
            </select>
            <span style="flex:1"></span>
            <span class="badge neutral">{{ $invoices->total() }} {{ $ar ? 'فاتورة' : 'invoices' }}</span>
        </div>

        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>{{ __('ui.number') }}</th>
                    <th>{{ $isSale ? __('ui.customer') : __('ui.supplier') }}</th>
                    <th>{{ __('ui.date') }}</th>
                    <th>{{ $ar ? 'الفرع' : 'Branch' }}</th>
                    <th class="num">{{ __('ui.total') }}</th>
                    <th class="num">{{ __('ui.paid') }}</th>
                    <th class="num">{{ __('ui.due') }}</th>
                    <th>{{ __('ui.status') }}</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><a class="link mono" href="{{ route($routePrefix.'.show', $invoice) }}">{{ $invoice->number }}</a></td>
                        <td style="min-width:190px">
                            <div style="font-weight:600">{{ $invoice->partner?->name }}</div>
                            <div class="muted small nowrap">{{ $invoice->partner?->phone }}</div>
                        </td>
                        <td class="muted nowrap">{{ ddate($invoice->date) }}</td>
                        <td class="muted nowrap">{{ $invoice->branch?->name() }}</td>
                        <td class="num strong">{{ money($invoice->total) }}</td>
                        <td class="num">{{ money($invoice->paid_total) }}</td>
                        <td class="num {{ $invoice->due() > 0.01 ? 'strong' : 'muted' }}">{{ money($invoice->due()) }}</td>
                        <td><span class="badge {{ $invoice->statusKey() }}">{{ $invoice->statusLabel() }}</span></td>
                        <td class="nowrap">
                            @if($invoice->status === 'draft' && auth()->user()->canWrite())
                                <button class="btn btn-sm" wire:click="markSent({{ $invoice->id }})">{{ $ar ? 'ترحيل' : 'Post' }}</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">{{ __('ui.no_data') }}</td></tr>
                @endforelse
                </tbody>
                @if($invoices->count())
                <tfoot>
                    <tr>
                        <td colspan="4">{{ $ar ? 'إجمالي الصفحة' : 'Page total' }}</td>
                        <td class="num">{{ money($totals->total) }}</td>
                        <td class="num">{{ money($totals->paid) }}</td>
                        <td class="num">{{ money($totals->total - $totals->paid) }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <div class="pagination">{{ $invoices->links() }}</div>
    </div>
</div>
