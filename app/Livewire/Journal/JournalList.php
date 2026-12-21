<?php

namespace App\Livewire\Journal;

use App\Models\JournalEntry;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class JournalList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    public function mount()
    {
        $this->from = Carbon::now()->startOfMonth()->toDateString();
        $this->to = Carbon::now()->toDateString();
    }

    public function updated($f)
    {
        if (in_array($f, ['search', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = JournalEntry::with('lines', 'branch')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($x) => $x->where('number', 'like', '%'.$this->search.'%')->orWhere('description', 'like', '%'.$this->search.'%')))
            ->when($this->from !== '', fn ($q) => $q->whereDate('date', '>=', $this->from))
            ->when($this->to !== '', fn ($q) => $q->whereDate('date', '<=', $this->to));

        $entries = (clone $query)->orderByDesc('date')->orderByDesc('id')->paginate(15);
        $totals = (clone $query)->with('lines')->get();

        return view('livewire.journal.journal-list', [
            'entries' => $entries,
            'totalDebit' => $totals->sum(fn ($e) => $e->totalDebit()),
            'totalCredit' => $totals->sum(fn ($e) => $e->totalCredit()),
        ]);
    }
}
