<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_imam', function (Blueprint $table) {
            $table->foreign('subuh')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('dzuhur')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('ashar')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('maghrib')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('isya')->references('id')->on('petugas')->onDelete('set null');
        });

        Schema::table('petugas_jumat', function (Blueprint $table) {
            $table->foreign('khatib')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('imam')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('muadzin_1')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('muadzin_2')->references('id')->on('petugas')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('konten', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('jadwal_kajian', function (Blueprint $table) {
            $table->foreign('petugas_id')->references('id')->on('petugas')->onDelete('set null');
        });

        Schema::table('backgrounds', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('waktu_shalat_settings', function (Blueprint $table) {
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('masjid', function (Blueprint $table) {
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_imam', function (Blueprint $table) {
            $table->dropForeign(['subuh']);
            $table->dropForeign(['dzuhur']);
            $table->dropForeign(['ashar']);
            $table->dropForeign(['maghrib']);
            $table->dropForeign(['isya']);
        });

        Schema::table('petugas_jumat', function (Blueprint $table) {
            $table->dropForeign(['khatib']);
            $table->dropForeign(['imam']);
            $table->dropForeign(['muadzin_1']);
            $table->dropForeign(['muadzin_2']);
            $table->dropForeign(['created_by']);
        });

        Schema::table('konten', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
        });

        Schema::table('jadwal_kajian', function (Blueprint $table) {
            $table->dropForeign(['petugas_id']);
        });

        Schema::table('backgrounds', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
        });

        Schema::table('waktu_shalat_settings', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
        });

        Schema::table('masjid', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
        });
    }
};