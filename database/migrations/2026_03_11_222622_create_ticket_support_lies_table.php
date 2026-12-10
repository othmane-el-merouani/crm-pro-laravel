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
        Schema::create('ticket_support_lies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunite_id')->constrained('opportunites')->cascadeOnDelete();
            $table->unsignedBigInteger('ticket_id');
            $table->timestamps();

            // One ticket can only be linked to the same opportunity once
            $table->unique(['opportunite_id', 'ticket_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_support_lies');
    }
};
