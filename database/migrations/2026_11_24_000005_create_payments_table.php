<?php

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The customer's OTP is never stored here: it is single-use and authorizes the debit.
        Schema::create('payments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('order_id')->constrained()->cascadeOnDelete();
            $table->string('method', 30)->default(PaymentMethod::ORANGE_MONEY->value);
            $table->string('payer_phone', 30);
            $table->unsignedInteger('amount');
            $table->char('currency', 3)->default('XOF');
            $table->string('status', 20)->default(PaymentStatus::PENDING->value)->index();
            $table->string('transaction_id', 50)->unique();
            $table->string('provider_reference')->nullable();
            $table->string('provider_code')->nullable();
            $table->string('provider_message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
