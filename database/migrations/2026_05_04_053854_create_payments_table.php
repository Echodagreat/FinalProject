<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * make the table
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->date('payment_date');
            $table->string('method')->default('cash'); 
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * remove the table
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
