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
        Schema::dropIfExists('panti_messages');
        Schema::dropIfExists('panti_news');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('panti_news')) {
            Schema::create('panti_news', function (Blueprint $table) {
                $table->id();
                $table->foreignId('panti_id')->constrained('panti')->restrictOnDelete();
                $table->string('title');
                $table->text('content');
                $table->timestamps('published_at');
            });
        }   

        if (!Schema::hasTable('panti_messages')) {
            Schema::create('panti_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('panti_id')->constrained('panti')->restrictOnDelete();
                $table->string('title');
                $table->string('messsage');
                $table->timestamps();
            });
        }
    }
};
