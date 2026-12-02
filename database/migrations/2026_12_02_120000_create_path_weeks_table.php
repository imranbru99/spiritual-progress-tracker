<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('path_weeks', function (Blueprint $table) {
            $table->id();
            $table->string('week_label');
            $table->date('week_of')->nullable();
            $table->string('tradition');
            $table->unsignedInteger('minutes')->default(0);
            $table->string('obstacle');
            $table->boolean('kept')->default(false);
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('path_weeks');
    }
};
