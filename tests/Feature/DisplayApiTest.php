<?php

namespace Tests\Feature;

use App\Models\GeneralSetting;
use App\Models\JadwalImam;
use App\Models\JadwalKajian;
use App\Models\Konten;
use App\Models\PerwaktuShalat;
use App\Models\Petugas;
use App\Models\PetugasJumat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisplayApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_hijri_endpoint_returns_hijri_date(): void
    {
        PerwaktuShalat::create(['nama' => 'Hijriah', 'penyesuaian' => 0]);

        $response = $this->postJson('/api/hijri');

        $response->assertStatus(200);
        $response->assertJsonStructure(['hijri']);
        $this->assertStringContainsString('H', $response->json('hijri'));
    }

    public function test_general_endpoint_returns_setting_status(): void
    {
        GeneralSetting::create(['nama' => 'Background', 'status' => '1', 'keterangan' => 'Test']);

        $response = $this->postJson('/api/general', ['nama' => 'Background']);

        $response->assertStatus(200);
        $response->assertJson(['status' => '1']);
    }

    public function test_background_endpoint_returns_backgrounds(): void
    {
        $response = $this->postJson('/api/background', ['tipe' => 'picture']);

        $response->assertStatus(200);
        $response->assertJson([]);
    }

    public function test_get_kajian_filters_out_past_dates(): void
    {
        $petugas = Petugas::create(['nama' => 'Ustadz Test']);

        JadwalKajian::create([
            'petugas_id' => $petugas->id,
            'materi' => 'Kajian Masa Lalu',
            'tanggal' => now()->subDay()->toDateString(),
            'waktu' => '18:30',
        ]);

        JadwalKajian::create([
            'petugas_id' => $petugas->id,
            'materi' => 'Kajian Masa Depan',
            'tanggal' => now()->addDay()->toDateString(),
            'waktu' => '19:00',
        ]);

        $response = $this->postJson('/api/kajian');

        $response->assertStatus(200);
        $html = $response->json('html');
        $this->assertStringNotContainsString('Kajian Masa Lalu', $html);
        $this->assertStringContainsString('Kajian Masa Depan', $html);
    }

    public function test_get_kajian_puts_recurring_items_after_dated_ones(): void
    {
        $petugas = Petugas::create(['nama' => 'Ustadz Berulang']);

        JadwalKajian::create([
            'petugas_id' => $petugas->id,
            'materi' => 'Kajian Berulang',
            'tanggal' => null,
        ]);

        JadwalKajian::create([
            'petugas_id' => $petugas->id,
            'materi' => 'Kajian Terjadwal',
            'tanggal' => now()->addDay()->toDateString(),
        ]);

        $html = $this->postJson('/api/kajian')->json('html');

        $this->assertGreaterThan(
            strpos($html, 'Kajian Terjadwal'),
            strpos($html, 'Kajian Berulang')
        );
    }

    public function test_jadwal_imam_endpoint_returns_today_and_tomorrow(): void
    {
        $petugas = Petugas::create(['nama' => 'Ustadz Subuh']);

        JadwalImam::create([
            'hari' => 'jumat',
            'subuh' => $petugas->id,
            'dzuhur' => null,
            'ashar' => null,
            'maghrib' => null,
            'isya' => null,
        ]);

        $response = $this->postJson('/api/jadwal-imam', [
            'today' => 'jumat',
            'tomorrow' => 'sabtu',
        ]);

        $response->assertStatus(200);
        $this->assertSame('Ustadz Subuh', $response->json('today.subuh'));
        $this->assertNull($response->json('tomorrow.subuh'));
    }

    public function test_petugas_jumat_endpoint_returns_petugas_for_friday(): void
    {
        $khatib = Petugas::create(['nama' => 'Khatib 1']);
        $imam = Petugas::create(['nama' => 'Imam 1']);

        PetugasJumat::create([
            'tanggal' => now()->toDateString(),
            'khatib' => $khatib->id,
            'imam' => $imam->id,
            'muadzin_1' => null,
            'muadzin_2' => null,
        ]);

        $response = $this->postJson('/api/petugas-jumat', ['hari' => 'jumat']);

        $response->assertStatus(200);
        $this->assertSame('Khatib 1', $response->json('petugas1.khatib'));
        $this->assertSame('Imam 1', $response->json('petugas1.imam'));
    }

    public function test_running_text_endpoint_returns_active_content(): void
    {
        Konten::create([
            'posisi' => '2',
            'teks' => 'Selamat datang di masjid',
            'status' => '1',
        ]);

        $response = $this->postJson('/api/running-text');

        $response->assertStatus(200);
        $this->assertTrue($response->json('status'));
        $this->assertStringContainsString('Selamat datang di masjid', $response->json('data'));
    }

    public function test_konten_tengah_endpoint_filters_inactive_and_past_content(): void
    {
        Konten::create([
            'posisi' => '1',
            'arab' => 'السلام عليكم',
            'teks' => 'Pesan aktif',
            'masa_tayang' => '0',
            'durasi' => 10,
            'status' => '1',
        ]);

        Konten::create([
            'posisi' => '1',
            'arab' => null,
            'teks' => 'Pesan lewat',
            'masa_tayang' => '0',
            'tgl_selesai' => now()->subDay(),
            'status' => '1',
        ]);

        Konten::create([
            'posisi' => '1',
            'arab' => null,
            'teks' => 'Pesan nonaktif',
            'masa_tayang' => '0',
            'status' => '0',
        ]);

        $response = $this->postJson('/api/konten-tengah');

        $response->assertStatus(200);
        $contents = $response->json();
        $this->assertCount(1, $contents);
        $this->assertSame('السلام عليكم', $contents[0]['arab']);
        $this->assertSame(10, $contents[0]['durasi']);
    }
}
