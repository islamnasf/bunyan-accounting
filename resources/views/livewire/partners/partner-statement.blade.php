@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ $ar ? 'كشف حساب' : 'Statement' }} — {{ $partner->name }}</h1>
            <div class="sub">{{ $partner->code }} · {{ $partner->phone }}</div>
        </div>
        <div class="head-actions no-print">
            <a href="{{ route('partners.index') }}" class="btn">{{ $ar ? 'رجوع' : 'Back' }}</a>
            <button class="btn btn-primary" onclick="window.print()"><x-icon name="print" :size="15" /> {{ __('ui.print') }}</button>
        </div>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ $ar ? 'من تاريخ' : 'From' }}</label><input type="date" class="input" wire:model.live="from"></div>
                <div class="field"><label>{{ $ar ? 'إلى تاريخ' : 'To' }}</label><input type="date" class="input" wire:model.live="to"></div>
                <div class="field"><label>&nbsp;</label><div class="pill">{{ $ar ? 'الرصيد الافتتاحي' : 'Opening' }}: {{ money($statement['opening']) }}</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="data">
                <thead><tr>
                    <th>{{ __('ui.date') }}</th>
                    <th>{{ $ar ? 'المستند' : 'Document' }}</th>
                    <th>{{ $ar ? 'البيان' : 'Description' }}</th>
                    <th class="num">{{ $ar ? 'مدين' : 'Debit' }}</th>
                    <th class="num">{{ $ar ? 'دائن' : 'Credit' }}</th>
                    <th class="num">{{ $ar ? 'الرصيد' : 'Balance' }}</th>
                </tr></thead>
                <tbody>
                <tr>
                    <td colspan="5" class="muted">{{ $ar ? 'رصيد افتتاحي' : 'Opening balance' }}</td>
                    <td class="num strong">{{ money($statement['opening']) }}</td>
                </tr>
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
                <tfoot><tr>
                    <td colspan="5">{{ $ar ? 'الرصيد الختامي' : 'Closing balance' }}</td>
                    <td class="num">{{ money($statement['closing']) }}</td>
                </tr></tfoot>
            </table>
        </div>
    </div>
</div>
