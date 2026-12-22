@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ $ar ? 'قيد يومية جديد' : 'New journal entry' }}</h1><div class="sub">{{ $ar ? 'لازم مجموع المدين يساوي مجموع الدائن' : 'Debits must equal credits' }}</div></div>
        <div class="head-actions">
            <a href="{{ route('journal.index') }}" class="btn">{{ __('ui.cancel') }}</a>
            <button class="btn btn-primary" wire:click="save"><x-icon name="check" :size="15" /> {{ __('ui.save') }}</button>
        </div>
    </div>

    @if($errors->any()) <div class="alert error mb-3">{{ $errors->first() }}</div> @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ __('ui.date') }}</label><input type="date" class="input" wire:model="date"></div>
                <div class="field span-2"><label>{{ $ar ? 'البيان' : 'Description' }}</label><input class="input" wire:model="description"></div>
                <div class="field"><label>{{ $ar ? 'الفرع' : 'Branch' }}</label>
                    <select class="input" wire:model="branch_id">
                        @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name() }}</option>@endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><div class="card-title">{{ $ar ? 'السطور' : 'Lines' }}</div><span style="flex:1"></span>
            <button class="btn btn-sm" wire:click="addLine"><x-icon name="plus" :size="14" /> {{ $ar ? 'سطر' : 'Line' }}</button>
        </div>
        <div class="table-wrap">
            <table class="data lines-table">
                <thead><tr>
                    <th style="min-width:260px">{{ $ar ? 'الحساب' : 'Account' }}</th>
                    <th>{{ $ar ? 'بيان السطر' : 'Line note' }}</th>
                    <th style="width:150px">{{ $ar ? 'مدين' : 'Debit' }}</th>
                    <th style="width:150px">{{ $ar ? 'دائن' : 'Credit' }}</th>
                    <th></th>
                </tr></thead>
                <tbody>
                @foreach($lines as $index => $line)
                    <tr wire:key="jl-{{ $index }}">
                        <td>
                            <select class="input" wire:model="lines.{{ $index }}.account_id">
                                <option value="">{{ $ar ? 'اختر حساب...' : 'Select account...' }}</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->code }} — {{ $account->name() }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input class="input" wire:model="lines.{{ $index }}.description"></td>
                        <td><input class="input" type="number" step="0.01" wire:model.live="lines.{{ $index }}.debit"></td>
                        <td><input class="input" type="number" step="0.01" wire:model.live="lines.{{ $index }}.credit"></td>
                        <td><button class="btn btn-sm btn-danger" wire:click="removeLine({{ $index }})">×</button></td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                @php
                    $d = collect($lines)->sum(fn ($l) => (float) ($l['debit'] ?: 0));
                    $c = collect($lines)->sum(fn ($l) => (float) ($l['credit'] ?: 0));
                @endphp
                <tr>
                    <td colspan="2">{{ $ar ? 'الإجمالي' : 'Total' }}</td>
                    <td class="num">{{ money($d) }}</td>
                    <td class="num">{{ money($c) }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="5" class="small" style="color: {{ abs($d - $c) < 0.01 && $d > 0 ? 'var(--green)' : 'var(--red)' }}">
                        {{ abs($d - $c) < 0.01 && $d > 0 ? ($ar ? 'القيد متوازن ✓' : 'Entry is balanced ✓') : ($ar ? 'الفرق: ' : 'Difference: ').money($d - $c) }}
                    </td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
