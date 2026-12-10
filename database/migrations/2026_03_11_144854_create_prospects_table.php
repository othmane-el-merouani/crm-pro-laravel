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
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('societe')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('source')->nullable(); // ex: website, referral, cold call
            $table->enum('statut', ['nouveau', 'contacte', 'qualifie', 'converti', 'perdu'])
                ->default('nouveau');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
