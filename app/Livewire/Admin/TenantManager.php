<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Room;

class TenantManager extends Component
{
    public $selectedUserId;
    public $selectedRoomId;

    // Fungsi untuk memasukkan penghuni ke dalam kamar (Check-in)
    public function assignRoom()
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'selectedRoomId' => 'required|exists:rooms,id',
        ]);

        // 1. Cari User dan Kamar
        $user = User::findOrFail($this->selectedUserId);
        $room = Room::findOrFail($this->selectedRoomId);

        // 2. Simpan room_id ke user dan PAKSA simpan ke database
        $user->room_id = $room->id;
        $user->save(); // Menggunakan save() agar lebih pasti masuk ke DB

        // 3. Ubah status kamar jadi terisi dan paksa simpan
        $room->status = 'terisi';
        $room->save();

        // 4. Reset inputan form select
        $this->reset(['selectedUserId', 'selectedRoomId']);

        // Opsional: berikan pesan sukses (bisa dicek di log)
        logger("User {$user->name} berhasil dimasukkan ke Kamar {$room->room_number}");
    }

    // Fungsi untuk mengeluarkan penghuni dari kamar (Check-out)
    public function removeRoom($userId)
    {
        $user = User::find($userId);

        if ($user && $user->room_id) {
            $oldRoomId = $user->room_id;

            // 1. Putus hubungan user dengan kamar
            $user->room_id = null;
            $user->save();

            // 2. Ubah status kamar menjadi kosong
            $room = Room::find($oldRoomId);
            if ($room) {
                $room->status = 'kosong';
                $room->save();
            }

            // 3. PAKSA LIVEWIRE UNTUK MERESET CACHE MODEL AGAR VIEW TAMPILAN BERUBAH
            $user->unsetRelation('room');

            // 4. Tutup modal secara otomatis lewat backend
            $this->js("\$flux.modal('confirm-checkout-{$userId}').close()");
        }
    }

    public function render()
    {
        return view('livewire.admin.tenant-manager', [
            // Ambil semua user yang rolenya 'penghuni'
            'tenants' => User::where('role', 'penghuni')->with('room')->get(),
            // Ambil hanya kamar yang statusnya masih 'kosong' untuk pilihan form
            'availableRooms' => Room::where('status', 'kosong')->orderBy('room_number', 'asc')->get()
        ]);
    }
}