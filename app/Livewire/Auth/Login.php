<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email;
    public $password;
    public $erro;

    public function login()
    {
        $credenciais = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credenciais)) {
            session()->regenerate();
            return redirect()->route('dashboard');
        }

        $this->erro = 'Email ou senha incorretos.';
    }





    public function render()
    {
        return view('livewire.auth.login');
    }
}
