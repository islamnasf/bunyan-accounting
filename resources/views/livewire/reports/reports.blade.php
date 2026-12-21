@php
    $ar = app()->getLocale() === 'ar';
    $tabs = [
        'trial-balance' => $ar ? 'ميزان المراجعة' : 'Trial balance',
        'profit-loss' => $ar ? 'الأرباح والخسائر' : 'Profit & loss',
        'balance-sheet' => $ar ? 'الميزانية العمومية' : 'Balance sheet',
        'vat' => $ar ? 'ضريبة القيمة المضافة' : 'VAT report',
        'statement' => $ar ? 'كشف حساب عميل' : 'Customer statement',
    ];
@endphp
<div>
    <div class="page-head">
        <div><h1>{{ $tabs[$type] }}</h1><div class="sub">{{ $ar ? 'تقارير مالية مبنية على القيود المرحّلة' : 'Financial reports built from posted entries' }}</div></div>
        <div class="head-actions no-print"><button class="btn btn-primary" onclick="window.print()"><x-icon name="print" :size="15" /> {{ __('ui.print') }}</button></div>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-head" style="flex-wrap:wrap;gap:8px">
            <div class="tabs" style="flex-wrap:wrap">
                @foreach($tabs as $key => $label)
                    <a class="tab {{ $type === $key ? 'active' : '' }}" href="{{ route('reports.show', $key) }}">{{ $label }}</a>
                @endforeach
            </div>
            <span style="flex:1"></span>
            <input type="date" class="input" style="max-width:155px" wire:model.live="from">
            <input type="date" class="input" style="max-width:155px" wire:model.live="to">
            @if($type === 'statement')
                <select class="input" style="max-width:220px" wire:model.live="partner_id">
                    @foreach($partners as $partner)<option value="{{ $partner->id }}">{{ $partner->name }}</option>@endforeach
                </select>
            @endif
        </div>
    </div>

    @if($type === 'trial-balance')
        <div class="card">
            <div class="table-wrap">
                <table class="data">
                    <thead><tr>
                        <th>{{ $ar ? 'الحساب' : 'Account' }}</th>
                        <th class="num">{{ $ar ? 'رصيد افتتاحي' : 'Opening' }}</th>
                        <th class="num">{{ $ar ? 'حركة مدين' : 'Debit' }}</th>
                        <th class="num">{{ $ar ? 'حركة دائن' : 'Credit' }}</th>
                        <th class="num">{{ $ar ? 'رصيد ختامي' : 'Closing' }}</th>
                    </tr></thead>
                    <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td><span class="mono muted">{{ $row['account']->code }}</span> {{ $row['account']->name() }}</td>
                            <td class="num">{{ money($row['opening']) }}</td>
                            <td class="num">{{ money($row['debit']) }}</td>
                            <td class="num">{{ money($row['credit']) }}</td>
                            <td class="num strong">{{ money($row['closing']) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr>
                        <td>{{ $ar ? 'الإجمالي' : 'Total' }}</td>
                        <td class="num">{{ money(collect($rows)->sum('opening')) }}</td>
                        <td class="num">{{ money(collect($rows)->sum('debit')) }}</td>
                        <td class="num">{{ money(collect($rows)->sum('credit')) }}</td>
                        <td class="num">{{ money(collect($rows)->sum('closing')) }}</td>
                    </tr></tfoot>
                </table>
            </div>
        </div>
    @elseif($type === 'profit-loss')
        <div class="card">
            <div class="card-body">
                <div class="section-title">{{ $ar ? 'الإيرادات' : 'Revenue' }}</div>
                <table class="data">
                    @foreach($pl['revenues'] as $row)
                        <tr><td>{{ $row['account']->code }} — {{ $row['account']->name() }}</td><td class="num">{{ money($row['amount']) }}</td></tr>
                    @endforeach
                    <tr><td class="strong">{{ $ar ? 'إجمالي الإيرادات' : 'Total revenue' }}</td><td class="num strong">{{ money($pl['total_revenue']) }}</td></tr>
                </table>
                <div class="section-title mt-4">{{ $ar ? 'المصروفات' : 'Expenses' }}</div>
                <table class="data">
                    @foreach($pl['expenses'] as $row)
                        <tr><td>{{ $row['account']->code }} — {{ $row['account']->name() }}</td><td class="num">{{ money($row['amount']) }}</td></tr>
                    @endforeach
                    <tr><td class="strong">{{ $ar ? 'إجمالي المصروفات' : 'Total expenses' }}</td><td class="num strong">{{ money($pl['total_expense']) }}</td></tr>
                    <tr><td class="strong" style="font-size:15px">{{ $ar ? 'صافي الربح' : 'Net profit' }}</td><td class="num" style="font-size:16px;color:{{ $pl['net'] >= 0 ? 'var(--green)' : 'var(--red)' }}">{{ money($pl['net']) }}</td></tr>
                </table>
            </div>
        </div>
    @elseif($type === 'balance-sheet')
        <div class="grid grid-2">
            <div class="card"><div class="card-head"><div class="card-title">{{ $ar ? 'الأصول' : 'Assets' }}</div><span style="flex:1"></span><span class="badge gold">{{ money($bs['total_assets']) }}</span></div>
                <div class="card-body tight">
                    @foreach($bs['assets'] as $row)
                        <div class="list-row"><span style="flex:1"><span class="mono muted small">{{ $row['account']->code }}</span> {{ $row['account']->name() }}</span><span class="mono small strong">{{ money($row['amount']) }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="card"><div class="card-head"><div class="card-title">{{ $ar ? 'الالتزامات وحقوق الملكية' : 'Liabilities & equity' }}</div><span style="flex:1"></span><span class="badge gold">{{ money($bs['total_liabilities_equity']) }}</span></div>
                <div class="card-body tight">
                    @foreach($bs['liabilities'] as $row)
                        <div class="list-row"><span style="flex:1"><span class="mono muted small">{{ $row['account']->code }}</span> {{ $row['account']->name() }}</span><span class="mono small strong">{{ money($row['amount']) }}</span></div>
                    @endforeach
                    @foreach($bs['equity'] as $row)
                        <div class="list-row"><span style="flex:1"><span class="mono muted small">{{ $row['account']->code }}</span> {{ $row['account']->name() }}</span><span class="mono small strong">{{ money($row['amount']) }}</span></div>
                    @endforeach
                    <div class="list-row"><span style="flex:1">{{ $ar ? 'أرباح الفترة' : 'Period profit' }}</span><span class="mono small strong">{{ money($bs['profit']) }}</span></div>
                </div>
            </div>
        </div>
    @elseif($type === 'vat')
        <div class="grid grid-3">
            <div class="card kpi"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'ض.ق.م مخرجات (مبيعات)' : 'Output VAT' }}</span><span class="chip"><x-icon name="invoice" :size="18" /></span></div><div class="kpi-value">{{ money($vat['output']) }}</div><div class="kpi-foot">{{ $ar ? 'وعاء ضريبي ' : 'Taxable base ' }}{{ money($vat['sales_base']) }}</div></div>
            <div class="card kpi teal"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'ض.ق.م مدخلات (مشتريات)' : 'Input VAT' }}</span><span class="chip"><x-icon name="cart" :size="18" /></span></div><div class="kpi-value">{{ money($vat['input']) }}</div><div class="kpi-foot">{{ $ar ? 'وعاء ضريبي ' : 'Taxable base ' }}{{ money($vat['purchase_base']) }}</div></div>
            <div class="card kpi amber"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'الصافي المستحق للمصلحة' : 'Net VAT payable' }}</span><span class="chip"><x-icon name="dollar" :size="18" /></span></div><div class="kpi-value">{{ money($vat['net']) }}</div><div class="kpi-foot">{{ $ar ? 'عن الفترة المحددة' : 'For the selected period' }}</div></div>
        </div>
    @elseif($type === 'statement' && $statement)
        <div class="card">
            <div class="card-head"><div class="card-title">{{ $ar ? 'الرصيد الافتتاحي' : 'Opening balance' }}: {{ money($statement['opening']) }}</div><span style="flex:1"></span><span class="badge gold">{{ $ar ? 'الختامي' : 'Closing' }}: {{ money($statement['closing']) }}</span></div>
            <div class="table-wrap">
                <table class="data">
                    <thead><tr><th>{{ __('ui.date') }}</th><th>{{ $ar ? 'المستند' : 'Document' }}</th><th>{{ $ar ? 'البيان' : 'Description' }}</th><th class="num">{{ $ar ? 'مدين' : 'Debit' }}</th><th class="num">{{ $ar ? 'دائن' : 'Credit' }}</th><th class="num">{{ $ar ? 'الرصيد' : 'Balance' }}</th></tr></thead>
                    <tbody>
                    @forelse($statement['rows'] as $row)
                        <tr>
                            <td class="muted nowrap">{{ ddate($row['date']) }}</td>
                            <td class="mono">{{ $row['ref'] }}</td>
                            <td>{{ $row['label'] }}</td>
                            <td class="num">{{ $row['debit'] ? money($row['debit']) : '-' }}</td>
                            <td class="num">{{ $row['credit'] ? money($row['credit']) : '-' }}</td>
                            <td class="num strong">{{ money($row['balance']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">{{ __('ui.no_data') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
