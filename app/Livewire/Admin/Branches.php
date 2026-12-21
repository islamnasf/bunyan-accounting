<?php

namespace App\Livewire\Admin;

use App\Models\Branch;
use App\Models\Invoice;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Branches extends Component
{
    public bool $showForm = false;

    public array $form = ['code' => '', 'name_ar' => '', 'name_en' => '', 'city' => ''];

    public function mount()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function create()
    {
        $this->showForm = true;
        $this->form = ['code' => '', 'name_ar' => '', 'name_en' => '', 'city' => ''];
    }

    public function save()
    {
        $this->validate([
            'form.code' => 'required|string|max:20|unique:branches,code',
            'form.name_ar' => 'required|string|max:190',
            'form.name_en' => 'required|string|max:190',
        ]);

        Branch::create($this->form + ['is_active' => true]);
        $this->showForm = false;
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تمت إضافة الفرع' : 'Branch added');
    }

    public function render()
    {
        $branches = Branch::orderBy('id')->get()->map(fn ($b) => [
            'model' => $b,
            'invoices' => Invoice::where('branch_id', $b->id)->count(),
            'sales' => (float) Invoice::where('branch_id', $b->id)->sales()->posted()->sum('total'),
        ]);

        return view('livewire.admin.branches', ['branches' => $branches]);
    }
}
