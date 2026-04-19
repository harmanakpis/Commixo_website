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
        Schema::table('userjobs', function (Blueprint $table) {
           $table->string('city')->nullable()->after('location');
            $table->string('state')->nullable()->after('city');
            $table->decimal('lat', 10, 7)->nullable()->after('state');
            $table->decimal('lng', 10, 7)->nullable()->after('lat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('userjobs', function (Blueprint $table) {
            $table->dropColumn(['city', 'state', 'lat', 'lng']);
        });
    }
};
