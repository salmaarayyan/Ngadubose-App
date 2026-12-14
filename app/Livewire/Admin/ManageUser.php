<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ManageUser extends Component
{
    use WithPagination;

    public $userId;

    public $nama;

    public $email;

    public $nomor_hp;

    public $password;

    public $isOpen = false;

    public $isEditMode = false;

    #[Url(except: '')]
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'nomor_hp' => ['required', 'string', 'max:15', Rule::unique('users', 'nomor_hp')->ignore($this->userId)],
            'password' => $this->isEditMode ? 'nullable|string|min:8' : 'required|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => config('wbs.admin.users.validation_required'),
            'email.unique' => config('wbs.admin.users.email_unique'),
            'nomor_hp.unique' => config('wbs.admin.users.phone_unique'),
            'password.required' => config('wbs.admin.users.password_required'),
            'password.min' => config('wbs.admin.users.password_min'),
        ];
    }

    private function normalizeInput(): void
    {
        $this->email = strtolower(trim((string) $this->email));
        $this->nomor_hp = preg_replace('/\D/', '', (string) $this->nomor_hp);
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-user', [
            'users' => $users,
        ])->layout('layouts.admin');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->isEditMode = false;
        $this->isOpen = true;
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->nama = $user->nama;
        $this->email = $user->email;
        $this->nomor_hp = $user->nomor_hp;
        $this->password = '';

        $this->isEditMode = true;
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->userId = null;
        $this->nama = '';
        $this->email = '';
        $this->nomor_hp = '';
        $this->password = '';
        $this->resetValidation();
    }

    public function save()
    {
        $this->normalizeInput();
        $this->validate();

        if ($this->isEditMode) {
            $user = User::findOrFail($this->userId);
            $user->nama = $this->nama;
            $user->email = $this->email;
            $user->nomor_hp = $this->nomor_hp;

            if (! empty($this->password)) {
                $user->password = $this->password;
            }

            $user->save();
            session()->flash('success', config('wbs.admin.users.updated'));
        } else {
            User::create([
                'nama' => $this->nama,
                'email' => $this->email,
                'nomor_hp' => $this->nomor_hp,
                'password' => $this->password,
            ]);

            session()->flash('success', config('wbs.admin.users.saved'));
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            session()->flash('error', config('wbs.admin.users.delete_self'));

            return;
        }

        $user->delete();
        session()->flash('success', config('wbs.admin.users.deleted'));
    }
}
