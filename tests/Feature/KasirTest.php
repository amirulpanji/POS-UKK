<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Produk;

class KasirTest extends TestCase
{
    // RefreshDatabase akan me-reset database virtual setiap kali test dijalankan
    use RefreshDatabase; 

    protected $user;

    // Fungsi setUp berjalan otomatis SEBELUM tiap skenario dites
    protected function setUp(): void
    {
        parent::setUp();
        
        // Bikin akun user dummy agar kita bisa ngelewatin middleware auth
        $this->user = User::factory()->create([
            'name' => 'Kasir Tester',
            'email' => 'tester@pos.com',
        ]);
    }

    /**
     * Skenario 1: Tamu yang belum login harus ditendang ke halaman login.
     */
    public function test_tamu_tidak_bisa_akses_dashboard()
    {
        $response = $this->get('/');
        
        // Pastikan dialihkan (redirect) ke login
        $response->assertRedirect('/login'); 
    }

    /**
     * Skenario 2: Kasir yang sudah login bisa membuka dashboard.
     */
    public function test_kasir_bisa_akses_dashboard()
    {
        // actingAs() berarti kita menyamar jadi user yang sudah login
        $response = $this->actingAs($this->user)->get('/');
        
        // Status 200 artinya halaman sukses dimuat (OK)
        $response->assertStatus(200);
    }

    /**
     * Skenario 3: Memastikan fitur tambah data barang berfungsi ke database.
     */
    public function test_kasir_bisa_tambah_produk_baru()
    {
        // Simulasi input form tambah produk
        $dataProduk = [
            'nama_produk' => 'Buku Retro Aesthetic',
            'harga' => 45000,
            'stok' => 50,
        ];

        $response = $this->actingAs($this->user)->post('/produk', $dataProduk);

        // Pastikan sistem mengalihkan kembali ke halaman produk (sukses)
        $response->assertRedirect(route('produk.index'));

        // Pastikan data benar-benar tersimpan di database
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Buku Retro Aesthetic',
            'stok' => 50
        ]);
    }
}