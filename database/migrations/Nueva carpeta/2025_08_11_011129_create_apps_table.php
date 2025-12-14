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
        Schema::create('apps', function (Blueprint $t) {
            $t->id();
            $t->string('nombre',150);
            $t->text('descripcion')->nullable();
            $t->string('icono')->nullable();                   // clase Tabler o ruta img
            $t->string('url_base');                            // URL de entrada SSO
            $t->enum('tipo_protocolo',['SAML','OIDC','CAS','Custom']);
            $t->string('entity_id')->nullable();               // SAML
            $t->string('client_id')->nullable();               // OIDC
            $t->text('client_secret')->nullable();             // Encrypted cast
            $t->string('metadata_url')->nullable();            // XML/JSON metadata
            $t->json('claims_static')->nullable();             // pares fijos a emitir
            $t->integer('orden_menu')->default(0);
            $t->boolean('visible')->default(true);
            $t->foreignId('creado_por')->nullable()->constrained('users');
            $t->foreignId('actualizado_por')->nullable()->constrained('users');
            $t->timestamps();
            $t->index(['visible','orden_menu']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
