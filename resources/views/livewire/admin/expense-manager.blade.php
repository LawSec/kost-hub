<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <flux:heading size="xl">Pengeluaran Operasional Kost</flux:heading>
            <flux:subheading>Catat pengeluaran bulanan seperti listrik, wifi, kebersihan, dan perbaikan fasilitas kost.</flux:subheading>
        </div>
        <flux:button variant="primary" icon="plus" wire:click="openCreateModal">Tambah Pengeluaran</flux:button>
    </div>

    <flux:separator />

    @if (session()->has('success'))
        <div class="p-4 bg-green-50 dark:bg-green-950/30 text-green-600 rounded-lg text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <flux:card class="overflow-x-auto">
        @if($expenses->isEmpty())
            <div class="text-center py-8 text-zinc-500">Belum ada catatan pengeluaran kost bulanan ini.</div>
        @else
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 text-zinc-500 font-medium">
                        <th class="py-3 px-2">Tanggal</th>
                        <th class="py-3 px-2">Kategori / Nama Pengeluaran</th>
                        <th class="py-3 px-2">Keterangan</th>
                        <th class="py-3 px-2 text-right">Nominal</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-zinc-800 dark:text-zinc-200">
                    @foreach($expenses as $expense)
                        <tr wire:key="expense-{{ $expense->id }}" class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="py-3 px-2 text-zinc-500 font-medium">
                                {{ \Carbon\Carbon::parse($expense->date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-2 font-semibold">{{ $expense->title }}</td>
                            <td class="py-3 px-2 text-zinc-400 text-xs max-w-xs truncate">{{ $expense->description ?? '-' }}</td>
                            <td class="py-3 px-2 text-right font-bold text-red-600 dark:text-red-400">
                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-2 text-right space-x-1">
                                <flux:button size="sm" variant="ghost" wire:click="edit({{ $expense->id }})">Edit</flux:button>
                                <flux:button size="sm" variant="ghost" class="text-red-600 hover:text-red-700" wire:click="delete({{ $expense->id }})" wire:confirm="Hapus catatan pengeluaran ini?">Hapus</flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </flux:card>

    <flux:modal name="expense-modal" class="min-w-[24rem] space-y-6">
        <div>
            <flux:heading size="lg">{{ $isEdit ? 'Edit Pengeluaran' : 'Tambah Catatan Pengeluaran' }}</flux:heading>
            <flux:subheading class="mt-1">Masukkan detail pengeluaran kost secara akurat.</flux:subheading>
        </div>

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}" class="space-y-4">
            <flux:input wire:model="title" label="Nama Pengeluaran" placeholder="Contoh: Beli Token Listrik Utama" />
            
            <flux:input wire:model="amount" type="number" label="Nominal (Rp)" placeholder="Contoh: 500000" />
            
            <flux:input wire:model="date" type="date" label="Tanggal Pengeluaran" />
            
            <flux:textarea wire:model="description" label="Keterangan Tambahan (Opsional)" placeholder="Detail barang/nota..." />

            <div class="flex gap-2 justify-end mt-6">
                <flux:button variant="ghost" x-on:click="$flux.modal('expense-modal').close()">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan Catatan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>