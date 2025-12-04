<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.login')]
class Login extends Component
{

    #[Validate('required|min:6')]
    public $password = '';

    public $rememberMe = false;
    public $showPassword = false;
    public $errorMessage = '';

    #[Validate('required')]
    public $username = '';

    public function login()
    {
        $this->validate();

        if (Auth::attempt(
            ['username' => $this->username, 'password' => $this->password],
            $this->rememberMe
        )) {
            session()->regenerate();
            return redirect()->intended('/');
        }

        $this->errorMessage = 'Username atau password salah.';
        $this->password = '';
    }
    public function render()
    {
        return view('livewire.auth.login');
    }
}
