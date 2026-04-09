<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $legacyUserId = DB::table('users')->min('id');
        if ($legacyUserId) {
            DB::table('mata_pelajarans')->whereNull('user_id')->update(['user_id' => $legacyUserId]);
        }
    }

    public function down(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

