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
        Schema::table('album_ratings', function (Blueprint $table) {
            $table->dropColumn('review');
        });
    }

    public function down(): void
    {
        Schema::table('album_ratings', function (Blueprint $table) {
            $table->text('review')->nullable()->after('rating');
        });
    }
};
