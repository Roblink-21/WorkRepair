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
        Schema::create('documents', function (Blueprint $table) {
           $table->id();
           $table->string('name');                 // Ej: "Presupuesto_Equipo_HP.pdf"
           $table->string('path');                 // Ej: "documents/estimates/abc1234.pdf"
           $table->string('mime_type')->nullable();// Ej: "application/pdf"
           $table->unsignedBigInteger('size')->nullable(); // Tamaño en bytes
           $table->morphs('documentable'); // Crea 'documentable_type' y 'documentable_id'
     
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
