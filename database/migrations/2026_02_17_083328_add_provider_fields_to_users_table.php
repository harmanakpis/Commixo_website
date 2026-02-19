<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('whatsapp')->nullable();
            $table->string('available_days')->nullable();
            $table->string('working_hours')->nullable()->after('available_days');

        });
    }

    /**
     * Reverse the migrations.
     */
  public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'available_days',
                'working_hours','whatsapp'
            ]);
        });
    }
};
