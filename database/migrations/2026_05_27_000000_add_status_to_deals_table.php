<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            // Add status column if it doesn't exist
            if (!Schema::hasColumn('deals', 'status')) {
                $table->integer('status')->default(1)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('deals', function (Blueprint $table) {
            if (Schema::hasColumn('deals', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
