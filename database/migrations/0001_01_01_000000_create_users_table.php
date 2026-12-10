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
        Schema::create('users', function (Blueprint $table) {
            $table->id();                                        // Clé primaire
            $table->string('nom', 100);                          // Nom (remplace "name" de Laravel)
            $table->string('prenom', 100);                       // Prénom
            $table->string('email')->unique();                   // E-mail de connexion, unique
            $table->timestamp('email_verified_at')->nullable();  // Date de vérification de l'e-mail
            $table->string('password');                          // Mot de passe haché
            $table->string('telephone', 20)->nullable();         // Numéro (utile pour Flooz/T-Money)
            $table->string('adresse')->nullable();               // Adresse de livraison par défaut
            $table->enum('role', ['client', 'admin'])
                ->default('client');                           // Rôle : client par défaut
            $table->rememberToken();                             // Option "se souvenir de moi"
            $table->timestamps();  
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
