<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('approve') && !Schema::hasColumn('approve', 'approval_step')) {
            Schema::table('approve', function (Blueprint $table) {
                $table->integer('approval_step')->default(1)->after('uuid_atasan'); // 1=kepala_unit, 2=sdm
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('approve') && Schema::hasColumn('approve', 'approval_step')) {
            Schema::table('approve', function (Blueprint $table) {
                $table->dropColumn('approval_step');
            });
        }
    }
};
