<?php

namespace Swordbros\Qr\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('swordbros_qr_settings', function ($table) {
            $table->increments('id');
            $table->string('redirect_url')->nullable();
            $table->text('error_description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('swordbros_qr_settings');
    }
}
