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
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('identity_id')->constrained('identities');
            $table->string('document_number')->unique();
            $table->string('names');
            $table->string('surnames');
            $table->date('birthdate');
            $table->string('phone');
            $table->string('address');
            $table->foreignId('disctrict_id')->constrained('districts');
            $table->boolean('image_consent')->default(false)->nullable();
            $table->boolean('data_consent')->default(false)->nullable();
            $table->timestamps();
            $table->foreignId('audit')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
