<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_hp')->nullable();
            $table->timestamps();
        });

        Schema::create('masjid', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->nullable();
            $table->string('sn_hit')->nullable();
            $table->string('sd_hit')->nullable();
            $table->string('data')->nullable();
            $table->integer('tema')->default(0);
            $table->string('nama')->nullable();
            $table->string('alamat')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('konten', function (Blueprint $table) {
            $table->id();
            $table->string('posisi');
            $table->text('arab')->nullable();
            $table->text('teks')->nullable();
            $table->string('quoted_by')->nullable();
            $table->string('masa_tayang')->nullable();
            $table->dateTime('tgl_mulai')->nullable();
            $table->dateTime('tgl_selesai')->nullable();
            $table->integer('durasi')->nullable();
            $table->string('status')->default('1');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('posisi');
            $table->index('status');
            $table->index(['posisi', 'status']);
        });

        Schema::create('jadwal_imam', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->unsignedBigInteger('subuh')->nullable();
            $table->unsignedBigInteger('dzuhur')->nullable();
            $table->unsignedBigInteger('ashar')->nullable();
            $table->unsignedBigInteger('maghrib')->nullable();
            $table->unsignedBigInteger('isya')->nullable();
        });

        Schema::create('jadwal_kajian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('petugas_id')->nullable();
            $table->string('materi')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('waktu')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('tanggal');
        });

        Schema::create('petugas_jumat', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->unsignedBigInteger('khatib')->nullable();
            $table->unsignedBigInteger('imam')->nullable();
            $table->unsignedBigInteger('muadzin_1')->nullable();
            $table->unsignedBigInteger('muadzin_2')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('tanggal');
        });

        Schema::create('backgrounds', function (Blueprint $table) {
            $table->id();
            $table->string('tipe');
            $table->string('file');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('status')->default('1');
            $table->softDeletes();
            $table->timestamps();

            $table->index('tipe');
            $table->index(['tipe', 'status']);
        });

        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('status')->default('0');
            $table->text('keterangan')->nullable();

            $table->index('nama');
        });

        Schema::create('perwaktu_shalat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('jeda_iqomah')->nullable();
            $table->integer('jeda_layar_mati')->nullable();
            $table->integer('penyesuaian')->nullable();
            $table->json('konten')->nullable();
            $table->unsignedBigInteger('konten_id')->nullable();
        });

        Schema::create('waktu_shalat_settings', function (Blueprint $table) {
            $table->id();
            $table->string('timezone')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('ketinggian_laut')->nullable();
            $table->string('sudut_fajar')->nullable();
            $table->string('sudut_malam')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('mazhab')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('reload_settings', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reload_settings');
        Schema::dropIfExists('waktu_shalat_settings');
        Schema::dropIfExists('perwaktu_shalat');
        Schema::dropIfExists('general_settings');
        Schema::dropIfExists('backgrounds');
        Schema::dropIfExists('petugas_jumat');
        Schema::dropIfExists('jadwal_kajian');
        Schema::dropIfExists('jadwal_imam');
        Schema::dropIfExists('konten');
        Schema::dropIfExists('masjid');
        Schema::dropIfExists('petugas');
    }
};