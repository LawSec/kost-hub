<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;

class InvoiceManager extends Component
{
    public $selectedMonth;
    public $viewingProofUrl = null; // Untuk menampung URL gambar yang sedang dilihat

    public function mount()
    {
        $this->selectedMonth = now()->translatedFormat('F Y');
    }

    public function generateMonthlyInvoices()
    {
        $activeTenants = User::where('role', 'penghuni')->whereNotNull('room_id')->with('room')->get();

        if ($activeTenants->isEmpty()) {
            session()->flash('error', 'Tidak ada penghuni aktif yang memiliki kamar.');
            return;
        }

        $createdCount = 0;

        foreach ($activeTenants as $tenant) {
            $exists = Invoice::where('user_id', $tenant->id)
                ->where('month', $this->selectedMonth)
                ->exists();

            if (!$exists) {
                Invoice::create([
                    'user_id' => $tenant->id,
                    'room_id' => $tenant->room_id,
                    'amount' => $tenant->room->price,
                    'month' => $this->selectedMonth,
                    'status' => 'belum_bayar',
                ]);
                $createdCount++;
            }
        }

        session()->flash('success', "Berhasil membuat {$createdCount} tagihan untuk bulan {$this->selectedMonth}.");
    }

    // Ubah status langsung ke Lunas (Verifikasi)
    public function verifyPayment($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->status = 'lunas';
        $invoice->save();

        session()->flash('success', 'Pembayaran berhasil diverifikasi menjadi LUNAS.');
    }

    // Kembalikan status ke Belum Bayar (misal bukti transfer palsu/buram)
    public function rejectPayment($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $invoice->status = 'belum_bayar';
        // Opsional: hapus foto buktinya jika ditolak
        if ($invoice->proof_of_payment) {
            Storage::disk('public')->delete($invoice->proof_of_payment);
            $invoice->proof_of_payment = null;
        }
        $invoice->save();

        session()->flash('error', 'Bukti pembayaran ditolak. Status dikembalikan ke Belum Bayar.');
    }

    // Buka modal lihat bukti foto
    public function showProof($proofPath)
    {
        $this->viewingProofUrl = asset('storage/' . $proofPath);
        $this->js("\$flux.modal('view-proof-modal').show()");
    }

    public function deleteInvoice($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        if ($invoice->proof_of_payment) {
            Storage::disk('public')->delete($invoice->proof_of_payment);
        }
        $invoice->delete();
    }

    public function render()
    {
        return view('livewire.admin.invoice-manager', [
            'invoices' => Invoice::with(['user', 'room'])->orderBy('created_at', 'desc')->get()
        ]);
    }
}