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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examinateur_id')
                  ->constrained('examinateurs')
                  ->cascadeOnDelete();
            $table->foreignId('collaborateur_id')  
                  ->constrained('collaborateurs')
                  ->cascadeOnDelete();   
            $table->unsignedTinyInteger('note');
           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
