<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shifts', function (Blueprint $table): void {
            $table->foreignId('variance_approved_by')->nullable()->after('variance')->constrained('users')->nullOnDelete();
            $table->timestamp('variance_approved_at')->nullable()->after('variance_approved_by');
        });

        Schema::create('cash_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('shift_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('reason_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20);
            $table->unsignedBigInteger('amount_cents');
            $table->string('reason', 255);
            $table->timestamps();
            $table->index(['shift_id', 'type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
        Schema::table('shifts', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('variance_approved_by');
            $table->dropColumn('variance_approved_at');
        });
    }
};
