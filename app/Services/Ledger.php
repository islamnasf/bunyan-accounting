<?php

namespace App\Services;

use App\Models\Account;
use App\Models\CashAccount;
use App\Models\Invoice;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Payment;
use App\Models\Partner;
use App\Models\Voucher;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Ledger
{
    public static function acc(string $key): Account
    {
        $account = Account::where('system_key', $key)->first();
        if (! $account) {
            throw new \RuntimeException("Missing system account: {$key}");
        }

        return $account;
    }

    public static function nextNumber(string $prefix, string $modelClass): string
    {
        $year = now()->format('Y');
        $like = $prefix.'-'.$year.'-%';
        $last = $modelClass::where('number', 'like', $like)->orderByDesc('id')->value('number');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return sprintf('%s-%s-%04d', $prefix, $year, $seq);
    }

    /**
     * Create a balanced journal entry.
     */
    public static function createEntry(array $data, array $lines): JournalEntry
    {
        $debits = 0.0;
        $credits = 0.0;
        foreach ($lines as $line) {
            $debits += round((float) ($line['debit'] ?? 0), 2);
            $credits += round((float) ($line['credit'] ?? 0), 2);
        }

        if (abs($debits - $credits) > 0.009) {
            throw new \InvalidArgumentException('UNBALANCED:'.$debits.':'.$credits);
        }

        return DB::transaction(function () use ($data, $lines) {
            $entry = JournalEntry::create([
                'number' => self::nextNumber('JV', JournalEntry::class),
                'date' => $data['date'],
                'description' => $data['description'],
                'branch_id' => $data['branch_id'] ?? null,
                'source_type' => $data['source_type'] ?? null,
                'source_id' => $data['source_id'] ?? null,
                'is_posted' => true,
                'created_by' => auth()->id(),
            ]);

            foreach ($lines as $line) {
                if (abs((float) ($line['debit'] ?? 0)) < 0.005 && abs((float) ($line['credit'] ?? 0)) < 0.005) {
                    continue;
                }
                JournalLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $line['account_id'],
                    'description' => $line['description'] ?? null,
                    'debit' => round((float) ($line['debit'] ?? 0), 2),
                    'credit' => round((float) ($line['credit'] ?? 0), 2),
                ]);
            }

            return $entry;
        });
    }

    /**
     * Post a sales or purchase invoice to the ledger.
     */
    public static function postInvoice(Invoice $invoice): ?JournalEntry
    {
        if ($invoice->status === 'draft') {
            return null;
        }

        if ($invoice->journal_entry_id) {
            return $invoice->journalEntry;
        }

        $invoice->loadMissing('lines');
        $lines = [];
        $label = $invoice->number;

        if ($invoice->type === 'sale') {
            $lines[] = [
                'account_id' => self::acc('ar')->id,
                'debit' => (float) $invoice->total,
                'description' => 'فاتورة بيع '.$label,
            ];

            $buckets = [];
            foreach ($invoice->lines as $line) {
                $accId = $line->account_id ?: self::acc('sales')->id;
                $buckets[$accId] = ($buckets[$accId] ?? 0) + (float) $line->line_total;
            }
            foreach ($buckets as $accId => $net) {
                $lines[] = [
                    'account_id' => $accId,
                    'credit' => round($net, 2),
                    'description' => 'إيراد فاتورة '.$label,
                ];
            }
            if ((float) $invoice->tax_total > 0) {
                $lines[] = [
                    'account_id' => self::acc('vat_out')->id,
                    'credit' => (float) $invoice->tax_total,
                    'description' => 'ض.ق.م مخرجات '.$label,
                ];
            }
        } else {
            $buckets = [];
            foreach ($invoice->lines as $line) {
                $accId = $line->account_id ?: self::acc('purchases')->id;
                $buckets[$accId] = ($buckets[$accId] ?? 0) + (float) $line->line_total;
            }
            foreach ($buckets as $accId => $net) {
                $lines[] = [
                    'account_id' => $accId,
                    'debit' => round($net, 2),
                    'description' => 'مشتريات فاتورة '.$label,
                ];
            }
            if ((float) $invoice->tax_total > 0) {
                $lines[] = [
                    'account_id' => self::acc('vat_in')->id,
                    'debit' => (float) $invoice->tax_total,
                    'description' => 'ض.ق.م مدخلات '.$label,
                ];
            }
            $lines[] = [
                'account_id' => self::acc('ap')->id,
                'credit' => (float) $invoice->total,
                'description' => 'فاتورة شراء '.$label,
            ];
        }

        $entry = self::createEntry([
            'date' => $invoice->date,
            'description' => ($invoice->type === 'sale' ? 'فاتورة بيع ' : 'فاتورة شراء ').$label.' - '.$invoice->partner?->name,
            'branch_id' => $invoice->branch_id,
            'source_type' => $invoice->type === 'sale' ? 'invoice_sale' : 'invoice_purchase',
            'source_id' => $invoice->id,
        ], $lines);

        $invoice->forceFill(['journal_entry_id' => $entry->id])->save();

        return $entry;
    }

    /**
     * Post a receipt / payment voucher.
     */
    public static function postVoucher(Voucher $voucher): ?JournalEntry
    {
        if ($voucher->journal_entry_id) {
            return $voucher->journalEntry;
        }

        $cash = $voucher->cashAccount;
        $cashAccountId = $cash?->account_id ?: self::acc('cash')->id;
        $amount = (float) $voucher->amount;
        $lines = [];

        if ($voucher->type === 'receipt') {
            $lines[] = ['account_id' => $cashAccountId, 'debit' => $amount, 'description' => 'قبض '.$voucher->number];
            if ($voucher->partner) {
                $key = $voucher->partner->type === 'supplier' ? 'ap' : 'ar';
                $lines[] = ['account_id' => self::acc($key)->id, 'credit' => $amount, 'description' => $voucher->partner->name];
            } else {
                $lines[] = ['account_id' => self::acc('other_income')->id, 'credit' => $amount, 'description' => 'إيراد آخر'];
            }
        } else {
            if ($voucher->partner) {
                $key = $voucher->partner->type === 'customer' ? 'ar' : 'ap';
                $lines[] = ['account_id' => self::acc($key)->id, 'debit' => $amount, 'description' => $voucher->partner->name];
            } else {
                $lines[] = ['account_id' => self::acc('admin_expense')->id, 'debit' => $amount, 'description' => 'مصروف'];
            }
            $lines[] = ['account_id' => $cashAccountId, 'credit' => $amount, 'description' => 'صرف '.$voucher->number];
        }

        $entry = self::createEntry([
            'date' => $voucher->date,
            'description' => ($voucher->type === 'receipt' ? 'سند قبض ' : 'سند صرف ').$voucher->number,
            'branch_id' => $voucher->branch_id,
            'source_type' => $voucher->type === 'receipt' ? 'voucher_receipt' : 'voucher_payment',
            'source_id' => $voucher->id,
        ], $lines);

        $voucher->forceFill(['journal_entry_id' => $entry->id])->save();

        return $entry;
    }

    /**
     * Record a payment against an invoice: creates the voucher, journal entry and payment row.
     */
    public static function recordPayment(Invoice $invoice, float $amount, int $cashAccountId, ?string $date = null, ?string $notes = null): Voucher
    {
        return DB::transaction(function () use ($invoice, $amount, $cashAccountId, $date, $notes) {
            $amount = round($amount, 2);
            $date = $date ?: now()->toDateString();
            $isReceipt = $invoice->type === 'sale';

            $voucher = Voucher::create([
                'number' => self::nextNumber($isReceipt ? 'RV' : 'PV', Voucher::class),
                'type' => $isReceipt ? 'receipt' : 'payment',
                'date' => $date,
                'partner_id' => $invoice->partner_id,
                'cash_account_id' => $cashAccountId,
                'branch_id' => $invoice->branch_id,
                'amount' => $amount,
                'method' => 'cash',
                'reference' => $invoice->number,
                'notes' => $notes ?: ('دفعة على فاتورة '.$invoice->number),
                'created_by' => auth()->id(),
            ]);

            self::postVoucher($voucher);

            Payment::create([
                'invoice_id' => $invoice->id,
                'date' => $date,
                'amount' => $amount,
                'cash_account_id' => $cashAccountId,
                'voucher_id' => $voucher->id,
                'notes' => $notes,
            ]);

            $invoice->paid_total = round((float) $invoice->paid_total + $amount, 2);
            self::refreshStatus($invoice);
            $invoice->save();

            return $voucher;
        });
    }

    public static function refreshStatus(Invoice $invoice): void
    {
        if ($invoice->status === 'draft') {
            return;
        }
        $total = (float) $invoice->total;
        $paid = (float) $invoice->paid_total;

        if ($paid + 0.009 >= $total && $total > 0) {
            $invoice->status = 'paid';
        } elseif ($paid > 0.009) {
            $invoice->status = 'partial';
        } else {
            $invoice->status = 'sent';
        }
    }

    /**
     * Signed movement of an account in a date range: debit - credit.
     */
    public static function movement(?Carbon $from, Carbon $to, bool $upToOnly = false): array
    {
        $query = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.is_posted', true)
            ->whereDate('journal_entries.date', '<=', $to->toDateString());

        if ($from && ! $upToOnly) {
            $query->whereDate('journal_entries.date', '>=', $from->toDateString());
        }

        return $query
            ->selectRaw('journal_lines.account_id as account_id, COALESCE(SUM(journal_lines.debit),0) as debit, COALESCE(SUM(journal_lines.credit),0) as credit')
            ->groupBy('journal_lines.account_id')
            ->get()
            ->keyBy('account_id')
            ->map(fn ($row) => ['debit' => (float) $row->debit, 'credit' => (float) $row->credit])
            ->all();
    }

    public static function trialBalance(Carbon $from, Carbon $to): array
    {
        $opening = self::movement(null, $from->copy()->subDay(), true);
        $period = self::movement($from, $to);

        $rows = [];
        foreach (Account::postable()->orderBy('code')->get() as $account) {
            $open = $opening[$account->id] ?? ['debit' => 0.0, 'credit' => 0.0];
            $per = $period[$account->id] ?? ['debit' => 0.0, 'credit' => 0.0];
            $openingSigned = round($open['debit'] - $open['credit'], 2);
            $closingSigned = round($openingSigned + $per['debit'] - $per['credit'], 2);

            if (abs($openingSigned) < 0.005 && abs($per['debit']) < 0.005 && abs($per['credit']) < 0.005) {
                continue;
            }

            $rows[] = [
                'account' => $account,
                'opening' => $openingSigned,
                'debit' => round($per['debit'], 2),
                'credit' => round($per['credit'], 2),
                'closing' => $closingSigned,
            ];
        }

        return $rows;
    }

    public static function profitLoss(Carbon $from, Carbon $to): array
    {
        $period = self::movement($from, $to);
        $revenues = [];
        $expenses = [];
        $totalRevenue = 0.0;
        $totalExpense = 0.0;

        foreach (Account::postable()->whereIn('type', ['revenue', 'expense'])->orderBy('code')->get() as $account) {
            $row = $period[$account->id] ?? ['debit' => 0.0, 'credit' => 0.0];
            $amount = $account->type === 'revenue'
                ? round($row['credit'] - $row['debit'], 2)
                : round($row['debit'] - $row['credit'], 2);

            if (abs($amount) < 0.005) {
                continue;
            }

            if ($account->type === 'revenue') {
                $revenues[] = ['account' => $account, 'amount' => $amount];
                $totalRevenue += $amount;
            } else {
                $expenses[] = ['account' => $account, 'amount' => $amount];
                $totalExpense += $amount;
            }
        }

        return [
            'revenues' => $revenues,
            'expenses' => $expenses,
            'total_revenue' => round($totalRevenue, 2),
            'total_expense' => round($totalExpense, 2),
            'net' => round($totalRevenue - $totalExpense, 2),
        ];
    }

    public static function balanceSheet(Carbon $to): array
    {
        $all = self::movement(null, $to, true);
        $accounts = Account::postable()->orderBy('code')->get();

        $assets = [];
        $liabilities = [];
        $equity = [];
        $totalAssets = 0.0;
        $totalLiabilities = 0.0;
        $totalEquityAccounts = 0.0;
        $revenue = 0.0;
        $expense = 0.0;

        foreach ($accounts as $account) {
            $row = $all[$account->id] ?? ['debit' => 0.0, 'credit' => 0.0];
            $debitNature = round($row['debit'] - $row['credit'], 2);
            $creditNature = round($row['credit'] - $row['debit'], 2);

            switch ($account->type) {
                case 'asset':
                    if (abs($debitNature) >= 0.005) {
                        $assets[] = ['account' => $account, 'amount' => $debitNature];
                        $totalAssets += $debitNature;
                    }
                    break;
                case 'liability':
                    if (abs($creditNature) >= 0.005) {
                        $liabilities[] = ['account' => $account, 'amount' => $creditNature];
                        $totalLiabilities += $creditNature;
                    }
                    break;
                case 'equity':
                    if (abs($creditNature) >= 0.005) {
                        $equity[] = ['account' => $account, 'amount' => $creditNature];
                        $totalEquityAccounts += $creditNature;
                    }
                    break;
                case 'revenue':
                    $revenue += $creditNature;
                    break;
                case 'expense':
                    $expense += $debitNature;
                    break;
            }
        }

        $profit = round($revenue - $expense, 2);

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => round($totalAssets, 2),
            'total_liabilities' => round($totalLiabilities, 2),
            'equity_accounts' => round($totalEquityAccounts, 2),
            'profit' => $profit,
            'total_equity' => round($totalEquityAccounts + $profit, 2),
            'total_liabilities_equity' => round($totalLiabilities + $totalEquityAccounts + $profit, 2),
        ];
    }

    public static function vat(Carbon $from, Carbon $to): array
    {
        $period = self::movement($from, $to);
        $out = self::acc('vat_out');
        $in = self::acc('vat_in');

        $outRow = $period[$out->id] ?? ['debit' => 0.0, 'credit' => 0.0];
        $inRow = $period[$in->id] ?? ['debit' => 0.0, 'credit' => 0.0];

        $output = round($outRow['credit'] - $outRow['debit'], 2);
        $input = round($inRow['debit'] - $inRow['credit'], 2);

        $salesBase = Invoice::sales()->posted()->whereBetween('date', [$from->toDateString(), $to->toDateString()])->sum('subtotal');
        $purchaseBase = Invoice::purchases()->posted()->whereBetween('date', [$from->toDateString(), $to->toDateString()])->sum('subtotal');

        return [
            'output' => $output,
            'input' => $input,
            'net' => round($output - $input, 2),
            'sales_base' => round((float) $salesBase, 2),
            'purchase_base' => round((float) $purchaseBase, 2),
        ];
    }

    public static function partnerStatement(Partner $partner, Carbon $from, Carbon $to): array
    {
        $isCustomer = $partner->type !== 'supplier';
        $rows = [];

        $openingInvoice = $partner->invoices()->posted()->whereDate('date', '<', $from->toDateString())->sum('total');
        $openingPaid = $partner->invoices()->whereDate('date', '<', $from->toDateString())->sum('paid_total');
        $opening = round((float) $partner->opening_balance + (float) $openingInvoice - (float) $openingPaid, 2);

        $invoices = $partner->invoices()->posted()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('date')->get();

        foreach ($invoices as $invoice) {
            $rows[] = [
                'date' => $invoice->date,
                'ref' => $invoice->number,
                'label' => $invoice->type === 'sale' ? 'فاتورة بيع' : 'فاتورة شراء',
                'debit' => (float) $invoice->total,
                'credit' => 0.0,
            ];
        }

        $payments = Payment::query()
            ->join('invoices', 'invoices.id', '=', 'payments.invoice_id')
            ->where('invoices.partner_id', $partner->id)
            ->whereBetween('payments.date', [$from->toDateString(), $to->toDateString()])
            ->select('payments.*')
            ->orderBy('payments.date')
            ->get();

        foreach ($payments as $payment) {
            $rows[] = [
                'date' => $payment->date,
                'ref' => optional($payment->voucher_id ? Voucher::find($payment->voucher_id) : null)->number ?? '-',
                'label' => 'دفعة',
                'debit' => 0.0,
                'credit' => (float) $payment->amount,
            ];
        }

        usort($rows, fn ($a, $b) => $a['date'] <=> $b['date']);

        $balance = $opening;
        foreach ($rows as &$row) {
            $balance = round($balance + $row['debit'] - $row['credit'], 2);
            $row['balance'] = $balance;
        }

        return [
            'opening' => $opening,
            'rows' => $rows,
            'closing' => $balance,
            'is_customer' => $isCustomer,
        ];
    }
}
