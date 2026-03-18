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
           $table->string('role')->default('provider'); // admin or provider
            $table->string('business_name')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('show_phone')->default(true);
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('pricing_type')->nullable(); // hourly, fixed, contact
            $table->text('short_description')->nullable();
            $table->integer('experience')->nullable();
            $table->string('profile_photo')->nullable();
            $table->enum('status', ['active','pending','suspended','rejected'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
