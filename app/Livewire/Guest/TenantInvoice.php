<?php

namespace App\Livewire\Guest;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;

class TenantInvoice extends Component
{
    use WithFileUploads;

    public $selectedInvoiceId;
    public $proofFile;

    // Aksi membuka modal upload
    public function openUploadModal($invoiceId)
    {
        $this->selectedInvoiceId = $invoiceId;
        $this->reset('proofFile');
        $this->js("\$flux.modal('upload-proof-modal').show()");
    }

    // Aksi menyimpan file bukti ke database & storage
    public function uploadProof()
    {
        // Validasi dasar untuk memastikan file sudah masuk
        $this->validate([
            'proofFile' => 'required|image',
        ]);

        $invoice = Invoice::where('user_id', auth()->id())->findOrFail($this->selectedInvoiceId);

        // Hapus foto bukti lama jika ada di storage
        if ($invoice->proof_of_payment) {
            Storage::disk('public')->delete($invoice->proof_of_payment);
        }

        // Simpan file yang telah dikompres murni pakai bawaan Laravel (Anti-Error GD Driver!)
        $path = $this->proofFile->store('payment_proofs', 'public');

        // Update record ke database
        $invoice->proof_of_payment = $path;
        $invoice->status = 'menunggu_verifikasi';
        $invoice->save();

        // Reset data form dan tutup modal
        $this->reset(['selectedInvoiceId', 'proofFile']);
        $this->js("\$flux.modal('upload-proof-modal').close()");

        session()->flash('success', 'Bukti pembayaran berhasil dikirim! Status sekarang: Menunggu Verifikasi.');
    }

    public function render()
    {
        $myInvoices = Invoice::where('user_id', auth()->id())
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.guest.tenant-invoice', [
            'invoices' => $myInvoices
        ]);
    }
}