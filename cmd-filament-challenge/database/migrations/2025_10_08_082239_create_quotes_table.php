<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('address');
            $table->string('service');
            $table->dateTime('booking_date');
            $table->decimal('duration', 5, 2);
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
            $table->integer('estimated_price_cents')->nullable();
            $table->integer('final_price_cents')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('booking_date');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
