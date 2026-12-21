@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ $ar ? 'سند جديد' : 'New voucher' }}</h1><div class="sub">{{ $ar ? 'سند قبض أو صرف مع قيد يومية تلقائي' : 'Receipt or payment with automatic journal entry' }}</div></div>
        <div class="head-actions">
            <a href="{{ route('cash.index') }}" class="btn">{{ __('ui.cancel') }}</a>
            <button class="btn btn-primary" wire:click="save"><x-icon name="check" :size="15" /> {{ __('ui.save') }}</button>
        </div>
    </div>

    @if($errors->any()) <div class="alert error mb-3">{{ $errors->first() }}</div> @endif

    <div class="card">
        <div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ $ar ? 'النوع' : 'Type' }}</label>
                    <select class="input" wire:model="type">
                        <option value="receipt">{{ $ar ? 'سند قبض' : 'Receipt' }}</option>
                        <option value="payment">{{ $ar ? 'سند صرف' : 'Payment' }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ __('ui.date') }}</label><input type="date" class="input" wire:model="date"></div>
                <div class="field"><label>{{ $ar ? 'المبلغ' : 'Amount' }}</label><input class="input" type="number" step="0.01" wire:model="amount"></div>
                <div class="field span-2"><label>{{ $ar ? 'الجهة (عميل/مورد)' : 'Party' }}</label>
                    <select class="input" wire:model="partner_id">
                        <option value="">{{ $ar ? 'بدون' : 'None' }}</option>
                        @foreach($partners as $partner)<option value="{{ $partner->id }}">{{ $partner->name }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'الخزينة / البنك' : 'Cash / bank' }}</label>
                    <select class="input" wire:model="cash_account_id">
                        @foreach($cashAccounts as $account)<option value="{{ $account->id }}">{{ $account->name() }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'الفرع' : 'Branch' }}</label>
                    <select class="input" wire:model="branch_id">
                        @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name() }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'طريقة الدفع' : 'Method' }}</label>
                    <select class="input" wire:model="method">
                        <option value="cash">{{ $ar ? 'نقدي' : 'Cash' }}</option>
                        <option value="bank">{{ $ar ? 'تحويل بنكي' : 'Bank transfer' }}</option>
                        <option value="cheque">{{ $ar ? 'شيك' : 'Cheque' }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'مرجع' : 'Reference' }}</label><input class="input" wire:model="reference"></div>
                <div class="field span-3"><label>{{ $ar ? 'ملاحظات' : 'Notes' }}</label><input class="input" wire:model="notes"></div>
            </div>
        </div>
    </div>
</div>
