<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $t) {
            $t->string('theme', 40)->nullable();
            $t->string('cover')->nullable();
            $t->text('wa_template')->nullable();
        });

        Schema::table('guests', function (Blueprint $t) {
            $t->unsignedTinyInteger('pax')->default(1);
            $t->timestamp('checked_in_at')->nullable();
            $t->timestamp('checked_out_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('invitations', fn (Blueprint $t) => $t->dropColumn(['theme', 'cover', 'wa_template']));
        Schema::table('guests', fn (Blueprint $t) => $t->dropColumn(['pax', 'checked_in_at', 'checked_out_at']));
    }
};