<div class="card auth-card">
    <div class="auth-brand">
        <span class="brand-mark">
            <svg viewBox="0 0 24 24" fill="none" stroke="#2a1c05" stroke-width="1.8"><path d="M4 20V10a8 8 0 0 1 16 0v10"/><path d="M9 20v-9a3 3 0 0 1 6 0v9"/></svg>
        </span>
        <div>
            <div class="brand-name">{{ __('ui.brand') }}</div>
            <div class="brand-sub">{{ __('ui.product') }}</div>
        </div>
    </div>

    <h1 style="font-size:19px;margin-bottom:6px">{{ __('ui.login') }}</h1>
    <p class="hint mb-3">{{ app()->getLocale() === 'ar' ? 'نسخة تجريبية ببيانات شركة كاملة - اختار مستخدم للدخول' : 'Demo workspace with full company data - pick a user to sign in' }}</p>

    <form wire:submit="login" class="stack" style="gap:12px">
        <div class="field">
            <label>{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email' }}</label>
            <input type="email" class="input" wire:model="email" dir="ltr">
            @error('email') <span class="small" style="color:var(--red)">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label>{{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}</label>
            <input type="password" class="input" wire:model="password" dir="ltr">
        </div>
        <button type="submit" class="btn btn-primary w-full">{{ __('ui.login') }}</button>
    </form>

    <div class="divider mt-3"></div>
    <div class="hint mb-2">{{ app()->getLocale() === 'ar' ? 'دخول سريع بصلاحية:' : 'Quick sign-in as:' }}</div>
    <div class="demo-users">
        <a href="{{ route('demo.login', 'admin') }}" class="demo-user">
            <span class="list-avatar">أ</span>
            <span style="flex:1">
                <span style="display:block;font-weight:700;font-size:13px">{{ app()->getLocale() === 'ar' ? 'مدير النظام' : 'Administrator' }}</span>
                <span style="display:block;font-size:11.5px;color:var(--muted)">admin@bunyan.demo</span>
            </span>
            <x-icon name="arrow" :size="16" />
        </a>
        <a href="{{ route('demo.login', 'accountant') }}" class="demo-user">
            <span class="list-avatar">هـ</span>
            <span style="flex:1">
                <span style="display:block;font-weight:700;font-size:13px">{{ app()->getLocale() === 'ar' ? 'محاسب' : 'Accountant' }}</span>
                <span style="display:block;font-size:11.5px;color:var(--muted)">accountant@bunyan.demo</span>
            </span>
            <x-icon name="arrow" :size="16" />
        </a>
        <a href="{{ route('demo.login', 'viewer') }}" class="demo-user">
            <span class="list-avatar">م</span>
            <span style="flex:1">
                <span style="display:block;font-weight:700;font-size:13px">{{ app()->getLocale() === 'ar' ? 'مشاهد (قراءة فقط)' : 'Viewer (read only)' }}</span>
                <span style="display:block;font-size:11.5px;color:var(--muted)">viewer@bunyan.demo</span>
            </span>
            <x-icon name="arrow" :size="16" />
        </a>
    </div>
    <p class="hint mt-3" style="text-align:center">
        {{ app()->getLocale() === 'ar' ? 'كلمة المرور للجميع: Demo@2026' : 'Password for all: Demo@2026' }}
    </p>
</div>
