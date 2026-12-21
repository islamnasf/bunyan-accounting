<?php

namespace App\Livewire\Reports;

use App\Models\Partner;
use App\Services\Ledger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class Reports extends Component
{
    public string $type = 'trial-balance';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    #[Url]
    public ?int $partner_id = null;

    public function mount(string $type)
    {
        abort_unless(in_array($type, ['trial-balance', 'profit-loss', 'balance-sheet', 'vat', 'statement'], true), 404);
        $this->type = $type;
        $this->from = Carbon::now()->startOfYear()->toDateString();
        $this->to = Carbon::now()->toDateString();
        $this->partner_id = Partner::customers()->orderBy('name')->value('id');
    }

    public function render()
    {
        $from = Carbon::parse($this->from);
        $to = Carbon::parse($this->to);

        $data = match ($this->type) {
            'trial-balance' => ['rows' => Ledger::trialBalance($from, $to)],
            'profit-loss' => ['pl' => Ledger::profitLoss($from, $to)],
            'balance-sheet' => ['bs' => Ledger::balanceSheet($to)],
            'vat' => ['vat' => Ledger::vat($from, $to)],
            'statement' => ['statement' => $this->partner_id ? Ledger::partnerStatement(Partner::findOrFail($this->partner_id), $from, $to) : null],
        };

        return view('livewire.reports.reports', $data + [
            'partners' => Partner::orderBy('name')->get(),
        ]);
    }
}
