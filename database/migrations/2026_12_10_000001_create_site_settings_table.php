<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->boolean('launch_mode_enabled')->default(true);
            $table->timestamp('launch_at')->nullable();
            $table->string('launch_title')->default('Something Wholesome Is Sprouting');
            $table->text('launch_subtitle')->nullable();
            $table->timestamps();
        });

        DB::table('site_settings')->insert([
            'launch_mode_enabled' => ! app()->runningUnitTests(),
            'launch_at' => '2027-01-01 00:00:00',
            'launch_title' => 'Something Wholesome Is Sprouting',
            'launch_subtitle' => 'Our traditional 18-grain sprouted Health Mix store officially opens on January 1, 2027 at 12:00 AM.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
