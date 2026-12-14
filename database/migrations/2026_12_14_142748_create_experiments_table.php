<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('introduction');
            $table->text('materials');
            $table->text('procedure');
            $table->text('result');
            $table->text('explanation');
            $table->string('image_e');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiments');
    }
};