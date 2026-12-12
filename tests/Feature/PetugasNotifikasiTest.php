<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Petugas;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PetugasNotifikasiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('petugas', function (Blueprint $table): void {
            $table->id('id_petugas');
            $table->string('nama_petugas');
            $table->string('email_petugas')->nullable();
            $table->string('password')->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table): void {
            $table->id('id_notifikasi');
            $table->unsignedBigInteger('id_anggota')->nullable();
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('jenis', 30)->default('info');
            $table->boolean('is_dibaca')->default(false);
            $table->string('tautan')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('petugas');

        parent::tearDown();
    }

    public function test_petugas_can_view_and_read_only_their_own_notifications(): void
    {
        $staff = Petugas::query()->create(['nama_petugas' => 'Petugas Satu']);
        $otherStaff = Petugas::query()->create(['nama_petugas' => 'Petugas Dua']);
        $notification = Notifikasi::query()->create([
            'id_petugas' => $staff->id_petugas,
            'judul' => 'Peminjaman baru',
            'isi' => 'Ada pengajuan yang menunggu validasi.',
            'jenis' => 'peminjaman',
            'tautan' => '/petugas/peminjaman',
        ]);
        $otherNotification = Notifikasi::query()->create([
            'id_petugas' => $otherStaff->id_petugas,
            'judul' => 'Notifikasi privat',
            'isi' => 'Tidak boleh terlihat petugas lain.',
            'jenis' => 'info',
        ]);

        $this->actingAs($staff, 'petugas')
            ->get(route('petugas.notifikasi.index'))
            ->assertOk()
            ->assertSeeText('Peminjaman baru')
            ->assertDontSeeText('Notifikasi privat')
            ->assertSee('aria-label="Notifikasi petugas"', false)
            ->assertSee('>1</span>', false);

        $this->post(route('petugas.notifikasi.buka', $notification->id_notifikasi))
            ->assertRedirect('/petugas/peminjaman');
        $this->assertDatabaseHas('notifikasi', [
            'id_notifikasi' => $notification->id_notifikasi,
            'is_dibaca' => true,
        ]);

        $this->post(route('petugas.notifikasi.buka', $otherNotification->id_notifikasi))
            ->assertNotFound();
        $this->assertDatabaseHas('notifikasi', [
            'id_notifikasi' => $otherNotification->id_notifikasi,
            'is_dibaca' => false,
        ]);
    }
}
