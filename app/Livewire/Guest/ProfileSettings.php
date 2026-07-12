<?php

namespace App\Livewire\Guest;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Traits\CompressImage;

class ProfileSettings extends Component
{
    use WithFileUploads, CompressImage; // Wajib di-import untuk handle upload file

    // Properti Ubah Data / Foto
    public $name;
    public $avatar;

    // Properti Ganti Password
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        // Isi form dengan nama user yang sedang login
        $this->name = auth()->user()->name;
    }

    // Fungsi untuk memperbarui Profil & Foto
    public function updateProfile()
    {
        $user = User::find(auth()->id());

        $this->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:5120', // Izinkan upload awal sampai 5MB
        ]);

        $user->name = $this->name;

        if ($this->avatar) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // 3. AUTO KOMPRES KHUSUS AVATAR (Lebar max: 500px, Kualitas: 80%)
            $path = $this->compressAndStore($this->avatar, 'avatars', 500, 80);

            $user->avatar = $path;
        }

        $user->save();
        $this->reset('avatar');

        session()->flash('profile_success', 'Profil dan foto berhasil diperbarui!');
    }

    // Fungsi untuk mengubah Password
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = User::find(auth()->id());

        // Validasi apakah password lama sesuai
        if (!Hash::check($this->current_password, $user->password)) {
            session()->flash('password_error', 'Password saat ini salah.');
            return;
        }

        // Simpan password baru
        $user->password = Hash::make($this->new_password);
        $user->save();

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        session()->flash('password_success', 'Password berhasil diubah!');
    }

    public function render()
    {
        return view('livewire.guest.profile-settings');
    }
}