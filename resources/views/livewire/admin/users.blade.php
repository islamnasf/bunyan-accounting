@php $ar = app()->getLocale() === 'ar'; @endphp
<div>
    <div class="page-head">
        <div><h1>{{ __('ui.users_roles') }}</h1><div class="sub">{{ $ar ? 'مدير / محاسب / مشاهد - الصلاحيات بتتحكم في الإضافة والتعديل' : 'Admin / accountant / viewer permissions' }}</div></div>
        <div class="head-actions"><button class="btn btn-primary" wire:click="create"><x-icon name="plus" :size="15" /> {{ $ar ? 'مستخدم جديد' : 'New user' }}</button></div>
    </div>
    @if(session('ok')) <div class="alert ok mb-3"><x-icon name="check" :size="16" /> {{ session('ok') }}</div> @endif
    @if($showForm)
        <div class="card mb-3"><div class="card-body">
            <div class="form-grid">
                <div class="field"><label>{{ $ar ? 'الاسم' : 'Name' }}</label><input class="input" wire:model="form.name"></div>
                <div class="field"><label>{{ $ar ? 'البريد' : 'Email' }}</label><input class="input" wire:model="form.email" dir="ltr"></div>
                <div class="field"><label>{{ $ar ? 'الصلاحية' : 'Role' }}</label>
                    <select class="input" wire:model="form.role">
                        <option value="admin">{{ $ar ? 'مدير النظام' : 'Admin' }}</option>
                        <option value="accountant">{{ $ar ? 'محاسب' : 'Accountant' }}</option>
                        <option value="viewer">{{ $ar ? 'مشاهد' : 'Viewer' }}</option>
                    </select>
                </div>
                <div class="field"><label>{{ $ar ? 'الفرع' : 'Branch' }}</label>
                    <select class="input" wire:model="form.branch_id">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name() }}</option>@endforeach</select>
                </div>
                <div class="field span-2"><label>{{ $ar ? 'المسمى الوظيفي' : 'Job title' }}</label><input class="input" wire:model="form.job_title"></div>
            </div>
            <div class="row mt-3"><button class="btn btn-primary" wire:click="save">{{ __('ui.save') }}</button><button class="btn" wire:click="$set('showForm', false)">{{ __('ui.cancel') }}</button></div>
            @if($errors->any())<div class="alert error mt-2">{{ $errors->first() }}</div>@endif
        </div></div>
    @endif
    <div class="card">
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>{{ $ar ? 'الاسم' : 'Name' }}</th><th>{{ $ar ? 'البريد' : 'Email' }}</th><th>{{ $ar ? 'الوظيفة' : 'Job' }}</th><th>{{ $ar ? 'الفرع' : 'Branch' }}</th><th>{{ $ar ? 'الصلاحية' : 'Role' }}</th></tr></thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td style="font-weight:600">{{ $user->name }}</td>
                        <td class="muted" dir="ltr">{{ $user->email }}</td>
                        <td class="muted">{{ $user->job_title }}</td>
                        <td class="muted">{{ $user->branch?->name() }}</td>
                        <td>
                            <select class="input" style="max-width:170px" wire:change="changeRole({{ $user->id }}, $event.target.value)">
                                <option value="admin" @selected($user->role === 'admin')>{{ $ar ? 'مدير النظام' : 'Admin' }}</option>
                                <option value="accountant" @selected($user->role === 'accountant')>{{ $ar ? 'محاسب' : 'Accountant' }}</option>
                                <option value="viewer" @selected($user->role === 'viewer')>{{ $ar ? 'مشاهد' : 'Viewer' }}</option>
                            </select>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
