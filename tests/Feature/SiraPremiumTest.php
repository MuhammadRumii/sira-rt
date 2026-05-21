<?php

namespace Tests\Feature;

use App\Models\Surat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiraPremiumTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the keperluan_detail accessor for backward compatibility and JSON parsing.
     */
    public function test_surat_accessor_falls_back_correctly(): void
    {
        // 1. Plain text keperluan (backward compatibility)
        $suratPlain = new Surat([
            'jenis_surat' => 'Lainnya',
            'keperluan' => 'Mengurus berkas pernikahan warga',
        ]);

        $this->assertEquals(
            ['Keperluan' => 'Mengurus berkas pernikahan warga'],
            $suratPlain->keperluan_detail
        );

        // 2. JSON structured keperluan
        $details = [
            'Nama Usaha' => 'Toko Maju Bersama',
            'Jenis Usaha' => 'Kuliner',
            'Alamat Usaha' => 'RT 26 Kelurahan Makmur',
            'Omset Bulanan' => 'Rp 5.000.000',
        ];
        $suratJson = new Surat([
            'jenis_surat' => 'Usaha',
            'keperluan' => json_encode($details),
        ]);

        $this->assertEquals($details, $suratJson->keperluan_detail);
    }

    /**
     * Test panel RT authorization middleware.
     */
    public function test_user_cannot_access_rt_panel_unless_authorized(): void
    {
        // Guest should be redirected to login
        $this->get(route('rt.dashboard'))->assertRedirect(route('login'));

        // Normal citizen (role = user) should get 403 Forbidden
        $citizen = User::factory()->create(['role' => 'user']);
        $this->actingAs($citizen)
            ->get(route('rt.dashboard'))
            ->assertStatus(403);

        // RT Administrator (role = rt) should access successfully
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        $this->actingAs($rtAdmin)
            ->get(route('rt.dashboard'))
            ->assertStatus(200);
    }

    /**
     * Test citizen can submit KTP application with dynamic parameter validation.
     */
    public function test_user_can_submit_ktp_application(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create(['role' => 'user']);
        
        $attachment = UploadedFile::fake()->create('ktp_lama.png', 500); // 500KB

        $response = $this->actingAs($citizen)->post(route('surat.store'), [
            'jenis_surat' => 'KTP',
            'nik_pemohon' => '1234567890123456',
            'alasan_ktp' => 'Hilang / Rusak',
            'alamat_pemohon' => 'Jl. Keadilan No. 26, RT 26',
            'lampiran' => $attachment,
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('surats', [
            'user_id' => $citizen->id,
            'jenis_surat' => 'KTP',
            'status' => 'pending',
        ]);

        $surat = Surat::first();
        $this->assertNotNull($surat->lampiran);
        Storage::disk('public')->assertExists($surat->lampiran);

        $expectedDetails = [
            'NIK Pemohon' => '1234567890123456',
            'Alasan Pengajuan' => 'Hilang / Rusak',
            'Alamat Pemohon' => 'Jl. Keadilan No. 26, RT 26',
        ];
        $this->assertEquals($expectedDetails, $surat->keperluan_detail);
    }

    /**
     * Test citizen can submit KK application with dynamic parameter validation.
     */
    public function test_user_can_submit_kk_application(): void
    {
        $citizen = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($citizen)->post(route('surat.store'), [
            'jenis_surat' => 'KK',
            'kepala_keluarga' => 'Budi Santoso',
            'no_kk_lama' => '3201234567890123',
            'alasan_kk' => 'Penambahan Anggota Keluarga Baru',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        
        $surat = Surat::first();
        $expectedDetails = [
            'Nama Kepala Keluarga' => 'Budi Santoso',
            'No KK Lama' => '3201234567890123',
            'Alasan Pengajuan' => 'Penambahan Anggota Keluarga Baru',
        ];
        $this->assertEquals($expectedDetails, $surat->keperluan_detail);
    }

    /**
     * Test citizen can submit Domisili application with dynamic parameter validation.
     */
    public function test_user_can_submit_domisili_application(): void
    {
        $citizen = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($citizen)->post(route('surat.store'), [
            'jenis_surat' => 'Domisili',
            'alamat_asal' => 'Sleman, Yogyakarta',
            'alamat_domisili' => 'RT 26 Makmur, Kota Baru',
            'tujuan_domisili' => 'Melanjutkan studi',
            'lama_tinggal' => '1 Tahun',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        
        $surat = Surat::first();
        $expectedDetails = [
            'Alamat Asal' => 'Sleman, Yogyakarta',
            'Alamat Domisili' => 'RT 26 Makmur, Kota Baru',
            'Tujuan Domisili' => 'Melanjutkan studi',
            'Lama Tinggal' => '1 Tahun',
        ];
        $this->assertEquals($expectedDetails, $surat->keperluan_detail);
    }

    /**
     * Test citizen can submit Usaha application with dynamic parameter validation.
     */
    public function test_user_can_submit_usaha_application(): void
    {
        $citizen = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($citizen)->post(route('surat.store'), [
            'jenis_surat' => 'Usaha',
            'nama_usaha' => 'Toko Sembako Sejahtera',
            'jenis_usaha' => 'Perdagangan / Jasa',
            'alamat_usaha' => 'Jl. Merdeka Raya Blok A, RT 26',
            'omset' => 15000000,
        ]);

        $response->assertRedirect(route('user.dashboard'));
        
        $surat = Surat::first();
        $expectedDetails = [
            'Nama Usaha' => 'Toko Sembako Sejahtera',
            'Jenis Usaha' => 'Perdagangan / Jasa',
            'Alamat Usaha' => 'Jl. Merdeka Raya Blok A, RT 26',
            'Omset Bulanan' => 'Rp 15.000.000',
        ];
        $this->assertEquals($expectedDetails, $surat->keperluan_detail);
    }

    /**
     * Test RT Administrator can review application and add feedback notes.
     */
    public function test_rt_can_update_status_with_notes(): void
    {
        $citizen = User::factory()->create(['role' => 'user']);
        $rtAdmin = User::factory()->create(['role' => 'rt']);

        $surat = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KK',
            'keperluan' => json_encode(['Nama Kepala Keluarga' => 'Hendra']),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($rtAdmin)->patch(route('rt.surat.status', $surat->id), [
            'status' => 'proses',
            'catatan_rt' => 'Dokumen KK sedang diverifikasi dengan Kelurahan',
        ]);

        $response->assertRedirect();
        
        $surat->refresh();
        $this->assertEquals('proses', $surat->status);
        $this->assertEquals('Dokumen KK sedang diverifikasi dengan Kelurahan', $surat->catatan_rt);
    }

    /**
     * Test RT Administrator can reject application with rejection notes.
     */
    public function test_rt_can_reject_application_with_notes(): void
    {
        $citizen = User::factory()->create(['role' => 'user']);
        $rtAdmin = User::factory()->create(['role' => 'rt']);

        $surat = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KTP',
            'keperluan' => json_encode(['NIK Pemohon' => '3201020304050607']),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($rtAdmin)->patch(route('rt.surat.status', $surat->id), [
            'status' => 'ditolak',
            'catatan_rt' => 'Scan KTP buram, silakan unggah ulang berkas yang lebih jelas.',
        ]);

        $response->assertRedirect();
        
        $surat->refresh();
        $this->assertEquals('ditolak', $surat->status);
        $this->assertEquals('Scan KTP buram, silakan unggah ulang berkas yang lebih jelas.', $surat->catatan_rt);
    }

    /**
     * Test RT Administrator can approve application and trigger PDF & TTE generation.
     */
    public function test_rt_can_approve_application_and_generate_pdf(): void
    {
        Storage::fake('public');
        $citizen = User::factory()->create([
            'name' => 'Warga Bahagia',
            'nik' => '3201122334455667',
            'phone' => '081234567890',
            'role' => 'user'
        ]);
        $rtAdmin = User::factory()->create(['role' => 'rt']);

        $surat = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'Usaha',
            'keperluan' => json_encode([
                'Nama Usaha' => 'Cafe Instagramable',
                'Jenis Usaha' => 'Kuliner',
                'Alamat Usaha' => 'Ruko Sentra RT 26',
                'Omset Bulanan' => 'Rp 20.000.000',
            ]),
            'status' => 'proses',
        ]);

        $response = $this->actingAs($rtAdmin)->patch(route('rt.surat.status', $surat->id), [
            'status' => 'selesai',
            'catatan_rt' => 'Surat Keterangan Usaha disetujui, siap diunduh.',
        ]);

        $response->assertRedirect();

        $surat->refresh();
        $this->assertEquals('selesai', $surat->status);
        $this->assertNotNull($surat->nomor_surat);
        $this->assertStringContainsString('RT26-', $surat->nomor_surat);
        $this->assertNotNull($surat->file_pdf);
        
        Storage::disk('public')->assertExists($surat->file_pdf);
    }

    /**
     * Test RT Administrator can view and search registered citizen directory.
     */
    public function test_rt_can_view_and_search_citizen_directory(): void
    {
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        
        $warga1 = User::factory()->create([
            'name' => 'Ahmad Fauzi',
            'nik' => '3201010101011111',
            'email' => 'ahmad@example.com',
            'role' => 'user'
        ]);

        $warga2 = User::factory()->create([
            'name' => 'Siti Aminah',
            'nik' => '3201010101012222',
            'email' => 'siti@example.com',
            'role' => 'user'
        ]);

        // 1. Guest access denied
        $this->get(route('rt.warga'))->assertRedirect(route('login'));

        // 2. Citizen access forbidden
        $this->actingAs($warga1)->get(route('rt.warga'))->assertStatus(403);

        // 3. RT Admin access successful and lists all citizens
        $response = $this->actingAs($rtAdmin)->get(route('rt.warga'));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('Siti Aminah');

        // 4. RT Admin search functional
        $responseSearch = $this->actingAs($rtAdmin)->get(route('rt.warga', ['search' => 'Ahmad']));
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee('Ahmad Fauzi');
        $responseSearch->assertDontSee('Siti Aminah');
    }

    /**
     * Test RT Dashboard returns visual analytics metrics and distributions.
     */
    public function test_rt_dashboard_contains_visual_analytics_metrics(): void
    {
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        $citizen = User::factory()->create(['role' => 'user']);

        // Create 4 surats of different types and statuses
        Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KTP',
            'keperluan' => json_encode(['NIK' => '11']),
            'status' => 'selesai',
        ]);
        Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KK',
            'keperluan' => json_encode(['No KK' => '22']),
            'status' => 'selesai',
        ]);
        Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'Domisili',
            'keperluan' => json_encode(['Alamat' => '33']),
            'status' => 'diproses',
        ]);
        Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'Usaha',
            'keperluan' => json_encode(['Usaha' => '44']),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($rtAdmin)->get(route('rt.dashboard'));
        $response->assertStatus(200);

        // Check if variables are passed to view
        $response->assertViewHasAll([
            'total' => 4,
            'pending' => 1,
            'diproses' => 1,
            'selesai' => 2,
            'ditolak' => 0,
            'ktpCount' => 1,
            'kkCount' => 1,
            'domisiliCount' => 1,
            'usahaCount' => 1,
            'slaRate' => 50, // 2 selesai of 4 total = 50%
        ]);

        // Check view strings
        $response->assertSee('Kinerja Pelayanan');
        $response->assertSee('50%');
        $response->assertSee('SLA RATE');
    }

    /**
     * Test RT can update and delete announcements (CRUD Informasi RT)
     */
    public function test_rt_can_update_and_delete_announcements(): void
    {
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        $citizen = User::factory()->create(['role' => 'user']);
        
        $announcement = \App\Models\InformasiRT::create([
            'judul' => 'Kerja Bakti Minggu Pagi',
            'isi' => 'Seluruh warga diharapkan berkumpul jam 7 pagi.',
        ]);

        // 1. Guest cannot update or delete
        $this->put(route('rt.informasi.update', $announcement->id), [
            'judul' => 'Diedit Hacker',
            'isi' => 'Isi hacker',
        ])->assertRedirect(route('login'));
        
        $this->delete(route('rt.informasi.destroy', $announcement->id))->assertRedirect(route('login'));

        // 2. Normal citizen cannot update or delete (403)
        $this->actingAs($citizen)->put(route('rt.informasi.update', $announcement->id), [
            'judul' => 'Diedit Warga',
            'isi' => 'Isi warga',
        ])->assertStatus(403);
        
        $this->actingAs($citizen)->delete(route('rt.informasi.destroy', $announcement->id))->assertStatus(403);

        // 3. RT Admin can update
        $responseUpdate = $this->actingAs($rtAdmin)->put(route('rt.informasi.update', $announcement->id), [
            'judul' => 'Kerja Bakti Diundur',
            'isi' => 'Ditunda menjadi jam 9 pagi karena cuaca buruk.',
        ]);
        $responseUpdate->assertRedirect();
        $this->assertDatabaseHas('informasi_rt', [
            'id' => $announcement->id,
            'judul' => 'Kerja Bakti Diundur',
            'isi' => 'Ditunda menjadi jam 9 pagi karena cuaca buruk.',
        ]);

        // 4. RT Admin can delete
        $responseDelete = $this->actingAs($rtAdmin)->delete(route('rt.informasi.destroy', $announcement->id));
        $responseDelete->assertRedirect();
        $this->assertDatabaseMissing('informasi_rt', [
            'id' => $announcement->id,
        ]);
    }

    /**
     * Test RT can view the document previewer modal and button triggers on the surat page.
     */
    public function test_rt_can_preview_attachment_in_surat_page(): void
    {
        Storage::fake('public');
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        $citizen = User::factory()->create(['role' => 'user']);

        // Create a surat with lampiran
        $surat = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KTP',
            'keperluan' => json_encode(['NIK Pemohon' => '123456']),
            'status' => 'pending',
            'lampiran' => 'lampiran/test_ktp.png',
        ]);

        $response = $this->actingAs($rtAdmin)->get(route('rt.surat'));
        $response->assertStatus(200);

        // Check if the preview button with data-url is present
        $response->assertSee('data-url="' . asset('storage/lampiran/test_ktp.png') . '"', false);
        $response->assertSee('data-filename="test_ktp.png"', false);

        // Check if the preview modal is present
        $response->assertSee('id="previewModal"', false);
        $response->assertSee('id="preview-iframe"', false);
        $response->assertSee('id="preview-image"', false);
        $response->assertSee('btn-preview-attachment', false);
    }

    /**
     * Test RT Administrator can export filtered reports to CSV.
     */
    public function test_rt_can_export_filtered_reports_to_csv(): void
    {
        $rtAdmin = User::factory()->create(['role' => 'rt']);
        $citizen = User::factory()->create(['role' => 'user', 'name' => 'Warga Laporan', 'nik' => '3201999999990001']);

        // Create one pending and one selesai surat
        $surat1 = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'KK',
            'keperluan' => json_encode(['Nama Kepala Keluarga' => 'Laporan KK']),
            'status' => 'pending',
        ]);
        $surat1->created_at = now()->subDays(5);
        $surat1->save(['timestamps' => false]);

        $surat2 = Surat::create([
            'user_id' => $citizen->id,
            'jenis_surat' => 'Usaha',
            'keperluan' => json_encode(['Nama Usaha' => 'Laporan Usaha']),
            'status' => 'selesai',
            'nomor_surat' => 'RT26-20260521-002',
        ]);
        $surat2->created_at = now();
        $surat2->save(['timestamps' => false]);

        // 1. Guest access denied
        $this->get(route('rt.surat.ekspor'))->assertRedirect(route('login'));

        // 2. Citizen access forbidden
        $this->actingAs($citizen)->get(route('rt.surat.ekspor'))->assertStatus(403);

        // 3. RT Admin can export all
        $responseAll = $this->actingAs($rtAdmin)->get(route('rt.surat.ekspor'));
        $responseAll->assertStatus(200);
        $responseAll->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        
        $contentAll = $responseAll->streamedContent();
        $this->assertStringContainsString('Warga Laporan', $contentAll);
        $this->assertStringContainsString('3201999999990001', $contentAll);
        $this->assertStringContainsString('KK', $contentAll);
        $this->assertStringContainsString('Usaha', $contentAll);
        $this->assertStringContainsString('RT26-20260521-002', $contentAll);

        // 4. RT Admin can export filtered by status (selesai)
        $responseSelesai = $this->actingAs($rtAdmin)->get(route('rt.surat.ekspor', ['status' => 'selesai']));
        $responseSelesai->assertStatus(200);
        
        $contentSelesai = $responseSelesai->streamedContent();
        $this->assertStringContainsString('Warga Laporan', $contentSelesai);
        $this->assertStringContainsString('Usaha', $contentSelesai);
        $this->assertStringContainsString('RT26-20260521-002', $contentSelesai);
        $this->assertStringNotContainsString('KK', $contentSelesai); // Pending KK should not be in the completed export

        // 5. RT Admin can export filtered by date range
        $responseDate = $this->actingAs($rtAdmin)->get(route('rt.surat.ekspor', [
            'start_date' => now()->subDays(2)->toDateString(),
            'end_date' => now()->addDay()->toDateString()
        ]));
        $responseDate->assertStatus(200);
        
        $contentDate = $responseDate->streamedContent();
        $this->assertStringContainsString('Usaha', $contentDate);
        $this->assertStringNotContainsString('KK', $contentDate); // KK is 5 days old
    }

    /**
     * Test citizen registration generates email and sets role to user by default.
     */
    public function test_user_can_register_successfully_with_autogenerated_email(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Warga Baru Terdaftar',
            'nik' => '3201888888880001',
            'phone' => '081233334444',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));

        $this->assertDatabaseHas('users', [
            'name' => 'Warga Baru Terdaftar',
            'nik' => '3201888888880001',
            'phone' => '081233334444',
            'email' => '3201888888880001@sira.id',
            'role' => 'user',
        ]);

        $user = User::where('nik', '3201888888880001')->first();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password123', $user->password));
        $this->assertTrue(\Illuminate\Support\Facades\Auth::check());
        $this->assertEquals($user->id, \Illuminate\Support\Facades\Auth::id());
    }
}

