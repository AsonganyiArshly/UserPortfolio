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
        Schema::create('userT', function (Blueprint $table) {
            $table->increments('id'); // INT auto-increment primary key
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('photo_path');
            $table->text('bio')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userT');
    }
};
