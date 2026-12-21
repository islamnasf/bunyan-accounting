@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ __('ui.partners') }}</h1>
            <div class="sub">{{ $ar ? 'ملفات العملاء والموردين مع الأرصدة وكشوف الحساب' : 'Customer and supplier records with balances and statements' }}</div>
        </div>
        @if(auth()->user()->canWrite())
        <div class="head-actions">
            <button class="btn btn-primary" wire:click="create('{{ $tab }}')"><x-icon name="plus" :size="15" /> {{ $ar ? 'إضافة' : 'Add' }}</button>
        </div>
        @endif
    </div>

    @if(session('ok')) <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div> @endif

    @if($showForm)
    <div class="card mb-3">
        <div class="card-head"><div class="card-title">{{ $editingId ? ($ar ? 'تعديل بيانات' : 'Edit record') : ($ar ? 'إضافة جديد' : 'New record') }}</div></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2"><label>{{ $ar ? 'الاسم' : 'Name' }}</label><input class="input" wire:model="form.name"></div>
                <div class="field"><label>{{ $ar ? 'النوع' : 'Type' }}</label>
                    <select class="input" wire:model="form.type">
                        <option value="customer">{{ $ar ? 'عميل' : 'Customer' }}</option>
                        <option value="supplier">{{ $ar ? 'مورد' : 'Supplier' }}</option>
                        <option value="both">{{ $ar ? 'عميل ومورد' : 'Both' }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'الهاتف' : 'Phone' }}</label><input class="input" wire:model="form.phone" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'البريد' : 'Email' }}</label><input class="input" wire:model="form.email" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'الرقم الضريبي' : 'Tax number' }}</label><input class="input" wire:model="form.tax_number" dir="ltr"></div>
                <div class="field span-2"><label>{{ $ar ? 'العنوان' : 'Address' }}</label><input class="input" wire:model="form.address"></div>
                <div class="field"><label>{{ $ar ? 'رصيد افتتاحي' : 'Opening balance' }}</label><input class="input" type="number" step="0.01" wire:model="form.opening_balance"></div>
            </div>
            <div class="row mt-3">
                <button class="btn btn-primary" wire:click="save">{{ __('ui.save') }}</button>
                <button class="btn" wire:click="$set('showForm', false)">{{ __('ui.cancel') }}</button>
            </div>
            @if($errors->any()) <div class="alert error mt-2">{{ $errors->first() }}</div> @endif
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-head">
            <div class="tabs">
                <button class="tab {{ $tab === 'customer' ? 'active' : '' }}" wire:click="$set('tab','customer')">{{ $ar ? 'عملاء' : 'Customers' }} ({{ $customersCount }})</button>
                <button class="tab {{ $tab === 'supplier' ? 'active' : '' }}" wire:click="$set('tab','supplier')">{{ $ar ? 'موردين' : 'Suppliers' }} ({{ $suppliersCount }})</button>
            </div>
            <span style="flex:1"></span>
            <div class="search"><x-icon name="search" :size="16" /><input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $ar ? 'بحث بالاسم أو الكود...' : 'Search name or code...' }}"></div>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr>
                    <th>{{ $ar ? 'الكود' : 'Code' }}</th>
                    <th>{{ $ar ? 'الاسم' : 'Name' }}</th>
                    <th>{{ $ar ? 'الهاتف' : 'Phone' }}</th>
                    <th>{{ $ar ? 'الرقم الضريبي' : 'Tax no.' }}</th>
                    <th class="num">{{ $ar ? 'الرصيد' : 'Balance' }}</th>
                    <th></th>
                </tr></thead>
                <tbody>
                @forelse($partners as $partner)
                    <tr>
                        <td class="mono muted">{{ $partner->code }}</td>
                        <td style="font-weight:600">{{ $partner->name }}</td>
                        <td class="muted" dir="ltr">{{ $partner->phone }}</td>
                        <td class="muted mono">{{ $partner->tax_number }}</td>
                        <td class="num strong">{{ money($balances[$partner->id] ?? 0) }}</td>
                        <td class="nowrap">
                            <a class="btn btn-sm" href="{{ route('partners.statement', $partner) }}">{{ $ar ? 'كشف حساب' : 'Statement' }}</a>
                            @if(auth()->user()->canWrite())
                                <button class="btn btn-sm" wire:click="edit({{ $partner->id }})">{{ $ar ? 'تعديل' : 'Edit' }}</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">{{ __('ui.no_data') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $partners->links() }}</div>
    </div>
</div>
