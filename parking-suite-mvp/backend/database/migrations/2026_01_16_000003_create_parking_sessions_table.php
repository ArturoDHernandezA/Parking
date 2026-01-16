<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('parking_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();

            $table->string('plate', 20);
            $table->string('vehicle_type')->default('car');
            $table->timestamp('entered_at');
            $table->timestamp('exited_at')->nullable();

            $table->integer('total_minutes')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->default('OPEN');

            $table->timestamps();
            $table->index(['company_id', 'branch_id', 'plate']);
        });
    }
    public function down(): void { Schema::dropIfExists('parking_sessions'); }
};
