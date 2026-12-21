<?php

namespace App\Livewire\Admin;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Users extends Component
{
    public bool $showForm = false;

    public array $form = ['name' => '', 'email' => '', 'role' => 'accountant', 'branch_id' => null, 'job_title' => ''];

    public function mount()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function create()
    {
        $this->showForm = true;
        $this->form = ['name' => '', 'email' => '', 'role' => 'accountant', 'branch_id' => Branch::orderBy('id')->value('id'), 'job_title' => ''];
    }

    public function save()
    {
        $this->validate([
            'form.name' => 'required|string|max:190',
            'form.email' => 'required|email|unique:users,email',
            'form.role' => 'required|in:admin,accountant,viewer',
        ]);

        User::create($this->form + ['password' => Hash::make('Demo@2026')]);
        $this->showForm = false;
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تمت إضافة المستخدم' : 'User added');
    }

    public function changeRole(int $userId, string $role)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        if (! in_array($role, User::ROLES, true)) {
            return;
        }
        User::findOrFail($userId)->update(['role' => $role]);
        session()->flash('ok', app()->getLocale() === 'ar' ? 'تم تحديث الصلاحية' : 'Role updated');
    }

    public function render()
    {
        return view('livewire.admin.users', [
            'users' => User::with('branch')->orderBy('id')->get(),
            'branches' => Branch::orderBy('id')->get(),
        ]);
    }
}
