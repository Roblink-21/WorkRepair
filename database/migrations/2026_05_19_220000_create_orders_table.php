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
        Schema::create('orders', function (Blueprint $table) {
               // ID para la tabla de la BDD
            $table->id();

            // columnas para la tabla BDD
            $table->string('name', 45);
            $table->date('entry_date')->nullable();
            $table -> enum('status', [0,1,2,3]) -> default(0);

            // columnas que seran podran aceptar regitros null para la tabla de la BDD
            $table->string('description_trouble')->nullable();

            // columnas especiales para la tabla de la BDD
            $table->timestamps();

            //relación con la tabla equipment
            //una orden solo puede tener un equipo y un equipo pertenece a una orden
            $table->unsignedBigInteger('equipment_id');
            $table->foreign('equipment_id')
                ->unique()
                ->references('id')
                ->on('equipment')
                ->onDelete('cascade');

            //relación con la tabla users
            //un usuario puede tener muchas ordenes, pero una orden solo puede tener un usuario
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
                
                //relación con la tabla follow_ups
                //una orden solo puede tener un seguimiento y un seguimiento pertenece a una orden
            $table->unsignedBigInteger('follow_up_id');
            $table->foreign('follow_up_id')
                ->unique()
                ->references('id')
                ->on('follow_ups')
                ->onDelete('cascade');  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
