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
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('teacher_id')->constrained();
            $table->unsignedTinyInteger('duration');
            $table->decimal('enrollment_fee',10,2)->default(0.00);
            $table->decimal('monthly_fee',10,2)->default(0.00);
            $table->date('start_date');
            $table->unsignedTinyInteger('payment_due_day')->default(1); 
            $table->unsignedTinyInteger('capacity');  
            $table->timestamps();
            $table->foreignId('audit')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
