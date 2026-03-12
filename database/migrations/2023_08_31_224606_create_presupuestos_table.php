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
        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id();
            $table->biginteger('material_id')->unsigned()->nullable();
            $table->decimal('precio_momento', $precision = 15, $scale = 2)->nullable();
            $table->string('cliente')->nullable();
            $table->bigInteger('telefono')->nullable();
            $table->string('domicilio')->nullable();
            $table->decimal('mesada', $precision = 15, $scale = 2)->nullable();
            $table->decimal('zocalo', $precision = 15, $scale = 2)->nullable();
            $table->decimal('frente', $precision = 15, $scale = 2)->nullable();
            $table->decimal('bacha', $precision = 15, $scale = 2)->nullable();
            $table->decimal('per_y_peg', $precision = 15, $scale = 2)->nullable();
            $table->decimal('anafe', $precision = 15, $scale = 2)->nullable();
            $table->decimal('precio_total_pesos', $precision = 15, $scale = 2)->nullable();
            $table->decimal('precio_total_dolar', $precision = 15, $scale = 2)->nullable();

            $table->timestamps();
            
            $table->foreign('material_id')
                ->references('id')
                ->on('materiales')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presupuestos');
    }
};
