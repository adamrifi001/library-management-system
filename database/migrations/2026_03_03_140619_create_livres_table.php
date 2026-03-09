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
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 20)->unique();
            $table->string('titre');
            $table->text('resume')->nullable();
            $table->foreignId('editeur_id')->constrained('editeurs')->onDelete('cascade');
            $table->year('annee_publication');
            $table->string('langue', 50);
            $table->integer('nb_pages');
            $table->foreignId('categorie_id')->constrained('categorie_livres')->onDelete('cascade');
            $table->string('cote', 50);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
