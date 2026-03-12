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
        Schema::create('frentes', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad');
            $table->decimal('largo');
            $table->decimal('metro_lineal');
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
        Schema::dropIfExists('frentes');
    }
};
