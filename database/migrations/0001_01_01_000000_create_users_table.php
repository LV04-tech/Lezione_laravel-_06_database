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
            $table->id(); //con il metodo id() io sto definendo una colonna che contiene numeri interi autoincrementali senza segno;
            $table->string('name');// con  il metodo string sto definendo una colonna contenente un dato di tipo string con un massimo di 255 caratteri.il Name invece e il nome della colonna al cui sto attribuendo il dato

            $table->string('email')->unique(); //il metodo unique() definisce che ogni record deve avere questo campo con valore univoco.non ci possono esserci due record con la stessa mail
            $table->timestamp('email_verified_at')->nullable(); //timestamp crea due colonne che identificano la dsta di creazione e la data di aggiornamento della riga. crea due colonne Created act e updated app.il metodo nullable permette alla colonna di avere come dato vaido il null.
            // di base i database non possono avere i campi null, i campi vuoti. e come se fosse un segnaposto per un dato.
            $table->string('password');
            $table->rememberToken();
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
