@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ __('ui.branches') }}</h1><div class="sub">{{ $ar ? 'كل فرع بحساباته ومستنداته' : 'Each branch with its documents' }}</div></div>
        <div class="head-actions"><button class="btn btn-primary" wire:click="create"><x-icon name="plus" :size="15" /> {{ $ar ? 'فرع جديد' : 'New branch' }}</button></div>
    </div>
    @if(session('ok')) <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div> @endif
    @if($showForm)
        <div class="card mb-3"><div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ $ar ? 'الكود' : 'Code' }}</label><input class="input" wire:model="form.code" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'الاسم عربي' : 'Arabic name' }}</label><input class="input" wire:model="form.name_ar"></div>
                <div class="field"><label>{{ $ar ? 'الاسم إنجليزي' : 'English name' }}</label><input class="input" wire:model="form.name_en" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'المدينة' : 'City' }}</label><input class="input" wire:model="form.city"></div>
            </div>
            <div class="row mt-3"><button class="btn btn-primary" wire:click="save">{{ __('ui.save') }}</button><button class="btn" wire:click="$set('showForm', false)">{{ __('ui.cancel') }}</button></div>
            @if($errors->any())<div class="alert error mt-2">{{ $errors->first() }}</div>@endif
        </div></div>
    @endif
    <div class="grid grid-3">
        @foreach($branches as $row)
            <div class="card kpi">
                <div class="kpi-top"><span class="kpi-label">{{ $row['model']->code }}</span><span class="chip"><x-icon name="building" :size="18" /></span></div>
                <div class="kpi-value" style="font-size:18px">{{ $row['model']->name() }}</div>
                <div class="kpi-foot">{{ $row['invoices'] }} {{ $ar ? 'فاتورة' : 'invoices' }} · {{ money($row['sales']) }}</div>
            </div>
        @endforeach
    </div>
</div>
