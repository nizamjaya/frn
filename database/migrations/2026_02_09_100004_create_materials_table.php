<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->nullable()->constrained('categories')->cascadeOnUpdate()->nullOnDelete();
            $table->string('unit')->default('kg');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->unique(['name', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};

