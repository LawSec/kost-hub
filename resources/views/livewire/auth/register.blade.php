<div
    class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-zinc-900 p-4 transition-colors duration-300">
    <div class="w-full max-w-sm">

        <flux:card>
            <div class="mb-6 text-center">
                <flux:heading size="xl">Daftar Akun</flux:heading>
                <flux:subheading>Buat akun baru di Kost-Hub.</flux:subheading>
            </div>

            <form wire:submit="register" class="space-y-5">
                <flux:input wire:model="name" label="Nama Lengkap" placeholder="Contoh: Budi Santoso" />

                <flux:input wire:model="username" label="Username" placeholder="Tanpa spasi" />

                <flux:radio.group wire:model="role" label="Mendaftar Sebagai:">
                    <flux:radio value="penghuni" label="Penghuni Kost" />
                    <flux:radio value="pemilik" label="Pemilik Kost" />
                </flux:radio.group>

                <flux:input wire:model="password" type="password" label="Password" placeholder="Minimal 6 karakter" />

                <flux:button type="submit" variant="primary" class="w-full">
                    Buat Akun
                </flux:button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                Sudah punya akun?
                <flux:link href="/login">Login di sini</flux:link>
            </div>
        </flux:card>

    </div>
</div>