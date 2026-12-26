<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * What lies at mclo.gs can only be deleted with the key that came with it. The key has a place of its own here, on purpose without foreign keys:
 * it outlives the link, the server, the account and the extension, until the log is gone there.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Both parts can run again after a stop in between.
        if (! Schema::hasTable('logsx_sent')) {
            Schema::create('logsx_sent', function (Blueprint $table): void {
                $table->id();
                // Set as long as the link stands in the list of the server.
                $table->unsignedBigInteger('share_id')->nullable()->unique();
                $table->unsignedInteger('server_id')->nullable()->index();
                $table->unsignedInteger('user_id')->nullable()->index();
                $table->string('server')->default('');
                $table->string('by')->default('');
                $table->text('path');
                // Encrypted: the link, the number there, and the key.
                $table->text('address');
                $table->string('reason', 16)->nullable();
                $table->timestamp('ended_at')->nullable()->index();
                // How often they refused to delete it, and when they were asked first, last, and are to be asked next.
                $table->unsignedInteger('tries')->default(0);
                $table->timestamp('first_try_at')->nullable();
                $table->timestamp('tried_at')->nullable();
                $table->timestamp('next_at')->nullable();
                // Nobody there is asked for anything before this.
                $table->timestamp('rest_until')->nullable()->index();
                $table->timestamp('given_up_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
        DB::table('logsx_shares')->whereNull('logsx_shares.hash')->whereNotNull('logsx_shares.address')
            ->leftJoin('servers', 'servers.id', '=', 'logsx_shares.server_id')->leftJoin('users', 'users.id', '=', 'logsx_shares.user_id')
            ->select(['logsx_shares.id', 'logsx_shares.server_id', 'logsx_shares.user_id', 'logsx_shares.path', 'logsx_shares.address', 'logsx_shares.created_at', 'servers.name', 'users.username'])
            ->chunkById(200, function ($rows): void {
                foreach ($rows as $row) {
                    $address = rescue(fn () => json_decode(Crypt::decryptString($row->address), true), null, false);
                    if (($address['token'] ?? '') !== '') {
                        DB::table('logsx_sent')->insertOrIgnore(['share_id' => $row->id, 'server_id' => $row->server_id, 'user_id' => $row->user_id, 'server' => (string) $row->name, 'by' => (string) $row->username, 'path' => $row->path, 'address' => $row->address, 'created_at' => $row->created_at]);
                    }
                }
            }, 'logsx_shares.id', 'id');
    }

    /** The table stays: with it the only keys to logs that still lie outside would be gone. */
    public function down(): void {}
};
