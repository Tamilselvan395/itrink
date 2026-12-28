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
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('traffic_source', 100)->nullable()->after('admin_notes');
            $table->string('utm_source', 120)->nullable()->after('traffic_source');
            $table->string('utm_medium', 120)->nullable()->after('utm_source');
            $table->string('utm_campaign', 150)->nullable()->after('utm_medium');
            $table->string('referrer_url', 500)->nullable()->after('utm_campaign');
            $table->string('landing_page', 500)->nullable()->after('referrer_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'traffic_source',
                'utm_source',
                'utm_medium',
                'utm_campaign',
                'referrer_url',
                'landing_page',
            ]);
        });
    }
};
