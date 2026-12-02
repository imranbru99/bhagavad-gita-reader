<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gita_pages', function (Blueprint $table) {
            $table->id();
            $table->string('verse_ref');
            $table->date('read_on')->nullable();
            $table->string('commentary');
            $table->string('kept_line');
            $table->string('language');
            $table->boolean('taught')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gita_pages');
    }
};
