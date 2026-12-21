@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ __('ui.cash') }}</h1><div class="sub">{{ $ar ? 'أرصدة الخزائن والبنوك وسندات القبض والصرف' : 'Cash and bank balances with receipts and payments' }}</div></div>
        @if(auth()->user()->canWrite())
            <div class="head-actions">
                <a class="btn" href="{{ route('cash.voucher.create') }}?type=receipt"><x-icon name="plus" :size="15" /> {{ $ar ? 'سند قبض' : 'Receipt' }}</a>
                <a class="btn" href="{{ route('cash.voucher.create') }}?type=payment"><x-icon name="plus" :size="15" /> {{ $ar ? 'سند صرف' : 'Payment' }}</a>
            </div>
        @endif
    </div>

    <div class="grid grid-4 mb-3">
        @foreach($accounts as $account)
            <div class="card kpi {{ $account['type'] === 'bank' ? 'blue' : 'teal' }}">
                <div class="kpi-top">
                    <span class="kpi-label">{{ $account['name'] }}</span>
                    <span class="chip"><x-icon :name="$account['type'] === 'bank' ? 'building' : 'wallet'" :size="18" /></span>
                </div>
                <div class="kpi-value">{{ money($account['balance']) }}</div>
                <div class="kpi-foot">{{ $account['branch'] }}{{ $account['bank'] ? ' · '.$account['bank'] : '' }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-head">
            <div class="card-title">{{ $ar ? 'السندات' : 'Vouchers' }}</div>
            <span style="flex:1"></span>
            <div class="tabs">
                <button class="tab {{ $type === '' ? 'active' : '' }}" wire:click="$set('type','')">{{ __('ui.all') }}</button>
                <button class="tab {{ $type === 'receipt' ? 'active' : '' }}" wire:click="$set('type','receipt')">{{ $ar ? 'قبض' : 'Receipts' }}</button>
                <button class="tab {{ $type === 'payment' ? 'active' : '' }}" wire:click="$set('type','payment')">{{ $ar ? 'صرف' : 'Payments' }}</button>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr>
                    <th>{{ __('ui.number') }}</th><th>{{ $ar ? 'النوع' : 'Type' }}</th><th>{{ __('ui.date') }}</th>
                    <th>{{ $ar ? 'الجهة' : 'Party' }}</th><th>{{ $ar ? 'الخزينة' : 'Cash account' }}</th>
                    <th class="num">{{ $ar ? 'المبلغ' : 'Amount' }}</th>
                </tr></thead>
                <tbody>
                @forelse($vouchers as $voucher)
                    <tr>
                        <td class="mono"><a class="link" href="{{ route('journal.show', $voucher->journal_entry_id ?? 0) }}">{{ $voucher->number }}</a></td>
                        <td><span class="badge {{ $voucher->type === 'receipt' ? 'paid' : 'overdue' }}">{{ $voucher->typeLabel() }}</span></td>
                        <td class="muted">{{ ddate($voucher->date) }}</td>
                        <td>{{ $voucher->partner?->name ?? '-' }}</td>
                        <td class="muted">{{ $voucher->cashAccount?->name() }}</td>
                        <td class="num strong">{{ money($voucher->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">{{ __('ui.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $vouchers->links() }}</div>
    </div>
</div>
