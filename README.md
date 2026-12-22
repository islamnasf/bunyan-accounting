# بنيان للحسابات | Bunyan Accounting

نظام محاسبة وإدارة مالية كامل، عربي وإنجليزي، بيشتغل من المتصفح على اللابتوب والموبايل.
A full bilingual (Arabic / English) accounting and finance system for the browser, on desktop and mobile.

- **ديمو مباشر بدون تسجيل / Live demo, no signup:** https://bunyan-accounting.onrender.com/demo/admin
- **فيديو ٧١ ثانية / 71-second video:** https://drive.google.com/file/d/1oFxcnq5QlhA9XcRDunLtN9sNI_W1cRSm/view
- **بيانات الدخول للتجربة / Demo users:** `admin@bunyan.demo` · `accountant@bunyan.demo` · `viewer@bunyan.demo` — password `Demo@2026` (كلمة السر علنية عن قصد، الديمو مفتوح للكل / public on purpose, the demo is open to everyone)

![Dashboard](docs/screenshots/dashboard.png)

## المميزات | Features

- **فواتير بيع وشراء** بالبنود والخصم والضريبة (١٤٪ قابلة للتعديل لكل شركة) وحالات واضحة: مسودة، مرسلة، مدفوعة جزئيًا، متأخرة.
- **ترحيل تلقائي مزدوج:** كل فاتورة أو سند بينزل قيوده في دفتر اليومية لوحده.
- **خزائن وبنوك** مع سندات قبض وصرف وأرصدة لحظية.
- **عملاء وموردون** بكشوف حساب، و**أصناف ومخزون** بسيط.
- **دليل حسابات جاهز** على شكل شجرة، مع **ميزان مراجعة، أرباح وخسائر، ميزانية عمومية، وتقرير ضريبة القيمة المضافة**.
- **صلاحيات** لكل موظف: مدير، محاسب، مشاهد. و**فروع متعددة**.
- **لوحة تحكم** بأرقام حقيقية من الدفاتر: الإيرادات، المصروفات، المستحقات، المتأخرات، أعمار الديون، أكبر العملاء، حركة الخزائن.
- **عربي وإنجليزي** بضغطة، مع وضع ليلي، وتصميم يشتغل على الموبايل.

- Sales and purchase invoices with line items, discounts and per-company VAT, with clear statuses: draft, sent, partially paid, overdue.
- Automatic double-entry: every invoice and voucher posts its own journal entries.
- Cash boxes and banks with receipt and payment vouchers.
- Customers and suppliers with statements, plus items and simple inventory.
- A ready chart of accounts tree, trial balance, profit and loss, balance sheet and VAT report.
- Per-user roles (admin, accountant, viewer) and multiple branches.
- A dashboard built on real ledger numbers: revenue, expenses, receivables, overdue, aging, top customers, cash movement.
- Arabic and English with one click, dark mode, and a layout that works on mobile.

## التقنيات | Tech stack

| | |
|---|---|
| Framework | Laravel 12 |
| UI | Livewire 3 (full-page components, no SPA) |
| Language | PHP 8.4 |
| Styling | Tailwind CSS 4 |
| Build | Vite 7 |
| Database | SQLite (portable; swap the driver for MySQL/Postgres) |
| Deploy | Docker on Render |

## التشغيل محليًا | Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

افتح `http://127.0.0.1:8000` وادخل بـ `admin@bunyan.demo` / `Demo@2026`.
Open `http://127.0.0.1:8000` and sign in with `admin@bunyan.demo` / `Demo@2026`.

الديمو بيجي مع بيانات شركة مقاولات واقعية: عملاء، موردون، فواتير، مشتريات، خزائن، وقيود — كلها متسقة مع بعضها.
The seed data is a realistic contracting company: customers, suppliers, invoices, purchases, cash boxes and journal entries that all tie together.

## الشاشات | Screens

| الفواتير | إنشاء فاتورة |
|---|---|
| ![Invoices](docs/screenshots/invoices.png) | ![New invoice](docs/screenshots/invoice-create.png) |

| العملاء والموردون | الخزائن والبنوك |
|---|---|
| ![Partners](docs/screenshots/partners.png) | ![Cash](docs/screenshots/cash.png) |

| القيود اليومية | ميزان المراجعة |
|---|---|
| ![Journal](docs/screenshots/journal.png) | ![Trial balance](docs/screenshots/trial-balance.png) |

| المستخدمين والصلاحيات | الموبايل |
|---|---|
| ![Users](docs/screenshots/users.png) | ![Mobile](docs/screenshots/mobile-dashboard.png) |

باقي الشاشات (فواتير الموبايل، الخزائن، القيود) في مجلد `docs/screenshots`.

## بنية المشروع | Project structure

```
app/Livewire/          شاشات Livewire: الفواتير، المشتريات، الخزائن، القيود، التقارير، الصلاحيات
app/Models/            Company, Branch, Partner, Item, Invoice, InvoiceLine, Voucher, JournalEntry, Account ...
app/Services/          الترحيل المحاسبي وقواعد الترقيم والتقارير
database/seeders/      بيانات الديمو (شركة مقاولات)
resources/views/       القوالب: التصميم، صفحة العرض، الشاشات
routes/web.php         المسارات
```

## ملاحظات | Notes

- الديمو على خطة استضافة مجانية، فأول فتح بعد فترة سكون ممكن ياخد حوالي ٥٠ ثانية لحد ما يفتح.
- البيانات في الديمو مش محمية عن قصد: أي حد يقدر يدخل ويجرّب ويعدّل. متحطش فيها بيانات حقيقية.
- الكود منشور للعرض والتقييم فقط. الحقوق محفوظة، شوف [LICENSE](LICENSE).
- The demo runs on free hosting, so the first visit after it has been idle can take about 50 seconds to wake up.
- Demo data is intentionally open: anyone can sign in and change things. Never put real data in it.
- Published for viewing and evaluation only. All rights reserved, see [LICENSE](LICENSE).

---

«بنيان سوفتوير | Bunyan Software» — https://wa.me/201225933893
