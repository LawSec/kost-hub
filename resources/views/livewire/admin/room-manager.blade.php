<div class="space-y-6">
    <div>
        <flux:heading size="xl">Manajemen Kamar Kost</flux:heading>
        <flux:subheading>Kelola ketersediaan, harga, dan fasilitas kamar kost secara real-time.</flux:subheading>
    </div>

    <flux:separator />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <flux:card class="lg:col-span-1">
            <flux:heading size="lg">{{ $isEditMode ? 'Edit Kamar ' . $room_number : 'Tambah Kamar Baru' }}</flux:heading>
            
            <form wire:submit="save" class="space-y-4 mt-4">
                <flux:input wire:model="room_number" label="Nomor Kamar" placeholder="Contoh: 101, A-02" />
                
                <flux:input wire:model="price" type="number" label="Harga per Bulan (Rp)" placeholder="Contoh: 1200000" />
                
                <flux:textarea wire:model="description" label="Fasilitas" placeholder="Contoh: AC, Kasur, Kamar mandi dalam" rows="3" />

                @if($isEditMode)
                    <flux:select wire:model="status" label="Status Kamar">
                        <flux:select.option value="kosong">Kosong (Tersedia)</flux:select.option>
                        <flux:select.option value="terisi">Terisi (Penuh)</flux:select.option>
                    </flux:select>
                @endif

                <div class="flex gap-2 pt-2">
                    <flux:button type="submit" variant="primary" class="flex-1">
                        {{ $isEditMode ? 'Simpan Perubahan' : 'Tambah Kamar' }}
                    </flux:button>
                    
                    @if($isEditMode)
                        <flux:button type="button" wire:click="cancelEdit" variant="ghost">Batal</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <flux:card class="lg:col-span-2 overflow-x-auto">
            <flux:heading size="lg" class="mb-4">Daftar Kamar Saat Ini</flux:heading>
            <flux:button size="sm" variant="outline" wire:click="syncRoomStatuses" class="text-zinc-600 dark:text-zinc-400">🔄 Sinkronkan Status</flux:button>

            @if($rooms->isEmpty())
                <div class="text-center py-8 text-zinc-500">
                    Belum ada data kamar. Silakan tambah data lewat form di sebelah kiri.
                </div>
            @else
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 text-zinc-500 font-medium">
                            <th class="py-3 px-2">No. Kamar</th>
                            <th class="py-3 px-2">Harga / Bulan</th>
                            <th class="py-3 px-2">Fasilitas</th>
                            <th class="py-3 px-2 text-center">Status</th>
                            <th class="py-3 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-zinc-800 dark:text-zinc-200">
                        @foreach($rooms as $room)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="py-3 px-2 font-semibold">Kamar {{ $room->room_number }}</td>
                                <td class="py-3 px-2">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                                <td class="py-3 px-2 text-zinc-500 max-w-xs truncate">{{ $room->description ?? '-' }}</td>
                                <td class="py-3 px-2 text-center">
                                    <flux:badge color="{{ $room->status === 'kosong' ? 'green' : 'red' }}">
                                        {{ ucfirst($room->status) }}
                                    </flux:badge>
                                </td>
                                <td class="py-3 px-2 text-right space-x-1 whitespace-nowrap">
                                    <flux:button size="sm" variant="ghost" wire:click="edit({{ $room->id }})">
                                        Edit
                                    </flux:button>
                                    <flux:button size="sm" variant="ghost" wire:click="delete({{ $room->id }})" class="text-red-600 hover:text-red-700" wire:confirm="Apakah kamu yakin ingin menghapus kamar ini?">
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
</div>