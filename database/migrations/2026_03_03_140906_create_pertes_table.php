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
        Schema::create('pertes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exemplaire_id')->constrained('exemplaires')->onDelete('cascade');
            $table->date('date_constat');
            $table->text('motif')->nullable();
            $table->enum('statut', ['signale', 'traite', 'rembourse', 'remplace'])->default('signale');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertes');
    }
};
