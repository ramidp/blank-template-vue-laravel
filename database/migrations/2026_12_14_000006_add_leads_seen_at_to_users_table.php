<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Last time each panel user opened Leads > Messages and Leads > Subscribers.
     * The menu badges count the leads received after these dates.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('messages_seen_at')->nullable()->after('role');
            $table->timestamp('subscribers_seen_at')->nullable()->after('messages_seen_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['messages_seen_at', 'subscribers_seen_at']);
        });
    }
};
