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
        Schema::table('clients', function (Blueprint $table) {
            // Add the foreign key
            $table->foreignId('adresse_id')->nullable()->constrained('adresses')->nullOnDelete();
            // Remove old columns
            $table->dropColumn(['address', 'city']);
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['adresse_id']);
            $table->dropColumn('adresse_id');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
        });
    }
};
