<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function akun(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function permintaan(string $kode): Permintaan
    {
        return Permintaan::where('kode', $kode)->firstOrFail();
    }

    // Skenario 1: pemohon_1 membuat permintaan JS02.
    public function test_1_pemohon_membuat_permintaan_berstatus_menunggu(): void
    {
        $p1 = $this->akun('pemohon1@uas.test');
        $js02 = JenisSurat::where('kode', 'JS02')->firstOrFail();

        // user_id dan status palsu dari form harus diabaikan server.
        $this->actingAs($p1)->post('/permintaan', [
            'jenis_surat_id' => $js02->id,
            'catatan' => 'Pengambilan data lapangan',
            'user_id' => 999,
            'status' => 'disetujui',
        ])->assertRedirect('/permintaan');

        $this->assertDatabaseHas('permintaans', [
            'kode' => 'SR03',
            'user_id' => $p1->id,
            'jenis_surat_id' => $js02->id,
            'status' => 'menunggu',
            'catatan' => 'Pengambilan data lapangan',
        ]);

        $this->actingAs($p1)->get('/permintaan')
            ->assertOk()
            ->assertSee('Pengambilan data lapangan')
            ->assertSee('Surat Pengantar Penelitian')
            ->assertDontSee('SR02');
    }

    // Skenario 2: admin memutuskan SR01 dan SR02.
    public function test_2_admin_memutuskan_dan_catatan_terlihat_sesuai_hak_akses(): void
    {
        $admin = $this->akun('admin@uas.test');
        $sr01 = $this->permintaan('SR01');
        $sr02 = $this->permintaan('SR02');

        $this->actingAs($admin)->post("/permintaan/{$sr01->id}/putusan", [
            'status' => 'disetujui', 'catatan_admin' => 'Disetujui, ambil di TU',
        ])->assertRedirect(route('permintaan.show', $sr01));

        $this->actingAs($admin)->post("/permintaan/{$sr02->id}/putusan", [
            'status' => 'ditolak', 'catatan_admin' => 'Dokumen belum lengkap',
        ])->assertRedirect(route('permintaan.show', $sr02));

        $this->assertDatabaseHas('permintaans', ['kode' => 'SR01', 'status' => 'disetujui', 'catatan_admin' => 'Disetujui, ambil di TU']);
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR02', 'status' => 'ditolak', 'catatan_admin' => 'Dokumen belum lengkap']);

        // Admin melihat milik kedua pemohon.
        $this->actingAs($admin)->get('/permintaan')->assertSee('SR01')->assertSee('SR02');

        // Pemilik melihat catatan keputusan miliknya.
        $this->actingAs($this->akun('pemohon2@uas.test'))->get("/permintaan/{$sr02->id}")
            ->assertOk()->assertSee('Dokumen belum lengkap');
    }

    // Skenario 3: pemohon_1 membuka detail SR02 milik pemohon_2.
    public function test_3_detail_milik_orang_lain_ditolak(): void
    {
        $sr02 = $this->permintaan('SR02');

        $this->actingAs($this->akun('pemohon1@uas.test'))
            ->get("/permintaan/{$sr02->id}")
            ->assertForbidden();
    }

    // Skenario 4: pemohon_1 mengirim langsung aksi persetujuan SR01.
    public function test_4_aksi_admin_oleh_pemohon_ditolak(): void
    {
        $sr01 = $this->permintaan('SR01');

        $this->actingAs($this->akun('pemohon1@uas.test'))
            ->post("/permintaan/{$sr01->id}/putusan", [
                'status' => 'disetujui', 'catatan_admin' => 'coba paksa',
            ])->assertForbidden();

        $this->assertDatabaseHas('permintaans', ['kode' => 'SR01', 'status' => 'menunggu', 'catatan_admin' => null]);
    }

    // Skenario 5: validasi input.
    public function test_5_validasi_menolak_input_tidak_sah(): void
    {
        $p1 = $this->akun('pemohon1@uas.test');
        $js01 = JenisSurat::where('kode', 'JS01')->firstOrFail();

        $this->actingAs($p1)->post('/permintaan', ['jenis_surat_id' => 999, 'catatan' => 'ok'])
            ->assertSessionHasErrors('jenis_surat_id');
        $this->actingAs($p1)->post('/permintaan', ['jenis_surat_id' => $js01->id, 'catatan' => ''])
            ->assertSessionHasErrors('catatan');
        $this->actingAs($p1)->post('/permintaan', ['jenis_surat_id' => $js01->id, 'catatan' => str_repeat('a', 201)])
            ->assertSessionHasErrors('catatan');

        $this->assertDatabaseCount('permintaans', 2);

        // Catatan keputusan admin juga wajib.
        $this->actingAs($this->akun('admin@uas.test'))
            ->post('/permintaan/'.$this->permintaan('SR01')->id.'/putusan', ['status' => 'disetujui', 'catatan_admin' => ''])
            ->assertSessionHasErrors('catatan_admin');
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR01', 'status' => 'menunggu']);
    }

    // Skenario 6: pembatalan milik sendiri dan larangan putusan ulang.
    public function test_6_pembatalan_dan_putusan_ulang(): void
    {
        $admin = $this->akun('admin@uas.test');
        $p1 = $this->akun('pemohon1@uas.test');
        $js02 = JenisSurat::where('kode', 'JS02')->firstOrFail();

        $this->actingAs($p1)->post('/permintaan', ['jenis_surat_id' => $js02->id, 'catatan' => 'Pengambilan data lapangan']);
        $baru = $this->permintaan('SR03');

        $this->actingAs($p1)->post("/permintaan/{$baru->id}/batal")->assertRedirect('/permintaan');
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR03', 'status' => 'dibatalkan']);

        $sr01 = $this->permintaan('SR01');
        $this->actingAs($admin)->post("/permintaan/{$sr01->id}/putusan", ['status' => 'disetujui', 'catatan_admin' => 'Disetujui']);

        // Putusan ulang pada status final ditolak; status tetap.
        $this->actingAs($admin)->post("/permintaan/{$sr01->id}/putusan", ['status' => 'ditolak', 'catatan_admin' => 'Ubah pikiran'])
            ->assertSessionHasErrors('putusan');
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR01', 'status' => 'disetujui', 'catatan_admin' => 'Disetujui']);

        // Permintaan yang sudah final juga tidak dapat dibatalkan.
        $this->actingAs($p1)->post("/permintaan/{$sr01->id}/batal")->assertSessionHasErrors('batal');
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR01', 'status' => 'disetujui']);
    }

    // Tambahan: pemohon tidak dapat membatalkan milik orang lain.
    public function test_pemohon_tidak_dapat_membatalkan_milik_orang_lain(): void
    {
        $sr02 = $this->permintaan('SR02');

        $this->actingAs($this->akun('pemohon1@uas.test'))
            ->post("/permintaan/{$sr02->id}/batal")->assertForbidden();
        $this->assertDatabaseHas('permintaans', ['kode' => 'SR02', 'status' => 'menunggu']);
    }

    // Tambahan: catatan berisi tag HTML tampil sebagai teks (tidak dieksekusi).
    public function test_catatan_html_ditampilkan_sebagai_teks_aman(): void
    {
        $p1 = $this->akun('pemohon1@uas.test');
        $js01 = JenisSurat::where('kode', 'JS01')->firstOrFail();

        $this->actingAs($p1)->post('/permintaan', [
            'jenis_surat_id' => $js01->id, 'catatan' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($p1)->get('/permintaan')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    // Tambahan: login berhasil dan tamu dialihkan ke login.
    public function test_login_dan_tamu_dialihkan(): void
    {
        $this->get('/permintaan')->assertRedirect('/login');

        $this->post('/login', ['email' => 'pemohon1@uas.test', 'password' => 'Uas12345!'])
            ->assertRedirect('/permintaan');
        $this->assertAuthenticated();
    }
}
