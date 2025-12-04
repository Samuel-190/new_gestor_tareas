<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class Auth extends Component
{
    public $name;
    public $email;
    public $password;
    public $mode = 'login'; // login | register

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $response = Http::post('http://127.0.0.1:8000/api/register', [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        if ($response->failed()) {
            $this->addError('email', 'Error al registrar');
            return;
        }

        $this->mode = 'login';
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::post('http://127.0.0.1:8000/api/login', [
            'email' => $this->email,
            'password' => $this->password,
        ]);

        if ($response->failed()) {
            $this->addError('email', 'Credenciales incorrectas');
            return;
        }

        session(['token' => $response->json('token')]);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth');
    }
}

