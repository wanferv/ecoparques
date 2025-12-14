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
        Schema::create('app_role', function (Blueprint $t) {
            $t->id();
            $t->foreignId('app_id')->constrained('apps');
            $t->unsignedBigInteger('role_id');       // tabla roles (Spatie)
            $t->json('scopes')->nullable();
            $t->timestamps();
            $t->unique(['app_id','role_id']);
            $t->foreign('role_id')->references('id')->on('roles');
        });
    }




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_roles');
    }
};
