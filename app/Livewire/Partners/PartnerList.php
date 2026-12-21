<?php

namespace App\Livewire\Partners;

use App\Models\Partner;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PartnerList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $tab = 'customer';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = ['name' => '', 'type' => 'customer', 'phone' => '', 'email' => '', 'tax_number' => '', 'address' => '', 'opening_balance' => 0];

    public function updatedSearch() { $this->resetPage(); }

    public function updatedTab() { $this->resetPage(); }

    public function create(string $type = 'customer')
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->resetValidation();
        $this->editingId = null;
        $this->form = ['name' => '', 'type' => $type, 'phone' => '', 'email' => '', 'tax_number' => '', 'address' => '', 'opening_balance' => 0];
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $partner = Partner::findOrFail($id);
        $this->editingId = $partner->id;
        $this->form = [
            'name' => $partner->name,
            'type' => $partner->type,
            'phone' => $partner->phone,
            'email' => $partner->email,
            'tax_number' => $partner->tax_number,
            'address' => $partner->address,
            'opening_balance' => (float) $partner->opening_balance,
        ];
        $this->showForm = true;
    }

    public function save()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->validate([
            'form.name' => 'required|string|max:190',
            'form.type' => 'required|in:customer,supplier,both',
            'form.email' => 'nullable|email',
            'form.opening_balance' => 'nullable|numeric',
        ]);

        if ($this->editingId) {
            Partner::findOrFail($this->editingId)->update($this->form);
        } else {
            $prefix = $this->form['type'] === 'supplier' ? 'SUP' : 'CUS';
            $count = Partner::where('code', 'like', $prefix.'-%')->count() + 1;
            Partner::create($this->form + ['code' => $prefix.'-'.str_pad((string) $count, 3, '0', STR_PAD_LEFT)]);
        }

        $this->showForm = false;
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم الحفظ' : 'Saved');
    }

    public function render()
    {
        $query = Partner::query()
            ->when($this->tab === 'customer', fn ($q) => $q->customers(), fn ($q) => $q->suppliers())
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(fn ($x) => $x->where('name', 'like', $term)->orWhere('phone', 'like', $term)->orWhere('code', 'like', $term));
            });

        $partners = $query->orderBy('name')->paginate(15);

        $balances = [];
        foreach ($partners as $partner) {
            $balances[$partner->id] = $partner->balance();
        }

        return view('livewire.partners.partner-list', [
            'partners' => $partners,
            'balances' => $balances,
            'customersCount' => Partner::customers()->count(),
            'suppliersCount' => Partner::suppliers()->count(),
        ]);
    }
}
