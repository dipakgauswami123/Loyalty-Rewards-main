<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('delta');
            $table->string('reason'); // claim / redeem / refund
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ledger');
    }
};
