@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ $entry->number }}</h1><div class="sub">{{ ddate($entry->date) }} · {{ $entry->sourceLabel() }} · {{ $entry->branch?->name() }}</div></div>
        <div class="head-actions no-print">
            <a href="{{ route('journal.index') }}" class="btn">{{ $ar ? 'رجوع' : 'Back' }}</a>
            <button class="btn btn-primary" onclick="window.print()"><x-icon name="print" :size="15" /> {{ __('ui.print') }}</button>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><div class="card-title">{{ $entry->description }}</div></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>{{ $ar ? 'الحساب' : 'Account' }}</th><th>{{ $ar ? 'البيان' : 'Note' }}</th><th class="num">{{ $ar ? 'مدين' : 'Debit' }}</th><th class="num">{{ $ar ? 'دائن' : 'Credit' }}</th></tr></thead>
                <tbody>
                @foreach($entry->lines as $line)
                    <tr>
                        <td><span class="mono muted">{{ $line->account?->code }}</span> — {{ $line->account?->name() }}</td>
                        <td class="muted">{{ $line->description }}</td>
                        <td class="num strong">{{ $line->debit > 0 ? money($line->debit) : '-' }}</td>
                        <td class="num strong">{{ $line->credit > 0 ? money($line->credit) : '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr>
                    <td colspan="2">{{ $ar ? 'الإجمالي' : 'Total' }}</td>
                    <td class="num">{{ money($entry->totalDebit()) }}</td>
                    <td class="num">{{ money($entry->totalCredit()) }}</td>
                </tr></tfoot>
            </table>
        </div>
    </div>
</div>
