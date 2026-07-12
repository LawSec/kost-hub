<div
    class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-zinc-900 p-4 transition-colors duration-300">
    <div class="w-full max-w-sm">

        <flux:card>
            <div class="mb-6 text-center">
                <flux:heading size="xl">Login Kost-Hub</flux:heading>
                <flux:subheading>Silakan masuk untuk mengelola kost.</flux:subheading>
            </div>

            <form wire:submit="login" class="space-y-5">
                <flux:input wire:model="username" label="Username" placeholder="Masukkan username Anda" />

                <flux:input wire:model="password" type="password" label="Password"
                    placeholder="Masukkan password Anda" />

                <flux:button type="submit" variant="primary" class="w-full">
                    Masuk Sekarang
                </flux:button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">
                Belum punya akun?
                <flux:link href="/register">Daftar di sini</flux:link>
            </div>
        </flux:card>

    </div>
</div>