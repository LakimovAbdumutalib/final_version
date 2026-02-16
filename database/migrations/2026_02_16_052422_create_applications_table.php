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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->string('customer_full_name')->nullable(); 
        $table->string('inn'); 
        $table->enum('product_type', ['card', 'deposit', 'credit']); 
        $table->decimal('amount', 15, 2)->nullable(); 
        $table->string('status')->default('draft'); 
        $table->text('employee_comment')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
