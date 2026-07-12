<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Expense; // Pastikan Model Expense di-import bulatan atas

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        // Inisialisasi awal nilai kosong agar view tidak bingung
        $stats = [
            'total_rooms' => 0,
            'occupied_rooms' => 0,
            'empty_rooms' => 0,
            'total_tenants' => 0,
            'total_revenue' => 0,
            'total_expenses' => 0,
            'net_profit' => 0,
        ];

        $tenantData = [];

        // JIKA YANG LOGIN PEMILIK KOST
        if ($user->role === 'pemilik') {
            $totalRevenue = Invoice::where('status', 'lunas')->sum('amount');
            $totalExpenses = Expense::sum('amount');

            $stats = [
                'total_rooms' => Room::count(),
                'occupied_rooms' => Room::where('status', 'terisi')->count(),
                'empty_rooms' => Room::where('status', 'kosong')->count(),
                'total_tenants' => User::where('role', 'penghuni')->count(),
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'net_profit' => $totalRevenue - $totalExpenses,
            ];
        }

        // JIKA YANG LOGIN PENGHUNI KOST
        if ($user->role === 'penghuni') {
            $tenantData = [
                'room' => Room::find($user->room_id),
                'latest_invoice' => Invoice::where('user_id', $user->id)->orderBy('created_at', 'desc')->first(),
            ];
        }

        return view('livewire.dashboard', [
            'stats' => $stats,
            'tenantData' => $tenantData
        ]);
    }
}