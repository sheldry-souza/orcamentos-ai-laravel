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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
        
            $table->string('title');
            $table->text('briefing');
        
            $table->string('product_type')->default('saas');
            $table->string('urgency')->default('normal');
            $table->string('status')->default('draft');
        
            $table->string('currency')->default('BRL');
        
            $table->integer('hour_rate'); // centavos
            $table->integer('markup_bps')->default(0);
            $table->integer('discount_cents')->default(0);
        
            $table->integer('subtotal_cents')->default(0);
            $table->integer('taxes_cents')->default(0);
            $table->integer('total_cents')->default(0);
        
            $table->integer('timeline_days')->default(0);
        
            $table->json('scope')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('assumptions')->nullable();
            $table->json('questions_to_confirm')->nullable();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
