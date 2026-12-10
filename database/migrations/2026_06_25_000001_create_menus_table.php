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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama makanan
            $table->decimal('price', 10, 2); // Harga
            $table->string('image'); // Path foto
            $table->text('description')->nullable(); // Deskripsi
            $table->enum('category', ['makanan', 'minuman', 'dessert'])->default('makanan');
            $table->boolean('is_featured')->default(false); // Untuk Top Picks
            $table->boolean('is_active')->default(true); // Aktif/nonaktif
            $table->timestamps();

            $table->index('is_active');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
