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
        Schema::create('travel_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expense_category_id')->constrained();
            $table->date('spent_at');
            $table->string('document_type')->default('cupom_fiscal');
            $table->string('document_number')->nullable();
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->string('payment_method');
            $table->string('receipt_cpf')->nullable();
            $table->string('status')->default('pendente')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_expenses');
    }
};
