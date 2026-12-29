<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('guest_code', 20);
            $table->string('name', 150);
            $table->string('phone', 20)->nullable();
            // group: tampilan dan statistik; tier: dipakai scanner (WOScan)
            $table->enum('group', ['keluarga', 'teman', 'rekan_kerja', 'lainnya'])->default('lainnya');
            $table->enum('tier', ['reguler', 'vip', 'vvip'])->default('reguler');
            $table->string('table_number', 10)->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->unique(['invitation_id', 'guest_code']);
            $table->index(['invitation_id', 'checked_in_at']);
        });

        Schema::create('guest_qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->unique()->constrained()->cascadeOnDelete();
            $table->char('token', 40)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('status', ['hadir', 'tidak_hadir', 'ragu']);
            $table->unsignedTinyInteger('total_person')->default(1);
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('guest_wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_name', 150);
            $table->text('message');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('invitation_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('viewed_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('invitation_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['invitation_id', 'user_id']);
        });

        Schema::create('scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('scanned_by')->constrained('users')->cascadeOnDelete();
            $table->string('scanned_value');
            $table->enum('result', ['success', 'duplicate', 'invalid']);
            $table->timestamp('scanned_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['scan_logs', 'invitation_staff', 'invitation_views', 'guest_wishes', 'rsvps', 'guest_qr_codes', 'guests'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
