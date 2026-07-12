<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    public $name, $username, $role = 'penghuni', $password;

    public function register()
    {
        // Validasi input
        $this->validate([
            'name' => 'required|min:3',
            'username' => 'required|unique:users,username|alpha_dash', // alpha_dash: tanpa spasi
            'role' => 'required|in:pemilik,penghuni',
            'password' => 'required|min:6',
        ]);

        // Simpan ke database
        $user = User::create([
            'name' => $this->name,
            'username' => $this->username,
            'role' => $this->role,
            'password' => Hash::make($this->password), // Enkripsi password
        ]);

        // Langsung login otomatis setelah daftar
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
