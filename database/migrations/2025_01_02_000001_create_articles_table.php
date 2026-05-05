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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_version_precedente')->nullable();
            $table->foreignId('user_id_auteur')->constrained('users')->onDelete('cascade');
            $table->string('titre', 255);
            $table->text('description');
            $table->string('fichier_pdf');
            $table->enum('status', [
                'soumis',
                'en_evaluation',
                'correction_requise',
                'accepte',
                'rejete',
                'publie'
            ])->default('soumis');
            $table->string('volume')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->foreign('id_version_precedente')
                  ->references('id')
                  ->on('articles')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
