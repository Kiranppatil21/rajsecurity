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
    Schema::table('pages', function (Blueprint $table) {
        $table->boolean('show_in_header')->default(false);
        $table->boolean('show_in_footer_links')->default(false);
        $table->boolean('show_in_footer_services')->default(false);
        $table->integer('footer_order')->default(0);
    });
}
public function down()
{
    Schema::table('pages', function (Blueprint $table) {
        $table->dropColumn(['show_in_header','show_in_footer_links','show_in_footer_services','footer_order']);
    });
}

};
