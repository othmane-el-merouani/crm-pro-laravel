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
        Schema::rename('tache_c_r_m_s', 'taches_crm');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('taches_crm', 'tache_c_r_m_s');
    }
};
