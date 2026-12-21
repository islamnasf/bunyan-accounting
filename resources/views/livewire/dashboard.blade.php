@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ $ar ? 'لوحة التحكم' : 'Dashboard' }}</h1>
            <div class="sub">{{ $ar ? 'نظرة سريعة على أداء الشركة — محدّثة لحظيًا من القيود المرحّلة' : 'Live view of company performance, straight from posted entries' }}</div>
        </div>
        <div class="head-actions">
            <a href="{{ route('invoices.create') }}" class="btn btn-primary"><x-icon name="plus" :size="15" /> {{ $ar ? 'فاتورة بيع جديدة' : 'New sales invoice' }}</a>
            <a href="{{ route('purchases.create') }}" class="btn"><x-icon name="cart" :size="15" /> {{ $ar ? 'فاتورة شراء' : 'Purchase invoice' }}</a>
        </div>
    </div>

    <div class="grid grid-4">
        <div class="card kpi">
            <div class="kpi-top">
                <span class="kpi-label">{{ $ar ? 'إيراد الشهر (ج.م)' : 'Revenue this month (EGP)' }}</span>
                <span class="chip"><x-icon name="dollar" :size="18" /></span>
            </div>
            <div class="kpi-value">{{ money($pl['total_revenue'], false) }}</div>
            <div class="kpi-foot">
                @if(!is_null($monthDelta))
                    <span class="delta {{ $monthDelta >= 0 ? 'up' : 'down' }}">{{ $monthDelta >= 0 ? '+' : '' }}{{ $monthDelta }}%</span>
                @endif
                <span>{{ $ar ? 'مقارنة بالشهر السابق' : 'vs last month' }}</span>
            </div>
        </div>

        <div class="card kpi teal">
            <div class="kpi-top">
                <span class="kpi-label">{{ $ar ? 'صافي الربح — الشهر (ج.م)' : 'Net profit (EGP)' }}</span>
                <span class="chip"><x-icon name="chart" :size="18" /></span>
            </div>
            <div class="kpi-value" style="color: {{ $pl['net'] >= 0 ? 'var(--green)' : 'var(--red)' }}">{{ money($pl['net'], false) }}</div>
            <div class="kpi-foot">{{ $ar ? 'إيرادات ' : 'Revenue ' }}{{ money($pl['total_revenue']) }} · {{ $ar ? 'مصروفات ' : 'Expenses ' }}{{ money($pl['total_expense']) }}</div>
        </div>

        <div class="card kpi blue">
            <div class="kpi-top">
                <span class="kpi-label">{{ $ar ? 'مستحقات العملاء (ج.م)' : 'Receivables (EGP)' }}</span>
                <span class="chip"><x-icon name="users" :size="18" /></span>
            </div>
            <div class="kpi-value">{{ money($receivables, false) }}</div>
            <div class="kpi-foot">{{ $receivableCount }} {{ $ar ? 'فاتورة مفتوحة' : 'open invoices' }}</div>
        </div>

        <div class="card kpi red">
            <div class="kpi-top">
                <span class="kpi-label">{{ $ar ? 'متأخرات (ج.م)' : 'Overdue (EGP)' }}</span>
                <span class="chip"><x-icon name="warn" :size="18" /></span>
            </div>
            <div class="kpi-value" style="color:var(--red)">{{ money($overdueTotal, false) }}</div>
            <div class="kpi-foot">{{ $overdueCount }} {{ $ar ? 'فاتورة تجاوزت تاريخ الاستحقاق' : 'invoices past due' }}</div>
        </div>
    </div>

    <div class="grid grid-2-1 mt-3">
        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ $ar ? 'الإيرادات والمصروفات — آخر ٦ شهور' : 'Revenue & expenses — last 6 months' }}</div>
                <span class="spacer" style="flex:1"></span>
                <div class="legend">
                    <span><i style="background:var(--gold)"></i>{{ $ar ? 'إيراد' : 'Revenue' }}</span>
                    <span><i style="background:var(--blue)"></i>{{ $ar ? 'مصروف' : 'Expense' }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="bar-chart">
                    @foreach($chart as $row)
                        <div class="bar-col">
                            <div class="bars">
                                <div class="bar rev" style="height: {{ max(2, round($row['revenue'] / $chartMax * 100)) }}%" title="{{ money($row['revenue']) }}"></div>
                                <div class="bar exp" style="height: {{ max(2, round($row['expense'] / $chartMax * 100)) }}%" title="{{ money($row['expense']) }}"></div>
                            </div>
                            <div class="bar-label">{{ $row['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><div class="card-title">{{ $ar ? 'أعمار المستحقات' : 'Receivables aging' }}</div></div>
            <div class="card-body stack" style="gap:16px">
                @php
                    $agingTotal = max(1, array_sum($aging));
                    $labels = [
                        'd0_30' => $ar ? '٠–٣٠ يوم' : '0-30 days',
                        'd31_60' => $ar ? '٣١–٦٠ يوم' : '31-60 days',
                        'd61_90' => $ar ? '٦١–٩٠ يوم' : '61-90 days',
                        'd90' => $ar ? 'أكثر من ٩٠ يوم' : '90+ days',
                    ];
                @endphp
                @foreach($aging as $key => $amount)
                    <div>
                        <div class="between" style="margin-bottom:6px">
                            <span class="small" style="color:var(--text-2)">{{ $labels[$key] }}</span>
                            <span class="small mono strong">{{ money($amount) }}</span>
                        </div>
                        <div class="progress"><span style="width: {{ round($amount / $agingTotal * 100) }}%; background: {{ $key === 'd90' ? 'var(--red)' : ($key === 'd61_90' ? 'var(--amber)' : 'linear-gradient(90deg,var(--gold),var(--gold-2))') }}"></span></div>
                    </div>
                @endforeach
                <div class="divider"></div>
                <div class="between">
                    <span class="small muted">{{ $ar ? 'مستحق للموردين' : 'Payables' }}</span>
                    <span class="strong mono">{{ money($payables) }}</span>
                </div>
                <div class="between">
                    <span class="small muted">{{ $ar ? 'ض.ق.م مستحقة هذا الشهر' : 'VAT due this month' }}</span>
                    <span class="strong mono">{{ money($vat['net']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-2-1 mt-3">
        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ $ar ? 'أحدث الفواتير' : 'Latest invoices' }}</div>
                <span style="flex:1"></span>
                <a href="{{ route('invoices.index') }}" class="link small">{{ $ar ? 'عرض الكل' : 'View all' }}</a>
            </div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>{{ __('ui.number') }}</th>
                        <th>{{ $ar ? 'الجهة' : 'Party' }}</th>
                        <th>{{ __('ui.date') }}</th>
                        <th class="num">{{ __('ui.total') }}</th>
                        <th>{{ __('ui.status') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($recent as $invoice)
                        <tr>
                            <td><a class="link mono" href="{{ route($invoice->type === 'sale' ? 'invoices.show' : 'purchases.show', $invoice) }}">{{ $invoice->number }}</a></td>
                            <td>{{ $invoice->partner?->name }}</td>
                            <td class="muted">{{ ddate($invoice->date) }}</td>
                            <td class="num strong">{{ money($invoice->total) }}</td>
                            <td><span class="badge {{ $invoice->statusKey() }}">{{ $invoice->statusLabel() }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><div class="card-title">{{ $ar ? 'أكبر العملاء' : 'Top customers' }}</div></div>
            <div class="card-body tight">
                @foreach($topCustomers as $customer)
                    <div class="list-row">
                        <span class="list-avatar">{{ mb_substr($customer->name, 0, 1) }}</span>
                        <span style="flex:1;min-width:0">
                            <span style="display:block;font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $customer->name }}</span>
                            <span style="display:block;font-size:11.4px;color:var(--muted)">{{ $customer->phone }}</span>
                        </span>
                        <span class="mono small strong">{{ money($customer->revenue) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-2 mt-3">
        <div class="card">
            <div class="card-head">
                <div class="card-title" style="color:var(--red)">{{ $ar ? 'فواتير متأخرة' : 'Overdue invoices' }}</div>
                <span style="flex:1"></span>
                <a href="{{ route('invoices.index') }}" class="link small">{{ $ar ? 'كل الفواتير' : 'All invoices' }}</a>
            </div>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>{{ __('ui.number') }}</th>
                        <th>{{ __('ui.customer') }}</th>
                        <th>{{ $ar ? 'الاستحقاق' : 'Due date' }}</th>
                        <th class="num">{{ __('ui.due') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($overdueInvoices as $invoice)
                        <tr>
                            <td><a class="link mono" href="{{ route('invoices.show', $invoice) }}">{{ $invoice->number }}</a></td>
                            <td>{{ $invoice->partner?->name }}</td>
                            <td class="muted">{{ ddate($invoice->due_date) }}</td>
                            <td class="num strong" style="color:var(--red)">{{ money($invoice->due()) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">{{ $ar ? 'مفيش متأخرات' : 'No overdue invoices' }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ $ar ? 'الخزائن والبنوك' : 'Cash & banks' }}</div>
                <span style="flex:1"></span>
                <span class="badge gold">{{ money($cashTotal) }}</span>
            </div>
            <div class="card-body tight">
                @foreach($cashAccounts as $account)
                    <div class="list-row">
                        <span class="list-avatar"><x-icon :name="$account['type'] === 'bank' ? 'building' : 'wallet'" :size="15" /></span>
                        <span style="flex:1;min-width:0">
                            <span style="display:block;font-size:13px;font-weight:700">{{ $account['name'] }}</span>
                            <span style="display:block;font-size:11.4px;color:var(--muted)">{{ $account['branch'] }}</span>
                        </span>
                        <span class="mono small strong">{{ money($account['balance']) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
