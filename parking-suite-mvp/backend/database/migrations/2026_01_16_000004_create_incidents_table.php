<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parking_session_id')->nullable()->constrained('parking_sessions')->nullOnDelete();

            $table->string('type');
            $table->text('description');
            $table->string('status')->default('OPEN');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('incidents'); }
};
