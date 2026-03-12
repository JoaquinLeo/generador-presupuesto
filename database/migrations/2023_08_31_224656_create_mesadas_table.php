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
        Schema::create('mesadas', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad')->nullable();
            $table->decimal('largo', $precision = 15, $scale = 2)->nullable();
            $table->decimal('ancho', $precision = 15, $scale = 2)->nullable();
            $table->decimal('mc', $precision = 15, $scale = 2)->nullable();
            $table->biginteger('material_id')->unsigned()->nullable();
            $table->biginteger('presupuesto_id')->unsigned()->nullable();
            $table->timestamps();
            
            $table->foreign('material_id')
                ->references('id')
                ->on('materiales')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('presupuesto_id')
                ->references('id')
                ->on('presupuestos')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesadas');
    }
};
