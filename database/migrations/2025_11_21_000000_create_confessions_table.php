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
        Schema::create('confessions', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('call_name');
            $table->string('instagram_username');
            $table->text('hobby');
            $table->text('preference');
            $table->boolean('terms_accepted')->default(false);
            $table->string('proposal_response')->nullable();
            $table->text('proposal_message')->nullable();
            $table->timestamp('proposal_responded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('confessions');
    }
};
