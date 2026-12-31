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
        if (!Schema::hasTable('m_periods')) {
            Schema::create('m_periods', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50);
                $table->date('start_date');
                $table->date('end_date');
                $table->string('description', 50)->nullable();
                $table->enum('status', ['open', 'closed'])->default('open');
                $table->timestamps();

                $table->unique(['start_date', 'end_date']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_periods');
    }
};
