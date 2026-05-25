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
        Schema::create('travel_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('cost_center_id')->nullable()->constrained()->nullOnDelete();
            $table->string('collaborator_name');
            $table->string('position')->nullable();
            $table->string('destination');
            $table->string('purpose');
            $table->string('transport_mode');
            $table->date('starts_at');
            $table->date('ends_at');
            $table->decimal('advance_amount', 12, 2)->default(0);
            $table->date('advance_date')->nullable();
            $table->date('advance_released_at')->nullable();
            $table->string('pix_key')->nullable();
            $table->string('accounting_account')->nullable();
            $table->string('status')->default('rascunho')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_requests');
    }
};
