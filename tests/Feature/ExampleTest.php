<?php

namespace Tests\Feature;

// Gunakan Pest jika formatnya bawaan Laravel 11 kustom, atau structure class seperti ini:
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /** @test */
    public function halaman_utama_melempar_tamu_ke_login()
    {
        // Akses root domain
        $response = $this->get('/');

        // Karena belum login, pastikan sistem meredirect (302) ke halaman login
        $response->assertRedirect('/login');
    }
}