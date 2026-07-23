<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('issuer');
            $table->string('date');
            $table->string('credential_id')->nullable();
            $table->text('description')->nullable();
            $table->string('verify_url')->nullable();
            $table->string('badge_color')->default('cyan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
