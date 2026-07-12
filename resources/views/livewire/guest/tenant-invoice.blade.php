<div class="space-y-6">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/compressorjs/1.2.1/compressor.min.js"></script>

    <div>
        <flux:heading size="xl">Tagihan Saya</flux:heading>
        <flux:subheading>Pantau status pembayaran uang kost bulanan Anda di sini.</flux:subheading>
    </div>

    <flux:separator />

    @if (session()->has('success'))
        <div class="p-4 bg-green-50 dark:bg-green-950/30 text-green-600 rounded-lg text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @php
        $unpaidTotal = $invoices->whereIn('status', ['belum_bayar', 'menunggu_verifikasi'])->sum('amount');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <flux:card class="bg-zinc-50 dark:bg-zinc-900 border-l-4 border-red-500">
            <div class="text-xs font-medium text-zinc-400 uppercase tracking-wider">Total Belum Lunas</div>
            <div class="text-2xl font-bold mt-1 text-red-600 dark:text-red-400">
                Rp {{ number_format($unpaidTotal, 0, ',', '.') }}
            </div>
        </flux:card>
    </div>

    <flux:card class="overflow-x-auto">
        <flux:heading size="lg" class="mb-4">Riwayat Tagihan</flux:heading>

        @if($invoices->isEmpty())
            <div class="text-center py-8 text-zinc-500">
                Belum ada data tagihan untuk akun Anda.
            </div>
        @else
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 text-zinc-500 font-medium">
                        <th class="py-3 px-2">Periode Bulan</th>
                        <th class="py-3 px-2">Detail Kamar</th>
                        <th class="py-3 px-2">Jumlah Tagihan</th>
                        <th class="py-3 px-2 text-center">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-zinc-800 dark:text-zinc-200">
                    @foreach($invoices as $invoice)
                        <tr wire:key="my-invoice-{{ $invoice->id }}" class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="py-3 px-2 font-semibold">{{ $invoice->month }}</td>
                            <td class="py-3 px-2 text-zinc-500">Kamar {{ $invoice->room->room_number }}</td>
                            <td class="py-3 px-2 font-medium">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                            <td class="py-3 px-2 text-center">
                                @if($invoice->status === 'lunas')
                                    <flux:badge color="green">Lunas</flux:badge>
                                @elseif($invoice->status === 'menunggu_verifikasi')
                                    <flux:badge color="amber">Menunggu Verifikasi</flux:badge>
                                @else
                                    <flux:badge color="red">Belum Bayar</flux:badge>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-right">
                                @if($invoice->status !== 'lunas')
                                    <flux:button size="sm" variant="primary" wire:click="openUploadModal({{ $invoice->id }})">
                                        {{ $invoice->proof_of_payment ? 'Upload Ulang Bukti' : 'Bayar / Upload Bukti' }}
                                    </flux:button>
                                @else
                                    <span class="text-xs text-zinc-400 italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </flux:card>

    <flux:modal name="upload-proof-modal" class="min-w-[24rem] space-y-6">
        <div>
            <flux:heading size="lg">Upload Bukti Pembayaran</flux:heading>
            <flux:subheading class="mt-1">Unggah foto bukti transfer. Sistem akan otomatis melakukan kompresi agar hemat kuota.</flux:subheading>
        </div>

        <div class="space-y-4" x-data="{
            isCompressing: false,
            handleFileChange(event) {
                const file = event.target.files[0];
                if (!file) return;

                this.isCompressing = true;

                new Compressor(file, {
                    quality: 0.6,    // Kompres kualitas gambar menjadi 60%
                    maxWidth: 1000,  // Batasi lebar maksimal gambar 1000px
                    mimeType: 'image/jpeg', // Ubah format output otomatis ke JPG
                    success: (result) => {
                        // Kirim file hasil kompresi yang super ringan ke properti Livewire
                        @this.upload('proofFile', result, 
                            (uploadedName) => { this.isCompressing = false; }, 
                            () => { this.isCompressing = false; }
                        );
                    },
                    error: (err) => {
                        console.error(err.message);
                        this.isCompressing = false;
                    }
                });
            }
        }">
            <div>
                <input type="file" @change="handleFileChange" accept="image/*" class="block w-full text-xs text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-700 dark:file:text-zinc-300 hover:file:bg-zinc-200" />
                @error('proofFile') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            @if ($proofFile)
                <div class="mt-2 text-center font-medium text-xs text-zinc-500">Pratinjau Hasil Kompresi:</div>
                <div class="mt-1 max-h-48 overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-800 flex justify-center bg-zinc-950">
                    <img src="{{ $proofFile->temporaryUrl() }}" class="object-contain h-48 w-full">
                </div>
            @endif

            <div class="flex gap-2 justify-end mt-6">
                <flux:button variant="ghost" x-on:click="$flux.modal('upload-proof-modal').close()">Batal</flux:button>
                
                <flux:button type="button" wire:click="uploadProof" variant="primary" x-bind:disabled="isCompressing">
                    <span x-show="!isCompressing">Kirim Bukti Bayar</span>
                    <span x-show="isCompressing" x-cloak>Memproses Foto...</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>