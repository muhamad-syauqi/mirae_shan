<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('slug')->unique();
            $t->string('groom');
            $t->string('bride');
            $t->date('event_date')->nullable();
            $t->string('event_time')->nullable();
            $t->string('venue')->nullable();
            $t->text('address')->nullable();
            $t->string('maps_url')->nullable();
            $t->text('opening')->nullable();
            $t->text('message')->nullable();
            $t->string('primary_color', 7)->default('#6b7c4b');
            $t->string('accent_color', 7)->default('#c0586f');
            $t->string('font', 10)->default('serif');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};