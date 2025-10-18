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
  
        Schema::create('pacientes_alergias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paciente_id')
            ->nullable()
            ->constrained('pacientes')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();
            

            $table->foreignId('alergia_id')
            ->nullable()
            ->constrained('alergias')
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

            $table->timestamps(); 
            });


            Schema::create('pacientes_enfermedades', function (Blueprint $table) {
                $table->id();
    
                $table->foreignId('paciente_id')
                ->nullable()
                ->constrained('pacientes')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
                
    
                $table->foreignId('enfermedad_id')
                ->nullable()
                ->constrained('enfermedades')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
    
                $table->timestamps(); 
                });

                Schema::create('pacientes_medicos', function (Blueprint $table) {
                    $table->id();
        
                    $table->foreignId('paciente_id')
                    ->nullable()
                    ->constrained('pacientes')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
                    
        
                    $table->foreignId('medico_id')
                    ->nullable()
                    ->constrained('medicos')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
        
                    $table->timestamps(); 
                    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
