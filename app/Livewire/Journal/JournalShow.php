<?php

namespace App\Livewire\Journal;

use App\Models\JournalEntry;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class JournalShow extends Component
{
    public JournalEntry $entry;

    public function mount(JournalEntry $entry)
    {
        $this->entry = $entry->load('lines.account', 'branch');
    }

    public function render()
    {
        return view('livewire.journal.journal-show');
    }
}
