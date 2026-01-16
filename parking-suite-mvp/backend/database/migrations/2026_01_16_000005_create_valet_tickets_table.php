<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('valet_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();

            $table->string('ticket_code')->unique();
            $table->string('plate', 20);
            $table->string('received_by');
            $table->timestamp('received_at');

            $table->string('delivered_by')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->string('status')->default('HOLDING');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('valet_tickets'); }
};
