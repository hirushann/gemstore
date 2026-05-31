<?php

namespace App\Livewire\Admin\Profile;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ProfileForm extends Component
{
    public string $name = '';
    public string $email = '';
    
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile(): void
    {
        $user = auth()->user();

        $this->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name'  => $this->name,
            'email' => $this->email,
        ]);

        $this->js("Flux.toast('Profile updated successfully.')");
    }

    public function updatePassword(): void
    {
        $user = auth()->user();

        $this->validate([
            'current_password'      => 'required|current_password',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($this->password),
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->js("Flux.toast('Password updated successfully.')");
    }

    public function render(): View
    {
        return view('livewire.admin.profile.profile-form');
    }
}
