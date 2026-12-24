<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logsx_shares', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('server_id');
            $table->unsignedInteger('user_id')->nullable();
            // Where the text came from, only for the people of the server. Guests see the name of the file.
            $table->text('path');
            // The address is found by its hash; the address itself is encrypted, so the list can show it again.
            $table->char('hash', 64)->nullable()->unique();
            $table->text('address')->nullable();
            // The cleaned text, packed. The original is never stored.
            $table->binary('text');
            $table->unsignedInteger('lines');
            $table->unsignedInteger('size');
            $table->text('counts');
            // Empty: a preview nobody shared yet.
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('created_at')->nullable()->index();
            $table->index(['server_id', 'ends_at']);
            $table->foreign('server_id')->references('id')->on('servers')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
        // A blob ends at 64 KiB on MySQL and MariaDB.
        if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::getConnection()->statement('ALTER TABLE '.Schema::getConnection()->getTablePrefix().'logsx_shares MODIFY text MEDIUMBLOB NOT NULL');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('logsx_shares');
    }
};
