<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $username, $password;

    public function login()
    {
        $credentials = $this->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Cek login menggunakan username
        if (Auth::attempt(['username' => $this->username, 'password' => $this->password])) {
            session()->regenerate(); // Mencegah serangan session fixation
            return redirect()->route('dashboard');
        }

        // Jika salah, tampilkan pesan error di kolom username
        $this->addError('username', 'Username atau password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}