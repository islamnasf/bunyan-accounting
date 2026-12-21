<?php

namespace App\Livewire\Accounts;

use App\Models\Account;
use App\Services\Ledger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AccountTree extends Component
{
    public bool $showForm = false;

    public array $form = ['code' => '', 'name_ar' => '', 'name_en' => '', 'type' => 'expense', 'parent_id' => null, 'is_group' => false];

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->showForm = true;
        $this->form = ['code' => '', 'name_ar' => '', 'name_en' => '', 'type' => 'expense', 'parent_id' => null, 'is_group' => false];
    }

    public function save()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->validate([
            'form.code' => 'required|string|max:20|unique:accounts,code',
            'form.name_ar' => 'required|string|max:190',
            'form.name_en' => 'required|string|max:190',
            'form.type' => 'required|in:asset,liability,equity,revenue,expense',
        ]);

        Account::create([
            'code' => $this->form['code'],
            'name_ar' => $this->form['name_ar'],
            'name_en' => $this->form['name_en'],
            'type' => $this->form['type'],
            'nature' => in_array($this->form['type'], ['asset', 'expense'], true) ? 'debit' : 'credit',
            'parent_id' => $this->form['parent_id'] ?: null,
            'is_group' => (bool) $this->form['is_group'],
            'is_active' => true,
        ]);

        $this->showForm = false;
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم إضافة الحساب' : 'Account added');
    }

    public function render()
    {
        $movement = Ledger::movement(null, Carbon::now(), true);
        $accounts = Account::orderBy('code')->get();

        $tree = [];
        $byParent = $accounts->groupBy('parent_id');
        $build = function ($parentId, $depth) use (&$build, $byParent, $movement, &$tree) {
            foreach ($byParent[$parentId] ?? [] as $account) {
                $row = $movement[$account->id] ?? ['debit' => 0.0, 'credit' => 0.0];
                $balance = round($row['debit'] - $row['credit'], 2);
                $tree[] = ['account' => $account, 'depth' => $depth, 'balance' => $balance];
                $build($account->id, $depth + 1);
            }
        };
        $build(null, 0);

        $parents = $accounts->pluck('parent_id')->filter()->unique()->all();

        return view('livewire.accounts.account-tree', ['tree' => $tree, 'parents' => $parents]);
    }
}
