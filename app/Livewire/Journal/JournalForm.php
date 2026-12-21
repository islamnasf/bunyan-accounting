<?php

namespace App\Livewire\Journal;

use App\Models\Account;
use App\Models\Branch;
use App\Services\Ledger;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class JournalForm extends Component
{
    public string $date = '';

    public string $description = '';

    public ?int $branch_id = null;

    public array $lines = [];

    public function mount()
    {
        abort_unless(auth()->user()->canWrite(), 403);
        $this->date = now()->toDateString();
        $this->branch_id = Branch::orderBy('id')->value('id');
        $this->lines = [$this->blankLine(), $this->blankLine()];
    }

    private function blankLine(): array
    {
        return ['account_id' => null, 'description' => '', 'debit' => '', 'credit' => ''];
    }

    public function addLine()
    {
        $this->lines[] = $this->blankLine();
    }

    public function removeLine(int $index)
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function save()
    {
        abort_unless(auth()->user()->canWrite(), 403);

        $this->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:190',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.debit' => 'nullable|numeric|min:0',
            'lines.*.credit' => 'nullable|numeric|min:0',
        ]);

        $debits = 0.0;
        $credits = 0.0;
        foreach ($this->lines as $line) {
            $debits += (float) ($line['debit'] ?: 0);
            $credits += (float) ($line['credit'] ?: 0);
        }

        if (abs($debits - $credits) > 0.009 || $debits < 0.01) {
            $this->addError('lines', app()->getLocale() === 'ar' ? 'القيد غير متوازن: مجموع المدين لازم يساوي الدائن' : 'Entry is not balanced: total debit must equal total credit');

            return null;
        }

        $entry = Ledger::createEntry([
            'date' => $this->date,
            'description' => $this->description,
            'branch_id' => $this->branch_id,
            'source_type' => 'manual',
        ], collect($this->lines)->map(fn ($l) => [
            'account_id' => (int) $l['account_id'],
            'description' => $l['description'] ?: $this->description,
            'debit' => (float) ($l['debit'] ?: 0),
            'credit' => (float) ($l['credit'] ?: 0),
        ])->all());

        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم تسجيل القيد '.$entry->number : 'Entry '.$entry->number.' posted');

        return redirect()->route('journal.show', $entry);
    }

    public function render()
    {
        return view('livewire.journal.journal-form', [
            'accounts' => Account::postable()->orderBy('code')->get(),
            'branches' => Branch::orderBy('id')->get(),
        ]);
    }
}
