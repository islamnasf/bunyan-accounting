@php
    $ar = app()->getLocale() === 'ar';
    $isSale = $this->type === 'sale';
    $routePrefix = $isSale ? 'invoices' : 'purchases';
@endphp
<div>
    <div class="page-head">
        <div>
            <h1>{{ $this->invoice ? ($ar ? 'تعديل ' : 'Edit ') : ($ar ? 'فاتورة جديدة' : 'New invoice') }}</h1>
            <div class="sub">{{ $isSale ? ($ar ? 'فاتورة بيع - تُرحّل تلقائيًا على العملاء والإيرادات وض.ق.م' : 'Sales invoice - auto-posted to AR, revenue and VAT') : ($ar ? 'فاتورة شراء - تُرحّل على الموردين والمشتريات وض.ق.م' : 'Purchase invoice - posted to AP, purchases and VAT') }}</div>
        </div>
        <div class="head-actions">
            <a href="{{ route($routePrefix.'.index') }}" class="btn">{{ __('ui.cancel') }}</a>
            <button class="btn btn-primary" wire:click="save"><x-icon name="check" :size="15" /> {{ __('ui.save') }}</button>
        </div>
    </div>

    @if(session('err'))
        <div class="alert error mb-3"><x-icon name="warn" :size="16" /> {{ session('err') }}</div>
    @endif
    @if($errors->any())
        <div class="alert error mb-3"><x-icon name="warn" :size="16" /> {{ $errors->first() }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>{{ $isSale ? __('ui.customer') : __('ui.supplier') }}</label>
                    <select class="input" wire:model="partner_id">
                        <option value="">{{ $ar ? 'اختر...' : 'Select...' }}</option>
                        @foreach($partners as $partner)
                            <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>{{ $ar ? 'الفرع' : 'Branch' }}</label>
                    <select class="input" wire:model="branch_id">
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>{{ __('ui.date') }}</label>
                    <input type="date" class="input" wire:model="date">
                </div>
                <div class="field">
                    <label>{{ $ar ? 'تاريخ الاستحقاق' : 'Due date' }}</label>
                    <input type="date" class="input" wire:model="due_date">
                </div>
                <div class="field">
                    <label>{{ __('ui.status') }}</label>
                    <select class="input" wire:model="status">
                        <option value="sent">{{ $ar ? 'مرسلة ومرحّلة' : 'Sent & posted' }}</option>
                        <option value="draft">{{ $ar ? 'مسودة' : 'Draft' }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div class="card-title">{{ $ar ? 'البنود' : 'Lines' }}</div>
            <span style="flex:1"></span>
            <button class="btn btn-sm" wire:click="addLine"><x-icon name="plus" :size="14" /> {{ $ar ? 'بند جديد' : 'Add line' }}</button>
        </div>
        <div class="table-wrap">
            <table class="data lines-table">
                <thead>
                <tr>
                    <th style="min-width:180px">{{ $ar ? 'الصنف' : 'Item' }}</th>
                    <th style="min-width:200px">{{ $ar ? 'الوصف' : 'Description' }}</th>
                    <th style="width:100px">{{ $ar ? 'الكمية' : 'Qty' }}</th>
                    <th style="width:130px">{{ $ar ? 'السعر' : 'Price' }}</th>
                    <th style="width:120px">{{ $ar ? 'خصم' : 'Discount' }}</th>
                    <th style="width:90px">{{ $ar ? 'ضريبة %' : 'VAT %' }}</th>
                    <th class="num" style="width:120px">{{ $ar ? 'الإجمالي' : 'Net' }}</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($lines as $index => $line)
                    @php
                        $gross = ((float) ($line['qty'] ?? 0)) * ((float) ($line['unit_price'] ?? 0));
                        $net = round($gross - (float) ($line['discount'] ?? 0), 2);
                    @endphp
                    <tr wire:key="line-{{ $index }}">
                        <td data-label="{{ $ar ? 'الصنف' : 'Item' }}">
                            <select class="input" wire:model.live="lines.{{ $index }}.item_id">
                                <option value="">{{ $ar ? 'بدون صنف' : 'No item' }}</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->code }} — {{ $item->name() }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td data-label="{{ $ar ? 'الوصف' : 'Description' }}"><input class="input" wire:model="lines.{{ $index }}.description"></td>
                        <td data-label="{{ $ar ? 'الكمية' : 'Qty' }}"><input class="input" type="number" step="0.001" wire:model.live="lines.{{ $index }}.qty"></td>
                        <td data-label="{{ $ar ? 'السعر' : 'Price' }}"><input class="input" type="number" step="0.01" wire:model.live="lines.{{ $index }}.unit_price"></td>
                        <td data-label="{{ $ar ? 'خصم' : 'Discount' }}"><input class="input" type="number" step="0.01" wire:model.live="lines.{{ $index }}.discount"></td>
                        <td data-label="{{ $ar ? 'ضريبة %' : 'VAT %' }}"><input class="input" type="number" step="0.01" wire:model.live="lines.{{ $index }}.tax_rate"></td>
                        <td class="num strong" data-label="{{ $ar ? 'الصافي' : 'Net' }}">{{ money($net, false) }}</td>
                        <td><button class="btn btn-sm btn-danger" wire:click="removeLine({{ $index }})" title="remove">×</button></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body" style="border-top:1px solid var(--border)">
            <div class="between" style="align-items:flex-start;gap:24px;flex-wrap:wrap">
                <div class="field" style="flex:1;min-width:260px">
                    <label>{{ $ar ? 'ملاحظات' : 'Notes' }}</label>
                    <textarea class="input" rows="2" wire:model="notes"></textarea>
                </div>
                <div style="min-width:280px">
                    <div class="between" style="padding:5px 0"><span class="muted small">{{ $ar ? 'الإجمالي قبل الخصم' : 'Subtotal' }}</span><span class="mono">{{ money($totals['subtotal']) }}</span></div>
                    <div class="between" style="padding:5px 0"><span class="muted small">{{ $ar ? 'الخصم' : 'Discount' }}</span><span class="mono">- {{ money($totals['discount']) }}</span></div>
                    <div class="between" style="padding:5px 0"><span class="muted small">{{ $ar ? 'ض.ق.م ١٤٪' : 'VAT 14%' }}</span><span class="mono">{{ money($totals['tax']) }}</span></div>
                    <div class="divider"></div>
                    <div class="between" style="padding:5px 0"><span class="strong">{{ $ar ? 'الإجمالي' : 'Total' }}</span><span class="strong mono" style="font-size:18px">{{ money($totals['total']) }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
