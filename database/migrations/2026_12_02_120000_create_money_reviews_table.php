<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('money_reviews', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->text('surprised')->nullable();
            $table->string('cut_next');
            $table->decimal('week_total', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('money_reviews');
    }
};
