<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('article_daily_views', function (Blueprint $table) {
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->date('view_date')->index();
            $table->unsignedBigInteger('views')->default(0);
            $table->primary(['article_id', 'view_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_daily_views');
    }
};
