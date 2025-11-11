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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('saltedge_payment_id')->unique();
            $table->string('provider_code');
            $table->string('provider_name');
            $table->text('payment_url')->nullable();
            $table->string('status');
            $table->string('end_to_end_id')->nullable();
            $table->string('template_identifier');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3);
            $table->json('payment_attributes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
