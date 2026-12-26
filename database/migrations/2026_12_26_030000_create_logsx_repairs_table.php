<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logsx_repairs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('server_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('kind', 16);
            // The rule that found the fault.
            $table->string('rule', 48);
            // What was changed, encrypted: it may name files and hold lines of them.
            $table->longText('data');
            // The file as it was before, encrypted, for the way back.
            $table->longText('copy')->nullable();
            // running, done, undone
            $table->string('state', 12);
            $table->timestamps();
            $table->index(['server_id', 'created_at']);
            $table->foreign('server_id')->references('id')->on('servers')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logsx_repairs');
    }
};
