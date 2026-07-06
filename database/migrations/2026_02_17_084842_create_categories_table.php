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

            $table->string('name');
            $table->string('slug')->unique();

            // NEW: HSN Code
            $table->string('hsn_code')->nullable();

            $table->decimal('gst_percentage', 5, 2)->default(5);

            $table->text('description')->nullable();

            // Category Image
            $table->string('image')->nullable();

            $table->boolean('status')->default(1);

            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};