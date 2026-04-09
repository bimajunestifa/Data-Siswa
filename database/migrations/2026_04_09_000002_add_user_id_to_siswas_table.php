<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $legacyUserId = DB::table('users')->min('id');
        if ($legacyUserId) {
            DB::table('siswas')->whereNull('user_id')->update(['user_id' => $legacyUserId]);
        }

        Schema::table('siswas', function (Blueprint $table) {
            // previously unique(nis) globally; make it per user
            $table->dropUnique('siswas_nis_unique');
            $table->unique(['user_id', 'nis']);
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'nis']);
            $table->unique('nis');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

