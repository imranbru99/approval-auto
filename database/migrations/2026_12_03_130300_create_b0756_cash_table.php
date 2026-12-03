<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0756_cash', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code');
            $table->date('issued_on')->nullable();
            $table->date('due_on')->nullable();
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->string('method_name');
            $table->string('money_state');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0756_cash');
    }
};
