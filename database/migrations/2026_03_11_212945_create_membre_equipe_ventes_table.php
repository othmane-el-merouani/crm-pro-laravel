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
        Schema::create('membre_equipe_ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipe_vente_id')->constrained('equipe_ventes')->cascadeOnDelete();
            $table->foreignId('utilisateur_id')->constrained('users')->cascadeOnDelete();
            $table->string('role')->default('Sales Rep');
            $table->timestamps();

            // One user can only be in the same team once
            $table->unique(['equipe_vente_id', 'utilisateur_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membre_equipe_ventes');
    }
};
