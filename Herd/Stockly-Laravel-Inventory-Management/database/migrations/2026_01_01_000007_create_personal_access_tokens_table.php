<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();

            // Shortened to support MySQL/MariaDB installations
            // with a 1000-byte maximum index length.
            $table->string('tokenable_type', 100);
            $table->unsignedBigInteger('tokenable_id');

            $table->index(
                ['tokenable_type', 'tokenable_id'],
                'pat_tokenable_index'
            );

            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};