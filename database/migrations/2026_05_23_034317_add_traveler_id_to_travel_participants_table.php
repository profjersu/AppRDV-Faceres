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
        Schema::table('travel_participants', function (Blueprint $table) {
            $table->foreignId('traveler_id')->nullable()->after('user_id')->constrained('travelers')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travel_participants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('traveler_id');
        });
    }
};
