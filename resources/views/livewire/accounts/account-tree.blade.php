@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ __('ui.chart_of_accounts') }}</h1><div class="sub">{{ $ar ? 'دليل حسابات جاهز على النظام المصري مع الأرصدة الحالية' : 'Egyptian chart of accounts with current balances' }}</div></div>
        @if(auth()->user()->isAdmin())<div class="head-actions"><button class="btn btn-primary" wire:click="create"><x-icon name="plus" :size="15" /> {{ $ar ? 'حساب جديد' : 'New account' }}</button></div>@endif
    </div>

    @if(session('ok')) <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div> @endif

    @if($showForm)
        <div class="card mb-3"><div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ $ar ? 'الكود' : 'Code' }}</label><input class="input" wire:model="form.code" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'الاسم عربي' : 'Arabic name' }}</label><input class="input" wire:model="form.name_ar"></div>
                <div class="field"><label>{{ $ar ? 'الاسم إنجليزي' : 'English name' }}</label><input class="input" wire:model="form.name_en" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'النوع' : 'Type' }}</label>
                    <select class="input" wire:model="form.type">
                        <option value="asset">{{ $ar ? 'أصول' : 'Asset' }}</option>
                        <option value="liability">{{ $ar ? 'التزامات' : 'Liability' }}</option>
                        <option value="equity">{{ $ar ? 'حقوق ملكية' : 'Equity' }}</option>
                        <option value="revenue">{{ $ar ? 'إيرادات' : 'Revenue' }}</option>
                        <option value="expense">{{ $ar ? 'مصروفات' : 'Expense' }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'حساب أب' : 'Parent' }}</label>
                    <select class="input" wire:model="form.parent_id">
                        <option value="">{{ $ar ? 'بدون' : 'None' }}</option>
                        @foreach(\App\Models\Account::where('is_group', true)->orderBy('code')->get() as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->code }} — {{ $parent->name() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-3"><button class="btn btn-primary" wire:click="save">{{ __('ui.save') }}</button><button class="btn" wire:click="$set('showForm', false)">{{ __('ui.cancel') }}</button></div>
            @if($errors->any())<div class="alert error mt-2">{{ $errors->first() }}</div>@endif
        </div></div>
    @endif

    <div class="card">
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>{{ $ar ? 'الكود' : 'Code' }}</th><th>{{ $ar ? 'اسم الحساب' : 'Account' }}</th><th>{{ $ar ? 'النوع' : 'Type' }}</th><th>{{ $ar ? 'الطبيعة' : 'Nature' }}</th><th class="num">{{ $ar ? 'الرصيد' : 'Balance' }}</th></tr></thead>
                <tbody>
                @foreach($tree as $node)
                    @php $account = $node['account']; $depth = $node['depth']; @endphp
                    <tr>
                        <td class="mono {{ $account->is_group ? 'strong' : 'muted' }}">{{ $account->code }}</td>
                        <td style="padding-inline-start: {{ 14 + ($depth * 18) }}px; {{ $account->is_group ? 'font-weight:800' : '' }}">
                            @if($account->is_group)<x-icon name="tree" :size="13" style="opacity:.5" />@endif {{ $account->name() }}
                        </td>
                        <td class="muted">{{ $account->typeLabel() }}</td>
                        <td class="muted">{{ $account->nature === 'debit' ? ($ar ? 'مدين' : 'Debit') : ($ar ? 'دائن' : 'Credit') }}</td>
                        <td class="num {{ $account->is_group ? 'strong' : '' }}">
                            {{ ($account->is_group || in_array($account->id, $parents, true)) ? '' : money(abs($node['balance'])) }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
