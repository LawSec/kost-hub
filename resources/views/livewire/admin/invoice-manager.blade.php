<div class="space-y-6">
    <div>
        <flux:heading size="xl">Manajemen Tagihan Kost</flux:heading>
        <flux:subheading>Generate tagihan bulanan otomatis dan kelola status pembayaran penghuni.</flux:subheading>
    </div>

    <flux:separator />

    @if (session()->has('success'))
        <div class="p-4 bg-green-50 dark:bg-green-950/30 text-green-600 rounded-lg text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 bg-red-50 dark:bg-red-950/30 text-red-600 rounded-lg text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <flux:card class="lg:col-span-1">
            <flux:heading size="lg">Generate Tagihan Bulanan</flux:heading>
            <p class="text-xs text-zinc-400 mt-1">Tombol ini akan otomatis membuatkan invoice ke semua penghuni yang sudah memiliki kamar.</p>
            
            <form wire:submit.prevent="generateMonthlyInvoices" class="space-y-4 mt-4">
                <flux:input wire:model="selectedMonth" label="Periode Bulan & Tahun" placeholder="Contoh: Juli 2026" />
                <flux:button type="submit" variant="primary" class="w-full">⚡ Generate Tagihan Sekarang</flux:button>
            </form>
        </flux:card>

        <flux:card class="lg:col-span-2 overflow-x-auto">
            <flux:heading size="lg" class="mb-4">Riwayat Semua Invoice</flux:heading>

            @if($invoices->isEmpty())
                <div class="text-center py-8 text-zinc-500">Belum ada invoice yang di-generate.</div>
            @else
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 text-zinc-500 font-medium">
                            <th class="py-3 px-2">Penghuni / Kamar</th>
                            <th class="py-3 px-2">Periode</th>
                            <th class="py-3 px-2">Total & Bukti</th>
                            <th class="py-3 px-2 text-center">Status</th>
                            <th class="py-3 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-zinc-800 dark:text-zinc-200">
                        @foreach($invoices as $invoice)
                            <tr wire:key="invoice-{{ $invoice->id }}" class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="py-3 px-2">
                                    <div class="font-semibold">{{ $invoice->user->name }}</div>
                                    <div class="text-xs text-zinc-400">Kamar {{ $invoice->room->room_number }}</div>
                                </td>
                                <td class="py-3 px-2">{{ $invoice->month }}</td>
                                <td class="py-3 px-2">
                                    <div class="font-medium">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
                                    @if($invoice->proof_of_payment)
                                        <button wire:click="showProof('{{ $invoice->proof_of_payment }}')" class="text-xs text-blue-500 hover:underline flex items-center gap-1 mt-1 font-semibold">
                                            🔍 Lihat Bukti Foto
                                        </button>
                                    @else
                                        <span class="text-[11px] text-zinc-400 italic">Belum ada bukti</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if($invoice->status === 'lunas')
                                        <flux:badge color="green">Lunas</flux:badge>
                                    @elseif($invoice->status === 'menunggu_verifikasi')
                                        <flux:badge color="amber" class="animate-pulse">Perlu Verifikasi</flux:badge>
                                    @else
                                        <flux:badge color="red">Belum Bayar</flux:badge>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-right space-x-1">
                                    @if($invoice->status === 'menunggu_verifikasi')
                                        <flux:button size="sm" variant="primary" wire:click="verifyPayment({{ $invoice->id }})" class="bg-green-600 hover:bg-green-700 text-white border-0" title="Terima & Lunaskan">
                                            ✔ Terima
                                        </flux:button>
                                        <flux:button size="sm" variant="danger" wire:click="rejectPayment({{ $invoice->id }})" wire:confirm="Tolak bukti bayar ini? Status akan kembali jadi Belum Bayar." title="Tolak">
                                            ✖
                                        </flux:button>
                                    @elseif($invoice->status !== 'lunas')
                                        <flux:button size="sm" variant="ghost" wire:click="verifyPayment({{ $invoice->id }})" class="text-green-600 hover:text-green-700">
                                            Set Lunas
                                        </flux:button>
                                    @endif

                                    <flux:button size="sm" variant="ghost" wire:click="deleteInvoice({{ $invoice->id }})" class="text-red-600 hover:text-red-700" wire:confirm="Hapus data invoice ini?">
                                        Hapus
                                    </flux:button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </flux:card>

    </div>

    <flux:modal name="view-proof-modal" class="min-w-[24rem] md:min-w-[32rem]">
        <div>
            <flux:heading size="lg">Bukti Pembayaran Penghuni</flux:heading>
            <flux:subheading class="mt-1">Periksa keaslian bukti transfer sebelum melakukan verifikasi lunas.</flux:subheading>
        </div>

        <div class="my-4 flex justify-center bg-zinc-950 rounded-lg p-2 border border-zinc-800 overflow-hidden">
            @if($viewingProofUrl)
                <img src="{{ $viewingProofUrl }}" alt="Bukti Pembayaran" class="max-h-[70vh] w-auto object-contain rounded">
            @else
                <div class="py-12 text-zinc-500">Memuat gambar...</div>
            @endif
        </div>

        <div class="flex justify-end">
            <flux:button variant="primary" x-on:click="$flux.modal('view-proof-modal').close()">Tutup Pratinjau</flux:button>
        </div>
    </flux:modal>
</div>