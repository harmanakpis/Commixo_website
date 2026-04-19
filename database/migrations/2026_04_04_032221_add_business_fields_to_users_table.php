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
        Schema::table('users', function (Blueprint $table) {
           $table->string('website')->nullable();

            $table->enum('licensed', ['yes','no','na'])->default('na');
            $table->enum('red_seal', ['yes','no','na'])->default('na');

            $table->boolean('is_paid')->default(0);
            $table->boolean('is_verified')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
                 $table->dropColumn([
                'website',
                'licensed',
                'red_seal',
                'is_paid',
                'is_verified'
            ]);
        });
    }
};
