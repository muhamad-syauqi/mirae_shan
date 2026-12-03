<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $t->string('code', 20);
            $t->string('name');
            $t->string('category', 10)->default('Reguler');
            $t->string('table_no', 20)->nullable();
            $t->string('phone', 25)->nullable();
            $t->timestamps();
            $t->unique(['invitation_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};