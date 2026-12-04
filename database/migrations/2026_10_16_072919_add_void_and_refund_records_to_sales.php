<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table): void {
            $table->foreignId('voided_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->foreignId('void_approved_by')->nullable()->after('voided_by')->constrained('users')->nullOnDelete();
            $table->timestamp('voided_at')->nullable()->after('void_approved_by');
            $table->string('void_reason', 255)->nullable()->after('voided_at');
        });

        Schema::create('refund_counters', function (Blueprint $table): void {
            $table->id();
            $table->date('counter_date')->unique();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sale_id')->constrained()->restrictOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('reason_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();
            $table->string('refund_no', 40)->unique();
            $table->string('reason', 255);
            $table->string('method_name', 100);
            $table->string('method_type', 30);
            $table->string('reference', 120)->nullable();
            $table->unsignedBigInteger('amount_cents');
            $table->timestamps();
            $table->index(['sale_id', 'created_at']);
        });

        Schema::create('refund_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('refund_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sale_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 160);
            $table->decimal('quantity', 12, 3);
            $table->unsignedBigInteger('amount_cents');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refund_items');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('refund_counters');
        Schema::table('sales', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('voided_by');
            $table->dropConstrainedForeignId('void_approved_by');
            $table->dropColumn(['voided_at', 'void_reason']);
        });
    }
};
