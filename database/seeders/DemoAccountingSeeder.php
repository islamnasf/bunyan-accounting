<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Branch;
use App\Models\CashAccount;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Partner;
use App\Models\User;
use App\Models\Voucher;
use App\Services\Ledger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoAccountingSeeder extends Seeder
{
    public function run(): void
    {
        if (\App\Models\Branch::query()->exists()) {
            return;
        }

        mt_srand(20261221);

        $branches = collect([
            ['code' => 'CAI', 'name_ar' => 'القاهرة - المقر الرئيسي', 'name_en' => 'Cairo - Head Office', 'city' => 'القاهرة'],
            ['code' => 'GIZ', 'name_ar' => 'الجيزة', 'name_en' => 'Giza', 'city' => 'الجيزة'],
            ['code' => 'ALX', 'name_ar' => 'الإسكندرية', 'name_en' => 'Alexandria', 'city' => 'الإسكندرية'],
        ])->map(fn ($b) => Branch::create($b + ['is_active' => true]));

        $this->seedAccounts();
        $this->seedUsers($branches);
        $cash = $this->seedCashAccounts($branches);
        $partners = $this->seedPartners();
        $items = $this->seedItems();

        $this->seedOpening($cash);
        $this->seedMonthlyExpenses($branches);
        $this->seedInvoices($branches, $partners, $items, $cash);
    }

    private function seedAccounts(): void
    {
        $tree = [
            ['1000', 'الأصول', 'Assets', 'asset', 'debit', true, null],
            ['1100', 'الأصول المتداولة', 'Current assets', 'asset', 'debit', true, '1000'],
            ['1101', 'النقدية بالخزائن', 'Cash on hand', 'asset', 'debit', false, '1100', 'cash'],
            ['1102', 'العملاء', 'Accounts receivable', 'asset', 'debit', false, '1100', 'ar'],
            ['1103', 'النقدية بالبنوك', 'Cash at bank', 'asset', 'debit', false, '1100', 'bank'],
            ['1105', 'ضريبة القيمة المضافة - مشتريات', 'VAT input', 'asset', 'debit', false, '1100', 'vat_in'],
            ['1201', 'المخزون', 'Inventory', 'asset', 'debit', false, '1100', 'inventory'],
            ['1301', 'مصروفات مدفوعة مقدماً', 'Prepaid expenses', 'asset', 'debit', false, '1100'],
            ['1500', 'الأصول الثابتة', 'Fixed assets', 'asset', 'debit', true, '1000'],
            ['1501', 'أجهزة ومعدات', 'Equipment', 'asset', 'debit', false, '1500', 'equipment'],
            ['1502', 'مجمع إهلاك الأجهزة والمعدات', 'Accumulated depreciation', 'asset', 'credit', false, '1500', 'accum_dep'],
            ['2000', 'الالتزامات', 'Liabilities', 'liability', 'credit', true, null],
            ['2100', 'الالتزامات المتداولة', 'Current liabilities', 'liability', 'credit', true, '2000'],
            ['2101', 'الموردون', 'Accounts payable', 'liability', 'credit', false, '2100', 'ap'],
            ['2103', 'ضريبة القيمة المضافة المستحقة', 'VAT payable', 'liability', 'credit', false, '2100', 'vat_out'],
            ['2105', 'مرتبات مستحقة', 'Salaries payable', 'liability', 'credit', false, '2100', 'salaries_payable'],
            ['2201', 'قروض بنكية', 'Bank loans', 'liability', 'credit', false, '2000', 'loans'],
            ['3000', 'حقوق الملكية', 'Equity', 'equity', 'credit', true, null],
            ['3101', 'رأس المال', 'Capital', 'equity', 'credit', false, '3000', 'capital'],
            ['3201', 'أرباح محتجزة', 'Retained earnings', 'equity', 'credit', false, '3000', 'retained'],
            ['4000', 'الإيرادات', 'Revenue', 'revenue', 'credit', true, null],
            ['4101', 'إيرادات المبيعات', 'Sales revenue', 'revenue', 'credit', false, '4000', 'sales'],
            ['4102', 'إيرادات أعمال المقاولات', 'Contracting revenue', 'revenue', 'credit', false, '4000', 'contracts'],
            ['4901', 'إيرادات أخرى', 'Other income', 'revenue', 'credit', false, '4000', 'other_income'],
            ['5000', 'المصروفات', 'Expenses', 'expense', 'debit', true, null],
            ['5101', 'المشتريات وتكلفة الأعمال', 'Purchases and cost of works', 'expense', 'debit', false, '5000', 'purchases'],
            ['5201', 'رواتب وأجور', 'Salaries and wages', 'expense', 'debit', false, '5000', 'salaries'],
            ['5202', 'إيجارات', 'Rent', 'expense', 'debit', false, '5000', 'rent'],
            ['5203', 'كهرباء ومياه واتصالات', 'Utilities', 'expense', 'debit', false, '5000', 'utilities'],
            ['5204', 'مصروفات تسويق وبيع', 'Marketing', 'expense', 'debit', false, '5000', 'marketing'],
            ['5205', 'مصروفات إدارية وعمومية', 'General and admin', 'expense', 'debit', false, '5000', 'admin_expense'],
            ['5206', 'إهلاك', 'Depreciation', 'expense', 'debit', false, '5000', 'depreciation'],
            ['5901', 'مصروفات أخرى', 'Other expenses', 'expense', 'debit', false, '5000', 'other_expense'],
        ];

        $ids = [];
        foreach ($tree as $row) {
            $parentCode = $row[6] ?? null;
            $account = Account::create([
                'code' => $row[0],
                'name_ar' => $row[1],
                'name_en' => $row[2],
                'type' => $row[3],
                'nature' => $row[4],
                'is_group' => $row[5],
                'parent_id' => $parentCode ? ($ids[$parentCode] ?? null) : null,
                'system_key' => $row[7] ?? null,
                'is_active' => true,
            ]);
            $ids[$row[0]] = $account->id;
        }
    }

    private function seedUsers($branches): void
    {
        User::create([
            'name' => 'أحمد سامي',
            'email' => 'admin@bunyan.demo',
            'password' => Hash::make('Demo@2026'),
            'role' => 'admin',
            'job_title' => 'المدير المالي',
            'branch_id' => $branches[0]->id,
        ]);
        User::create([
            'name' => 'هدى مصطفى',
            'email' => 'accountant@bunyan.demo',
            'password' => Hash::make('Demo@2026'),
            'role' => 'accountant',
            'job_title' => 'محاسب أول',
            'branch_id' => $branches[0]->id,
        ]);
        User::create([
            'name' => 'محمد فتحي',
            'email' => 'viewer@bunyan.demo',
            'password' => Hash::make('Demo@2026'),
            'role' => 'viewer',
            'job_title' => 'مراجع داخلي',
            'branch_id' => $branches[1]->id,
        ]);
    }

    private function seedCashAccounts($branches): array
    {
        $parentCash = Ledger::acc('cash');
        $parentBank = Ledger::acc('bank');

        $mk = function (string $code, string $nameAr, string $nameEn, int $parentId) {
            return Account::create([
                'code' => $code,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'type' => 'asset',
                'nature' => 'debit',
                'parent_id' => $parentId,
                'is_group' => false,
                'is_active' => true,
            ]);
        };

        $mainGl = $mk('1101.01', 'الخزينة الرئيسية', 'Main cash box', $parentCash->id);
        $gizaGl = $mk('1101.02', 'خزينة فرع الجيزة', 'Giza cash box', $parentCash->id);
        $nbeGl = $mk('1103.01', 'البنك الأهلي المصري', 'NBE bank account', $parentBank->id);
        $cibGl = $mk('1103.02', 'بنك CIB', 'CIB bank account', $parentBank->id);

        return [
            'main' => CashAccount::create([
                'code' => 'CASH-01', 'name_ar' => 'الخزينة الرئيسية', 'name_en' => 'Main cash box',
                'type' => 'cash', 'account_id' => $mainGl->id, 'branch_id' => $branches[0]->id,
                'opening_balance' => 0,
            ]),
            'giza' => CashAccount::create([
                'code' => 'CASH-02', 'name_ar' => 'خزينة فرع الجيزة', 'name_en' => 'Giza cash box',
                'type' => 'cash', 'account_id' => $gizaGl->id, 'branch_id' => $branches[1]->id,
                'opening_balance' => 0,
            ]),
            'nbe' => CashAccount::create([
                'code' => 'BNK-01', 'name_ar' => 'البنك الأهلي المصري', 'name_en' => 'NBE bank account',
                'type' => 'bank', 'account_id' => $nbeGl->id, 'branch_id' => $branches[0]->id,
                'bank_name' => 'البنك الأهلي المصري', 'iban' => 'EG380019000500000000263180002', 'opening_balance' => 0,
            ]),
            'cib' => CashAccount::create([
                'code' => 'BNK-02', 'name_ar' => 'بنك CIB', 'name_en' => 'CIB bank account',
                'type' => 'bank', 'account_id' => $cibGl->id, 'branch_id' => $branches[0]->id,
                'bank_name' => 'البنك التجاري الدولي', 'iban' => 'EG380019000500000000263180003', 'opening_balance' => 0,
            ]),
        ];
    }

    private function seedPartners(): array
    {
        $customers = [
            ['شركة النيل للتطوير العقاري', '0223456789', 'accounts@nile-dev.com', '512-345-678'],
            ['مجموعة الدلتا للمقاولات', '0234567890', 'finance@delta-contracting.com', '512-456-789'],
            ['شركة بيراميدز للتطوير العمراني', '0227894561', 'ap@pyramids-dev.com', '512-567-890'],
            ['مؤسسة الأمل للمقاولات', '0226543210', null, '512-678-901'],
            ['شركة الرياض للتجارة والتوريدات', '0231234567', 'info@riyadh-trade.com', '512-789-012'],
            ['شركة المستقبل للإنشاءات', '0229876543', 'accounts@future-const.com', '512-890-123'],
            ['شركة الدار الهندسية', '0225671234', null, '512-901-234'],
            ['شركة سيتي ستيل للحديد', '0232345678', 'sales@citysteel.com', '512-012-345'],
            ['شركة أوريكس للتجارة العامة', '0223459012', 'info@oryx-trade.com', '512-123-456'],
            ['مصنع السلام للطوب والبلوك', '0224561230', null, '512-234-567'],
        ];

        $suppliers = [
            ['شركة السويس للأسمنت', '0623456789', 'sales@suezcement.com', '500-111-222'],
            ['شركة عز للصلب والحديد', '0223451111', 'orders@ezsteel.com', '500-222-333'],
            ['شركة الرخام المصرية', '0223452222', null, '500-333-444'],
            ['مؤسسة النقل الثقيل للتوريدات', '0223453333', 'ops@heavy-trans.com', '500-444-555'],
            ['شركة الأدوات الكهربائية المتحدة', '0223454444', 'sales@united-elec.com', '500-555-666'],
            ['شركة الجزيرة للدهانات', '0223455555', null, '500-666-777'],
        ];

        $out = ['customers' => [], 'suppliers' => []];
        $i = 1;
        foreach ($customers as $c) {
            $out['customers'][] = Partner::create([
                'code' => 'CUS-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'type' => 'customer',
                'name' => $c[0],
                'phone' => $c[1],
                'email' => $c[2],
                'tax_number' => $c[3],
                'address' => 'القاهرة، مصر',
                'is_active' => true,
            ]);
            $i++;
        }
        $i = 1;
        foreach ($suppliers as $s) {
            $out['suppliers'][] = Partner::create([
                'code' => 'SUP-'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'type' => 'supplier',
                'name' => $s[0],
                'phone' => $s[1],
                'email' => $s[2],
                'tax_number' => $s[3],
                'address' => 'القاهرة، مصر',
                'is_active' => true,
            ]);
            $i++;
        }

        return $out;
    }

    private function seedItems(): array
    {
        $rows = [
            ['MAT-001', 'أسمنت بورتلاندي', 'Portland cement', 'طن', 3200, 3900, 120, 40],
            ['MAT-002', 'حديد تسليح 12 مم', 'Steel rebar 12mm', 'طن', 38000, 44000, 35, 10],
            ['MAT-003', 'رمل وزلط', 'Sand and gravel', 'م3', 350, 520, 400, 100],
            ['MAT-004', 'طوب طفلي', 'Clay bricks', '1000 طوبة', 2100, 2750, 220, 60],
            ['MAT-005', 'بلاط انترلوك', 'Interlock tiles', 'م2', 180, 265, 1800, 500],
            ['MAT-006', 'سيراميك أرضيات', 'Floor ceramic', 'م2', 240, 355, 950, 300],
            ['MAT-007', 'دهان بلاستيك', 'Plastic paint', 'لتر', 95, 145, 640, 150],
            ['MAT-008', 'مواسير PVC', 'PVC pipes', 'متر', 42, 68, 2200, 400],
            ['MAT-009', 'كابل كهرباء 3 مم', 'Electric cable 3mm', 'متر', 28, 45, 3000, 600],
            ['SRV-001', 'أعمال مقاولات وتركيبات', 'Contracting and installation works', 'بند', 0, 0, 0, 0],
            ['SRV-002', 'أعمال تشطيبات متكاملة', 'Full finishing works', 'م2', 0, 0, 0, 0],
            ['SRV-003', 'أعمال توريد وتركيب', 'Supply and installation', 'بند', 0, 0, 0, 0],
        ];

        $items = [];
        foreach ($rows as $r) {
            $items[] = Item::create([
                'code' => $r[0], 'name_ar' => $r[1], 'name_en' => $r[2], 'unit' => $r[3],
                'cost_price' => $r[4], 'sale_price' => $r[5], 'stock_qty' => $r[6], 'reorder_level' => $r[7],
                'is_active' => true,
            ]);
        }

        return $items;
    }

    private function seedOpening(array $cash): void
    {
        $start = Carbon::create(2026, 8, 1);

        Ledger::createEntry([
            'date' => $start->toDateString(),
            'description' => 'إيداع رأس المال - شركة الأهرام للمقاولات والتوريدات',
            'source_type' => 'opening',
        ], [
            ['account_id' => Account::where('code', '1103.01')->first()->id, 'debit' => 3000000, 'description' => 'رأس المال المدفوع'],
            ['account_id' => Ledger::acc('capital')->id, 'credit' => 3000000, 'description' => 'رأس المال'],
        ]);

        Ledger::createEntry([
            'date' => $start->addDays(2)->toDateString(),
            'description' => 'شراء معدات ومعدات موقع',
            'source_type' => 'opening',
        ], [
            ['account_id' => Ledger::acc('equipment')->id, 'debit' => 850000, 'description' => 'معدات ثقيلة ومعدات موقع'],
            ['account_id' => Account::where('code', '1103.01')->first()->id, 'credit' => 850000, 'description' => 'سداد من البنك'],
        ]);

        Ledger::createEntry([
            'date' => $start->addDays(3)->toDateString(),
            'description' => 'تغذية الخزينة الرئيسية',
            'source_type' => 'opening',
        ], [
            ['account_id' => Account::where('code', '1101.01')->first()->id, 'debit' => 250000, 'description' => 'نقدية بالخزينة'],
            ['account_id' => Account::where('code', '1103.01')->first()->id, 'credit' => 250000, 'description' => 'سحب من البنك'],
        ]);

        Ledger::createEntry([
            'date' => $start->addDays(5)->toDateString(),
            'description' => 'قرض بنكي - البنك الأهلي المصري',
            'source_type' => 'opening',
        ], [
            ['account_id' => Account::where('code', '1103.02')->first()->id, 'debit' => 1200000, 'description' => 'قرض مشروعات'],
            ['account_id' => Ledger::acc('loans')->id, 'credit' => 1200000, 'description' => 'قرض بنكي'],
        ]);

        Ledger::createEntry([
            'date' => $start->addDays(8)->toDateString(),
            'description' => 'مخزون افتتاحي - مواد بناء',
            'source_type' => 'opening',
        ], [
            ['account_id' => Ledger::acc('inventory')->id, 'debit' => 380000, 'description' => 'مخزون مواد'],
            ['account_id' => Account::where('code', '1103.01')->first()->id, 'credit' => 380000, 'description' => 'سداد من البنك'],
        ]);
    }

    private function seedMonthlyExpenses($branches): void
    {
        $months = [
            [2026, 8], [2026, 9], [2026, 10], [2026, 11], [2026, 12],
        ];

        foreach ($months as $index => [$y, $m]) {
            $date = Carbon::create($y, $m, 28);
            if ($date->isFuture()) {
                $date = Carbon::create($y, $m, 10);
            }
            if ($date->isFuture()) {
                continue;
            }

            $salaries = 215000 + ($index * 5000);
            Ledger::createEntry([
                'date' => $date->toDateString(),
                'description' => 'مرتبات شهر '.month_name($m),
                'branch_id' => $branches[0]->id,
                'source_type' => 'payroll',
            ], [
                ['account_id' => Ledger::acc('salaries')->id, 'debit' => $salaries, 'description' => 'مرتبات'],
                ['account_id' => Ledger::acc('salaries_payable')->id, 'credit' => $salaries, 'description' => 'مرتبات مستحقة'],
            ]);

            $rent = 60000;
            Ledger::createEntry([
                'date' => $date->toDateString(),
                'description' => 'إيجار مقر الشركة - '.month_name($m),
                'branch_id' => $branches[0]->id,
                'source_type' => 'expense',
            ], [
                ['account_id' => Ledger::acc('rent')->id, 'debit' => $rent, 'description' => 'إيجار'],
                ['account_id' => Account::where('code', '1103.01')->first()->id, 'credit' => $rent, 'description' => 'سداد إيجار'],
            ]);

            $utilities = 14500 + mt_rand(0, 9000);
            Ledger::createEntry([
                'date' => $date->toDateString(),
                'description' => 'كهرباء ومياه واتصالات - '.month_name($m),
                'source_type' => 'expense',
            ], [
                ['account_id' => Ledger::acc('utilities')->id, 'debit' => $utilities, 'description' => 'فواتير خدمات'],
                ['account_id' => Account::where('code', '1103.01')->first()->id, 'credit' => $utilities, 'description' => 'سداد خدمات'],
            ]);

            $marketing = 12000 + mt_rand(0, 8000);
            Ledger::createEntry([
                'date' => $date->toDateString(),
                'description' => 'مصروفات تسويق - '.month_name($m),
                'source_type' => 'expense',
            ], [
                ['account_id' => Ledger::acc('marketing')->id, 'debit' => $marketing, 'description' => 'حملات تسويق'],
                ['account_id' => Account::where('code', '1103.02')->first()->id, 'credit' => $marketing, 'description' => 'سداد'],
            ]);

            Ledger::createEntry([
                'date' => $date->toDateString(),
                'description' => 'إهلاك شهري - '.month_name($m),
                'source_type' => 'expense',
            ], [
                ['account_id' => Ledger::acc('depreciation')->id, 'debit' => 14167, 'description' => 'إهلاك معدات'],
                ['account_id' => Ledger::acc('accum_dep')->id, 'credit' => 14167, 'description' => 'مجمع الإهلاك'],
            ]);
        }
    }

    private function seedInvoices($branches, $partners, $items, $cash): void
    {
        $start = Carbon::create(2026, 8, 1);
        $today = Carbon::now();
        $salesSeq = 0;
        $purchaseSeq = 0;
        $monthIndex = 0;

        $materialItems = array_slice($items, 0, 9);
        $serviceItems = array_slice($items, 9);

        $cursor = $start->copy();
        while ($cursor->lte($today)) {
            $month = (int) $cursor->format('n');
            $isCurrentMonth = $cursor->month === $today->month && $cursor->year === $today->year;
            $lastDay = $isCurrentMonth ? max(2, $today->day) : 27;
            $growth = 1 + (0.05 * $monthIndex);

            $salesCount = $isCurrentMonth ? 9 : mt_rand(9, 12);
            $purchaseCount = $isCurrentMonth ? 4 : mt_rand(4, 6);

            for ($i = 0; $i < $salesCount; $i++) {
                $day = mt_rand(1, $lastDay);
                $date = Carbon::create($cursor->year, $month, $day);
                if ($date->gt($today)) {
                    $date = $today->copy();
                }

                $customer = $partners['customers'][mt_rand(0, count($partners['customers']) - 1)];
                $branch = $branches[mt_rand(0, count($branches) - 1)];
                $salesSeq++;

                $isDraft = ! $isCurrentMonth && $i === 0 && mt_rand(0, 3) === 0;

                $invoice = new Invoice([
                    'number' => sprintf('INV-2026-%04d', $salesSeq),
                    'type' => 'sale',
                    'partner_id' => $customer->id,
                    'branch_id' => $branch->id,
                    'date' => $date->toDateString(),
                    'due_date' => $date->copy()->addDays(mt_rand(0, 1) === 0 ? 15 : 30)->toDateString(),
                    'status' => $isDraft ? 'draft' : 'sent',
                    'notes' => null,
                    'created_by' => 1,
                ]);
                $invoice->save();

                $lineCount = mt_rand(1, 3);
                for ($l = 0; $l < $lineCount; $l++) {
                    if (mt_rand(0, 2) === 0) {
                        $item = $serviceItems[mt_rand(0, count($serviceItems) - 1)];
                        $qty = mt_rand(140, 620);
                        $price = round(mt_rand(420, 900) * $growth, 2);
                        $accountId = Ledger::acc('contracts')->id;
                    } else {
                        $item = $materialItems[mt_rand(0, count($materialItems) - 1)];
                        $qty = (float) $item->cost_price > 20000 ? mt_rand(1, 4) : mt_rand(3, 16);
                        $price = round((float) $item->sale_price * $growth, 2);
                        $accountId = Ledger::acc('sales')->id;
                    }
                    $invoice->lines()->create([
                        'item_id' => $item->id,
                        'account_id' => $accountId,
                        'description' => $item->name_ar,
                        'qty' => $qty,
                        'unit_price' => $price,
                        'discount' => mt_rand(0, 5) === 0 ? round($qty * $price * 0.03, 2) : 0,
                        'tax_rate' => 14,
                    ]);
                }

                $invoice->recalc();
                Ledger::postInvoice($invoice->refresh());

                if ($isDraft) {
                    continue;
                }

                $age = (int) $date->diffInDays($today);
                $roll = mt_rand(1, 100);

                if ($roll <= 74) {
                    $payAmount = (float) $invoice->total;
                    if ($roll > 58 && $roll <= 68 && $age < 60) {
                        $payAmount = round((float) $invoice->total * 0.45, 2);
                    }
                    if ($payAmount > 0.5) {
                        $cashAccount = match ($roll % 4) {
                            0 => $cash['giza'],
                            1 => $cash['nbe'],
                            2 => $cash['cib'],
                            default => $cash['main'],
                        };
                        $payDate = $date->copy()->addDays(mt_rand(3, 24));
                        if ($payDate->gt($today)) {
                            $payDate = $today->copy();
                        }
                        Ledger::recordPayment($invoice, $payAmount, $cashAccount->id, $payDate->toDateString());
                    }
                }
            }

            for ($i = 0; $i < $purchaseCount; $i++) {
                $day = mt_rand(1, $lastDay);
                $date = Carbon::create($cursor->year, $month, $day);
                if ($date->gt($today)) {
                    $date = $today->copy();
                }

                $supplier = $partners['suppliers'][mt_rand(0, count($partners['suppliers']) - 1)];
                $branch = $branches[mt_rand(0, 2)];
                $purchaseSeq++;

                $invoice = new Invoice([
                    'number' => sprintf('PUR-2026-%04d', $purchaseSeq),
                    'type' => 'purchase',
                    'partner_id' => $supplier->id,
                    'branch_id' => $branch->id,
                    'date' => $date->toDateString(),
                    'due_date' => $date->copy()->addDays(21)->toDateString(),
                    'status' => 'sent',
                    'created_by' => 1,
                ]);
                $invoice->save();

                $lineCount = mt_rand(1, 3);
                for ($l = 0; $l < $lineCount; $l++) {
                    $item = $materialItems[mt_rand(0, count($materialItems) - 1)];
                    $qty = (float) $item->cost_price > 20000 ? mt_rand(1, 5) : mt_rand(4, 30);
                    $price = (float) $item->cost_price;
                    $invoice->lines()->create([
                        'item_id' => $item->id,
                        'account_id' => Ledger::acc('purchases')->id,
                        'description' => $item->name_ar,
                        'qty' => $qty,
                        'unit_price' => $price,
                        'discount' => 0,
                        'tax_rate' => 14,
                    ]);
                    $item->increment('stock_qty', $qty);
                }

                $invoice->recalc();
                Ledger::postInvoice($invoice->refresh());

                $age = (int) $date->diffInDays($today);
                if (mt_rand(1, 100) <= 62) {
                    $cashAccount = mt_rand(0, 1) === 0 ? $cash['nbe'] : $cash['main'];
                    $payDate = $date->copy()->addDays(mt_rand(4, 18));
                    if ($payDate->gt($today)) {
                        $payDate = $today->copy();
                    }
                    Ledger::recordPayment($invoice, (float) $invoice->total, $cashAccount->id, $payDate->toDateString());
                }
            }

            $monthIndex++;
            $cursor->addMonthNoOverflow()->startOfMonth();
        }
    }
}
