<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $legacyUserId = DB::table('users')->min('id');
        if ($legacyUserId) {
            DB::table('jurusans')->whereNull('user_id')->update(['user_id' => $legacyUserId]);
        }

        Schema::table('jurusans', function (Blueprint $table) {
            // previously unique(nama_jurusan) globally; make it per user
            $table->dropUnique('jurusans_nama_jurusan_unique');
            $table->unique(['user_id', 'nama_jurusan']);
        });
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'nama_jurusan']);
            $table->unique('nama_jurusan');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

