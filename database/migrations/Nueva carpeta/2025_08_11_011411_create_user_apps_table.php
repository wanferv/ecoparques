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
        Schema::create('user_app', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->foreignId('app_id')->constrained('apps');
            $t->boolean('allowed')->default(true);
            $t->json('scopes')->nullable();
            $t->json('attrs')->nullable();
            $t->dateTime('expires_at')->nullable();
            $t->dateTime('last_used_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id','app_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_apps');
    }
};
