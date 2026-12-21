@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ __('ui.items') }}</h1>
            <div class="sub">{{ $ar ? 'أصناف وخدمات مع الأرصدة وقيمة المخزون' : 'Items and services with stock levels and value' }}</div>
        </div>
        @if(auth()->user()->canWrite())
            <div class="head-actions"><button class="btn btn-primary" wire:click="create"><x-icon name="plus" :size="15" /> {{ $ar ? 'صنف جديد' : 'New item' }}</button></div>
        @endif
    </div>

    @if(session('ok')) <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div> @endif

    <div class="grid grid-3 mb-3">
        <div class="card kpi"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'قيمة المخزون' : 'Stock value' }}</span><span class="chip"><x-icon name="box" :size="18" /></span></div><div class="kpi-value">{{ money($stockValue) }}</div></div>
        <div class="card kpi amber"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'أصناف تحت حد الطلب' : 'Below reorder level' }}</span><span class="chip"><x-icon name="warn" :size="18" /></span></div><div class="kpi-value">{{ $lowStock }}</div></div>
        <div class="card kpi teal"><div class="kpi-top"><span class="kpi-label">{{ $ar ? 'عدد الأصناف' : 'Items count' }}</span><span class="chip"><x-icon name="doc" :size="18" /></span></div><div class="kpi-value">{{ $items->total() }}</div></div>
    </div>

    @if($showForm)
        <div class="card mb-3">
            <div class="card-head"><div class="card-title">{{ $editingId ? ($ar ? 'تعديل صنف' : 'Edit item') : ($ar ? 'صنف جديد' : 'New item') }}</div></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field"><label>{{ $ar ? 'الكود' : 'Code' }}</label><input class="input" wire:model="form.code" dir="ltr"></div>
                    <div class="field span-2"><label>{{ $ar ? 'الاسم بالعربي' : 'Arabic name' }}</label><input class="input" wire:model="form.name_ar"></div>
                    <div class="field span-2"><label>{{ $ar ? 'الاسم بالإنجليزي' : 'English name' }}</label><input class="input" wire:model="form.name_en" dir="ltr"></div>
                    <div class="field"><label>{{ $ar ? 'الوحدة' : 'Unit' }}</label><input class="input" wire:model="form.unit"></div>
                    <div class="field"><label>{{ $ar ? 'سعر التكلفة' : 'Cost price' }}</label><input class="input" type="number" step="0.01" wire:model="form.cost_price"></div>
                    <div class="field"><label>{{ $ar ? 'سعر البيع' : 'Sale price' }}</label><input class="input" type="number" step="0.01" wire:model="form.sale_price"></div>
                    <div class="field"><label>{{ $ar ? 'الرصيد' : 'Stock qty' }}</label><input class="input" type="number" step="0.001" wire:model="form.stock_qty"></div>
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
            <div class="search"><x-icon name="search" :size="16" /><input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $ar ? 'بحث بالكود أو الاسم...' : 'Search code or name...' }}"></div>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr>
                    <th>{{ $ar ? 'الكود' : 'Code' }}</th>
                    <th>{{ $ar ? 'الصنف' : 'Item' }}</th>
                    <th>{{ $ar ? 'الوحدة' : 'Unit' }}</th>
                    <th class="num">{{ $ar ? 'التكلفة' : 'Cost' }}</th>
                    <th class="num">{{ $ar ? 'سعر البيع' : 'Price' }}</th>
                    <th class="num">{{ $ar ? 'الرصيد' : 'Stock' }}</th>
                    <th class="num">{{ $ar ? 'قيمة المخزون' : 'Value' }}</th>
                    <th></th>
                </tr></thead>
                <tbody>
                @foreach($items as $item)
                    <tr>
                        <td class="mono muted">{{ $item->code }}</td>
                        <td style="font-weight:600">{{ $item->name() }}</td>
                        <td class="muted">{{ $item->unit }}</td>
                        <td class="num">{{ money($item->cost_price) }}</td>
                        <td class="num">{{ money($item->sale_price) }}</td>
                        <td class="num {{ $item->stock_qty <= $item->reorder_level ? 'strong' : '' }}" style="{{ $item->stock_qty <= $item->reorder_level ? 'color:var(--amber)' : '' }}">{{ num($item->stock_qty, 2) }}</td>
                        <td class="num">{{ money($item->stock_qty * $item->cost_price) }}</td>
                        <td>@if(auth()->user()->canWrite())<button class="btn btn-sm" wire:click="edit({{ $item->id }})">{{ $ar ? 'تعديل' : 'Edit' }}</button>@endif</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $items->links() }}</div>
    </div>
</div>
