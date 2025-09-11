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
    Schema::create('footer_settings', function (Blueprint $table) {
        $table->id();
        $table->string('about_text', 500)->nullable();
        $table->string('logo_path')->nullable();
        $table->string('phone1')->nullable();
        $table->string('phone2')->nullable();
        $table->string('phone3')->nullable();
        $table->string('email1')->nullable();
        $table->string('email2')->nullable();
        $table->string('facebook_url')->nullable();
        $table->string('instagram_url')->nullable();
        $table->string('twitter_url')->nullable();
        $table->timestamps();
    });
}
public function down()
{
    Schema::dropIfExists('footer_settings');
}

};
