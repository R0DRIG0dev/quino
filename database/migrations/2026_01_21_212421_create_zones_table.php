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
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('production_id')->constrained('productions');
            $table->decimal('regular_price',10,2)->default(0.00);
            $table->decimal('pre_sale_price',10,2)->nullable();
            $table->date('pre-sale_deadline');
            $table->timestamps();
            $table->foreignId('audit')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};
