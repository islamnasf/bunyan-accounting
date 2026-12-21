<?php

namespace App\Livewire\Partners;

use App\Models\Partner;
use App\Services\Ledger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PartnerStatement extends Component
{
    public Partner $partner;

    public string $from = '';

    public string $to = '';

    public function mount(Partner $partner)
    {
        $this->partner = $partner;
        $this->from = Carbon::now()->startOfYear()->toDateString();
        $this->to = Carbon::now()->toDateString();
    }

    public function render()
    {
        $from = Carbon::parse($this->from);
        $to = Carbon::parse($this->to);
        $statement = Ledger::partnerStatement($this->partner, $from, $to);

        return view('livewire.partners.partner-statement', [
            'statement' => $statement,
        ]);
    }
}
