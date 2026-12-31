<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'inactive_date')) {
                $table->dateTime('inactive_date')->nullable();
            }
            if (!Schema::hasColumn('employees', 'jatah_cuti')) {
                $table->integer('jatah_cuti')->default(12);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['inactive_date', 'jatah_cuti']);
        });
    }
};
