<div class="space-y-6">
    <div>
        <flux:heading size="xl">Data Penghuni Kost</flux:heading>
        <flux:subheading>Kelola penempatan kamar bagi penghuni kost yang telah terdaftar.</flux:subheading>
    </div>

    <flux:separator />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <flux:card class="lg:col-span-1">
            <flux:heading size="lg">Plot Kamar Penghuni</flux:heading>
            
            <form wire:submit="assignRoom" class="space-y-4 mt-4">
                <flux:select wire:model="selectedUserId" label="Pilih Penghuni">
                    <flux:select.option value="">-- Pilih Akun --</flux:select.option>
                    @foreach($tenants->where('room_id', null) as $tenant)
                        <flux:select.option value="{{ $tenant->id }}">{{ $tenant->name }} ({{ $tenant->username }})</flux:select.option>
                    @endforeach
                </flux:select>
                
                <flux:select wire:model="selectedRoomId" label="Pilih Kamar yang Tersedia">
                    <flux:select.option value="">-- Pilih Kamar --</flux:select.option>
                    @foreach($availableRooms as $room)
                        <flux:select.option value="{{ $room->id }}">Kamar {{ $room->room_number }} - Rp {{ number_format($room->price, 0, ',', '.') }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:button type="submit" variant="primary" class="w-full pt-2">
                    Tempatkan di Kamar
                </flux:button>
            </form>
        </flux:card>

        <flux:card class="lg:col-span-2 overflow-x-auto">
            <flux:heading size="lg" class="mb-4">Daftar Semua Penghuni</flux:heading>

            @if($tenants->isEmpty())
                <div class="text-center py-8 text-zinc-500">
                    Belum ada akun penghuni yang terdaftar di aplikasi.
                </div>
            @else
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 text-zinc-500 font-medium">
                            <th class="py-3 px-2">Nama</th>
                            <th class="py-3 px-2">Username</th>
                            <th class="py-3 px-2">Kamar Saat Ini</th>
                            <th class="py-3 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 text-zinc-800 dark:text-zinc-200">
                        @foreach($tenants as $tenant)
                            <tr wire:key="tenant-row-{{ $tenant->id }}" class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <td class="py-3 px-2 font-semibold">{{ $tenant->name }}</td>
                                <td class="py-3 px-2 text-zinc-500">{{ $tenant->username }}</td>
                                <td class="py-3 px-2">
                                    @if($tenant->room)
                                        <flux:badge color="blue">Kamar {{ $tenant->room->room_number }}</flux:badge>
                                    @else
                                        <flux:badge color="zinc">Belum Punya Kamar</flux:badge>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-right">
                                    @if($tenant->room)
                                        <flux:modal.trigger name="confirm-checkout-{{ $tenant->id }}">
                                            <flux:button size="sm" variant="ghost" class="text-red-600 hover:text-red-700">
                                                Kosongkan Kamar
                                            </flux:button>
                                        </flux:modal.trigger>

                                        <flux:modal name="confirm-checkout-{{ $tenant->id }}" wire:key="tenant-modal-{{ $tenant->id }}" class="min-w-[22rem] space-y-6">
                                            <div>
                                                <flux:heading size="lg">Konfirmasi Kosongkan Kamar</flux:heading>
                                                <flux:subheading class="mt-2">
                                                    Apakah Anda yakin ingin mengeluarkan <strong>{{ $tenant->name }}</strong> dari <strong>Kamar {{ $tenant->room->room_number }}</strong>?
                                                </flux:subheading>
                                            </div>

                                            <div class="flex gap-2 justify-end">
                                                <flux:button variant="ghost" x-on:click="$flux.modal('confirm-checkout-{{ $tenant->id }}').close()">
                                                    Batal
                                                </flux:button>
                                                
                                                <flux:button variant="danger" wire:click="removeRoom({{ $tenant->id }})">
                                                    Ya, Kosongkan
                                                </flux:button>
                                            </div>
                                        </flux:modal>
                                    @else
                                        <span class="text-xs text-zinc-400 italic">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </flux:card>

    </div>
</div>