<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0799_crew', function (Blueprint $table) {
            $table->id();
            $table->string('language_name');
            $table->string('shift_name');
            $table->date('hired_on')->nullable();
            $table->boolean('active_crew')->default(false);
            $table->date('review_on')->nullable();
            $table->text('crew_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0799_crew');
    }
};
