<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('correlation_id')->index();

            // Para asociar el log a un modelo (opcional)
            $t->nullableMorphs('subject'); // subject_type, subject_id

            $t->string('channel', 20)->default('soap'); // soap|db|http|job|cli
            $t->string('service')->nullable();          // Nombre servicio/área
            $t->string('operation')->nullable();        // método/op
            $t->string('action')->nullable();           // create|update|delete|read|login
            $t->string('route')->nullable();            // /soap/... o endpoint
            $t->string('method', 10)->nullable();       // POST/GET

            $t->foreignId('user_id')->nullable()->constrained('users');
            $t->string('username')->nullable();
            $t->string('roles')->nullable();

            $t->string('client_ip', 45)->nullable();
            $t->string('user_agent')->nullable();

            $t->json('request_headers')->nullable();
            $t->string('request_hash', 64)->nullable();
            $t->integer('request_size')->nullable();

            $t->json('changes')->nullable();            // difs de modelos o resumen

            $t->boolean('success')->default(true);
            $t->string('status_code')->nullable();
            $t->integer('duration_ms')->nullable();
            $t->text('error')->nullable();

            // Cadena de integridad
            $t->string('prev_hash', 64)->nullable();
            $t->string('row_hash', 64)->nullable()->index();

            $t->timestamps();

            $t->index(['channel', 'service', 'operation']);
            $t->index(['user_id', 'created_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('audit_logs');
    }
};
