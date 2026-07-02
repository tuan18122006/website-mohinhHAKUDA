<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->tinyInteger('discount_type')->default(1)->comment('1: Percentage, 2: Fixed amount');
            $table->integer('discount_value');
            $table->integer('min_order_value')->default(0);
            $table->integer('max_discount')->nullable();
            $table->integer('usage_limit')->default(0)->comment('0 is unlimited');
            $table->integer('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
