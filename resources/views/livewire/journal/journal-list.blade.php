@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ __('ui.journal') }}</h1><div class="sub">{{ $ar ? 'كل القيود المحاسبية - اليدوية والمُرحّلة تلقائيًا' : 'All journal entries, manual and auto-posted' }}</div></div>
        @if(auth()->user()->canWrite())
            <div class="head-actions"><a class="btn btn-primary" href="{{ route('journal.create') }}"><x-icon name="plus" :size="15" /> {{ $ar ? 'قيد جديد' : 'New entry' }}</a></div>
        @endif
    </div>

    <div class="card">
        <div class="card-head">
            <div class="search"><x-icon name="search" :size="16" /><input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $ar ? 'بحث بالرقم أو البيان...' : 'Search number or description...' }}"></div>
            <input type="date" class="input" style="max-width:160px" wire:model.live="from">
            <input type="date" class="input" style="max-width:160px" wire:model.live="to">
            <span style="flex:1"></span>
            <span class="badge neutral">{{ $ar ? 'مدين' : 'Debit' }} {{ money($totalDebit) }}</span>
            <span class="badge neutral">{{ $ar ? 'دائن' : 'Credit' }} {{ money($totalCredit) }}</span>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr>
                    <th>{{ __('ui.number') }}</th><th>{{ __('ui.date') }}</th><th>{{ $ar ? 'البيان' : 'Description' }}</th>
                    <th>{{ $ar ? 'المصدر' : 'Source' }}</th><th class="num">{{ $ar ? 'مدين' : 'Debit' }}</th><th class="num">{{ $ar ? 'دائن' : 'Credit' }}</th>
                </tr></thead>
                <tbody>
                @forelse($entries as $entry)
                    <tr>
                        <td class="mono"><a class="link" href="{{ route('journal.show', $entry) }}">{{ $entry->number }}</a></td>
                        <td class="muted nowrap">{{ ddate($entry->date) }}</td>
                        <td>{{ $entry->description }}</td>
                        <td><span class="badge neutral">{{ $entry->sourceLabel() }}</span></td>
                        <td class="num strong">{{ money($entry->totalDebit()) }}</td>
                        <td class="num strong">{{ money($entry->totalCredit()) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">{{ __('ui.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $entries->links() }}</div>
    </div>
</div>
