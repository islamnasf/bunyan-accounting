<?php

namespace App\Livewire;

use App\Models\CashAccount;
use App\Models\Invoice;
use App\Models\Partner;
use App\Services\Ledger;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $today = Carbon::now();
        $monthStart = $today->copy()->startOfMonth();
        $prevStart = $today->copy()->subMonthNoOverflow()->startOfMonth();
        $prevEnd = $today->copy()->subMonthNoOverflow()->endOfMonth();

        $pl = Ledger::profitLoss($monthStart, $today);
        $plPrev = Ledger::profitLoss($prevStart, $prevEnd);

        $openSales = Invoice::sales()->posted()->whereRaw('total - paid_total > 0.01')->get();
        $receivables = round($openSales->sum(fn ($i) => $i->due()), 2);
        $overdueInvoices = $openSales->filter(fn ($i) => $i->isOverdue())->sortBy('due_date');
        $overdueTotal = round($overdueInvoices->sum(fn ($i) => $i->due()), 2);

        $payables = round(Invoice::purchases()->posted()->whereRaw('total - paid_total > 0.01')->get()->sum(fn ($i) => $i->due()), 2);

        $vat = Ledger::vat($monthStart, $today);

        $cashAccounts = CashAccount::with('account')->get()->map(fn ($c) => [
            'name' => $c->name(),
            'type' => $c->type,
            'balance' => $c->balance(),
            'branch' => $c->branch?->name(),
        ]);
        $cashTotal = round($cashAccounts->sum('balance'), 2);

        $chart = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = $today->copy()->subMonthsNoOverflow($i)->startOfMonth();
            $end = $start->copy()->endOfMonth()->min($today);
            $row = Ledger::profitLoss($start, $end);
            $chart[] = [
                'label' => month_name((int) $start->format('n')),
                'revenue' => $row['total_revenue'],
                'expense' => $row['total_expense'],
            ];
        }
        $chartMax = max(1, collect($chart)->max(fn ($r) => max($r['revenue'], $r['expense'])));

        $aging = ['d0_30' => 0.0, 'd31_60' => 0.0, 'd61_90' => 0.0, 'd90' => 0.0];
        foreach ($openSales as $invoice) {
            $days = $invoice->due_date ? (int) $invoice->due_date->diffInDays($today, false) : 0;
            $late = -$days;
            if ($late <= 0) {
                $aging['d0_30'] += (float) $invoice->due();
            } elseif ($late <= 30) {
                $aging['d0_30'] += (float) $invoice->due();
            } elseif ($late <= 60) {
                $aging['d31_60'] += (float) $invoice->due();
            } elseif ($late <= 90) {
                $aging['d61_90'] += (float) $invoice->due();
            } else {
                $aging['d90'] += (float) $invoice->due();
            }
        }

        $recent = Invoice::with('partner')->orderByDesc('date')->orderByDesc('id')->limit(7)->get();

        $topCustomers = Partner::customers()
            ->select('partners.*')
            ->selectRaw('(select coalesce(sum(total),0) from invoices where invoices.partner_id = partners.id and invoices.type = ? and invoices.status != ?) as revenue', ['sale', 'draft'])
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        $monthDelta = $plPrev['total_revenue'] > 0
            ? round((($pl['total_revenue'] - $plPrev['total_revenue']) / $plPrev['total_revenue']) * 100, 1)
            : null;

        return view('livewire.dashboard', [
            'pl' => $pl,
            'monthDelta' => $monthDelta,
            'receivables' => $receivables,
            'receivableCount' => $openSales->count(),
            'overdueTotal' => $overdueTotal,
            'overdueCount' => $overdueInvoices->count(),
            'overdueInvoices' => $overdueInvoices->take(5),
            'payables' => $payables,
            'vat' => $vat,
            'cashAccounts' => $cashAccounts,
            'cashTotal' => $cashTotal,
            'chart' => $chart,
            'chartMax' => $chartMax,
            'aging' => $aging,
            'recent' => $recent,
            'topCustomers' => $topCustomers,
        ]);
    }
}
