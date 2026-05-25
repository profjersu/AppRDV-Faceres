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
        if (Schema::hasColumn('users', 'access_status')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('access_status')->default('aprovado')->after('role')->index();
            $table->timestamp('access_approved_at')->nullable()->after('access_status');
            $table->timestamp('access_rejected_at')->nullable()->after('access_approved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('users', 'access_status')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['access_status', 'access_approved_at', 'access_rejected_at']);
        });
    }
};
