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
        if (!Schema::hasTable('payrolls')) {
            Schema::create('payrolls', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid');
                $table->foreignId('period_id')->constrained('m_periods');
                $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
                $table->uuid('employee_id');
                $table->string('path_slip')->nullable();
                $table->uuid('uploaded_by')->nullable();
                $table->enum('status', ['draft', 'uploaded', 'approved'])->default('draft');
                $table->timestamps();

                $table->unique(['period_id', 'employee_id']);

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
