<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ItemList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = ['code' => '', 'name_ar' => '', 'name_en' => '', 'unit' => 'قطعة', 'cost_price' => 0, 'sale_price' => 0, 'stock_qty' => 0, 'reorder_level' => 0];

    public function updatedSearch() { $this->resetPage(); }

    public function create()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->resetValidation();
        $this->editingId = null;
        $this->form = ['code' => 'MAT-'.str_pad((string) (Item::count() + 1), 3, '0', STR_PAD_LEFT), 'name_ar' => '', 'name_en' => '', 'unit' => 'قطعة', 'cost_price' => 0, 'sale_price' => 0, 'stock_qty' => 0, 'reorder_level' => 0];
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $item = Item::findOrFail($id);
        $this->editingId = $item->id;
        $this->form = [
            'code' => $item->code, 'name_ar' => $item->name_ar, 'name_en' => $item->name_en, 'unit' => $item->unit,
            'cost_price' => (float) $item->cost_price, 'sale_price' => (float) $item->sale_price,
            'stock_qty' => (float) $item->stock_qty, 'reorder_level' => (float) $item->reorder_level,
        ];
        $this->showForm = true;
    }

    public function save()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->validate([
            'form.code' => 'required|string|max:30|unique:items,code,'.($this->editingId ?? 'NULL'),
            'form.name_ar' => 'required|string|max:190',
            'form.cost_price' => 'required|numeric|min:0',
            'form.sale_price' => 'required|numeric|min:0',
        ]);

        if ($this->editingId) {
            Item::findOrFail($this->editingId)->update($this->form);
        } else {
            Item::create($this->form);
        }

        $this->showForm = false;
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم حفظ الصنف' : 'Item saved');
    }

    public function render()
    {
        $items = Item::query()
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where(fn ($x) => $x->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term)->orWhere('code', 'like', $term));
            })
            ->orderBy('code')->paginate(15);

        return view('livewire.items.item-list', [
            'items' => $items,
            'stockValue' => (float) Item::selectRaw('SUM(stock_qty * cost_price) as v')->value('v'),
            'lowStock' => Item::whereColumn('stock_qty', '<=', 'reorder_level')->count(),
        ]);
    }
}
