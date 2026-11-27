<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table DEMANDE du MCD.
 * La relation « fait » (1,n / 1,1) est portée par la clé étrangère agent_id.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('motif', ['maladie', 'evenement_familial', 'formation', 'conge_personnel', 'autre']);
            $table->string('justificatif')->nullable();
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $table->text('motif_refus')->nullable();
            $table->foreignId('traite_par')->nullable()->constrained('agents')->nullOnDelete();
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();

            $table->index('statut');
            $table->index(['agent_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
