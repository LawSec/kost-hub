<div>
        <div class="space-y-6">
        <div>
            <flux:heading size="xl">Pengaturan Akun</flux:heading>
            <flux:subheading>Perbarui informasi profil, foto, dan keamanan kata sandi Anda.</flux:subheading>
        </div>

        <flux:separator />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            
            <!-- KOLOM 1: UBAH PROFIL & FOTO -->
            <flux:card>
                <flux:heading size="lg">Informasi Profil</flux:heading>
                
                @if (session()->has('profile_success'))
                    <div class="p-3 bg-green-50 dark:bg-green-950/30 text-green-600 rounded-lg text-sm mt-3 font-medium">
                        {{ session('profile_success') }}
                    </div>
                @endif

                <form wire:submit.prevent="updateProfile" class="space-y-4 mt-4">
                    <!-- Pratinjau Foto Profil Saat Ini -->
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 rounded-full overflow-hidden bg-zinc-200 dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700">
                            @if ($avatar)
                                <!-- Preview foto yang baru saja dipilih tapi belum disave -->
                                <img src="{{ $avatar->temporaryUrl() }}" class="h-full w-full object-cover">
                            @elseif (auth()->user()->avatar)
                                <!-- Foto lama yang ada di database -->
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="h-full w-full object-cover">
                            @else
                                <!-- Default avatar huruf depan -->
                                <div class="h-full w-full flex items-center justify-center font-bold text-zinc-500 text-xl">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <flux:label>Foto Profil</flux:label>
                            <input type="file" wire:model="avatar" class="block w-full text-xs text-zinc-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-700 dark:file:text-zinc-300 hover:file:bg-zinc-200" />
                            <div class="text-[10px] text-zinc-400 mt-1">Format: JPG, PNG. Maksimal 2MB.</div>
                            @error('avatar') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <flux:input wire:model="name" label="Nama Lengkap" />

                    <flux:button type="submit" variant="primary">Simpan Profil</flux:button>
                </form>
            </flux:card>

            <!-- KOLOM 2: GANTI PASSWORD -->
            <flux:card>
                <flux:heading size="lg">Keamanan Kata Sandi</flux:heading>
                
                @if (session()->has('password_success'))
                    <div class="p-3 bg-green-50 dark:bg-green-950/30 text-green-600 rounded-lg text-sm mt-3 font-medium">
                        {{ session('password_success') }}
                    </div>
                @endif
                @if (session()->has('password_error'))
                    <div class="p-3 bg-red-50 dark:bg-red-950/30 text-red-600 rounded-lg text-sm mt-3 font-medium">
                        {{ session('password_error') }}
                    </div>
                @endif

                <form wire:submit.prevent="updatePassword" class="space-y-4 mt-4">
                    <flux:input wire:model="current_password" type="password" label="Password Saat Ini" placeholder="••••••••" />
                    <flux:input wire:model="new_password" type="password" label="Password Baru" placeholder="Minimal 6 karakter" />
                    <flux:input wire:model="new_password_confirmation" type="password" label="Konfirmasi Password Baru" placeholder="Ulangi password baru" />

                    <flux:button type="submit" variant="primary">Perbarui Password</flux:button>
                </form>
            </flux:card>

        </div>
    </div>
</div>
