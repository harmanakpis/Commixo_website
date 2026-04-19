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
        Schema::table('setting', function (Blueprint $table) {
            $table->string('footer_logo')->nullable();
            $table->string('office_location')->nullable();
            
            // Social links
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
        });
    }

    public function down()
    {
        Schema::table('setting', function (Blueprint $table) {
            $table->dropColumn([
                'footer_logo',
                'office_location',
                'twitter',
                'linkedin',
                'youtube'
            ]);
        });
    }
};
