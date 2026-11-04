<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('omni_resumption_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assistant_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('omni_ticket_id');
            $table->string('phone_number');
            $table->string('send_target');
            $table->string('contact_name')->nullable();
            $table->unsignedInteger('attempts_sent')->default(0);
            $table->timestamp('last_activity_at');
            $table->timestamp('customer_last_message_at')->nullable();
            $table->timestamps();

            $table->unique(['assistant_id', 'omni_ticket_id']);
            $table->index(['assistant_id', 'last_activity_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('omni_resumption_followups');
    }
};
