<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // user_id is nullable for global categories (created by admin)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name', 80);
            $table->string('color', 7)->nullable()->default('#FFFFFF');
            $table->timestamps();

            // A user can't have two categories with the same name
            $table->unique(['name', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};