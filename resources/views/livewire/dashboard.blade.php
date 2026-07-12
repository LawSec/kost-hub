<div class="space-y-6">
    <div>
        <flux:heading size="xl">Selamat Datang Kembali, {{ auth()->user()->name }}! 👋</flux:heading>
        <flux:subheading>Berikut adalah ringkasan informasi sistem manajemen Kost-Hub hari ini.</flux:subheading>
    </div>

    <flux:separator />

    <!-- ==================== TAMPILAN DASHBOARD PEMILIK KOST ==================== -->
    @if(auth()->user()->role === 'pemilik')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">

            <flux:card class="border-l-4 border-blue-500">
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Pendapatan (Lunas)</div>
                <div class="text-2xl font-bold mt-2 text-blue-600 dark:text-blue-400">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
            </flux:card>

            <flux:card class="border-l-4 border-red-500">
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Total Pengeluaran</div>
                <div class="text-2xl font-bold mt-2 text-red-600 dark:text-red-400">
                    Rp {{ number_format($stats['total_expenses'], 0, ',', '.') }}
                </div>
            </flux:card>

            <flux:card class="border-l-4 border-emerald-500 bg-emerald-50/10">
                <div class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">Laba Bersih Kost</div>
                <div class="text-2xl font-bold mt-2 text-emerald-600 dark:text-emerald-400">
                    Rp {{ number_format($stats['net_profit'], 0, ',', '.') }}
                </div>
            </flux:card>

            <flux:card class="border-l-4 border-zinc-500">
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Total Penghuni</div>
                <div class="text-xl font-bold mt-2">
                    {{ $stats['total_tenants'] }} Orang
                </div>
            </flux:card>

            <flux:card class="border-l-4 border-amber-500">
                <div class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Kamar Kosong</div>
                <div class="text-xl font-bold mt-2 text-amber-600 dark:text-amber-400">
                    {{ $stats['empty_rooms'] }} / {{ $stats['total_rooms'] }} Tersedia
                </div>
            </flux:card>

        </div>
    @endif

    <!-- ==================== TAMPILAN DASHBOARD PENGHUNI KOST ==================== -->
    @if(auth()->user()->role === 'penghuni')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Informasi Kamar Sewa -->
            <flux:card class="space-y-4">
                <flux:heading size="lg">Informasi Kamar Anda</flux:heading>
                <flux:separator />
                @if($tenantData['room'])
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Nomor Kamar:</span>
                            <span class="font-bold text-blue-600 dark:text-blue-400">Kamar {{ $tenantData['room']->room_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Harga Sewa:</span>
                            <span class="font-medium">Rp {{ number_format($tenantData['room']->price, 0, ',', '.') }} / bulan</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Fasilitas:</span>
                            <span class="text-sm text-zinc-400 text-right max-w-xs">{{ $tenantData['room']->description ?? '-' }}</span>
                        </div>
                    </div>
                @else
                    <div class="text-zinc-500 text-sm py-4 italic">
                        Anda belum di-plot ke kamar manapun oleh Pemilik Kost. Silakan hubungi admin.
                    </div>
                @endif
            </flux:card>

            <!-- Status Tagihan Terakhir -->
            <flux:card class="space-y-4">
                <flux:heading size="lg">Tagihan Bulan Ini</flux:heading>
                <flux:separator />
                @if($tenantData['latest_invoice'])
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Periode Tagihan:</span>
                            <span class="font-medium">{{ $tenantData['latest_invoice']->month }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">Nominal Tagihan:</span>
                            <span class="font-bold">Rp {{ number_format($tenantData['latest_invoice']->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-zinc-500">Status Pembayaran:</span>
                            <flux:badge color="{{ $tenantData['latest_invoice']->status === 'lunas' ? 'green' : 'red' }}">
                                {{ $tenantData['latest_invoice']->status === 'lunas' ? 'Sudah Lunas' : 'Belum Dibayar' }}
                            </flux:badge>
                        </div>
                    </div>
                @else
                    <div class="text-zinc-500 text-sm py-4 italic">
                        Belum ada invoice yang diterbitkan untuk periode bulan ini.
                    </div>
                @endif
            </flux:card>

        </div>
    @endif
</div>