<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.guest')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required')]
    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password, 'is_active' => true], $this->remember)) {
            session()->regenerate();
            
            // Check if user has admin access
            if (Auth::user()->hasAnyRole(['super_admin', 'admin', 'editor'])) {
                return redirect()->intended(route('admin.dashboard'));
            }

            // If not an admin role, log them out and show error
            Auth::logout();
            $this->addError('email', 'You do not have access to the admin panel.');
            return;
        }

        $this->addError('email', 'The provided credentials do not match our records or your account is inactive.');
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
