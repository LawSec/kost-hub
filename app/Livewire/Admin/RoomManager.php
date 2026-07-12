<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Room;

class RoomManager extends Component
{
    // Properti Form Input
    public $room_number, $price, $description, $status = 'kosong';

    // Properti Pendukung Mode Edit
    public $roomId;
    public $isEditMode = false;

    // Aturan Validasi Input
    protected function rules()
    {
        return [
            'room_number' => 'required|unique:rooms,room_number,' . $this->roomId,
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:kosong,terisi',
        ];
    }

    // Fungsi Simpan (Bisa Tambah Baru atau Update Data Lama)
    public function save()
    {
        $this->validate();

        if ($this->isEditMode) {
            $room = Room::find($this->roomId);
            $room->update([
                'room_number' => $this->room_number,
                'price' => $this->price,
                'description' => $this->description,
                'status' => $this->status,
            ]);
            $this->isEditMode = false;
        } else {
            Room::create([
                'room_number' => $this->room_number,
                'price' => $this->price,
                'description' => $this->description,
                'status' => 'kosong',
            ]);
        }

        // Reset semua form inputan biar kosong kembali
        $this->reset(['room_number', 'price', 'description', 'status', 'roomId']);
    }

    // Memicu Mode Edit & Mengisi Form dengan Data Lama
    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $this->roomId = $room->id;
        $this->room_number = $room->room_number;
        $this->price = $room->price;
        $this->description = $room->description;
        $this->status = $room->status;
        $this->isEditMode = true;
    }

    // Membatalkan Mode Edit
    public function cancelEdit()
    {
        $this->reset(['room_number', 'price', 'description', 'status', 'roomId']);
        $this->isEditMode = false;
    }

    // Fungsi Hapus Kamar
    public function delete($id)
    {
        Room::findOrFail($id)->delete();
    }

    // Fungsi untuk memperbaiki status kamar yang tidak sinkron secara otomatis
    public function syncRoomStatuses()
    {
        Room::all()->each(function ($room) {
            // Hitung jumlah orang yang menempati kamar ini
            $occupantCount = \App\Models\User::where('room_id', $room->id)->count();

            if ($occupantCount > 0) {
                $room->update(['status' => 'terisi']);
            } else {
                $room->update(['status' => 'kosong']);
            }
        });

        // Tampilkan notifikasi atau refresh komponen
        $this->dispatch('room-synced');
    }

    public function render()
    {
        return view('livewire.admin.room-manager', [
            // Menggunakan query langsung ke database tanpa cache
            'rooms' => Room::query()->orderBy('room_number', 'asc')->get()
        ]);
    }
}