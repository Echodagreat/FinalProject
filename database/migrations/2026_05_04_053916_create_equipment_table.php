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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->enum('status', ['available', 'in_use', 'maintenance'])->default('available');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    /**
     * remove the table
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
