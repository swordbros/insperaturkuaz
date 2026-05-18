<?php

namespace Swordbros\Qr\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateTrackingTable extends Migration
{
    public function up()
    {
        Schema::create('swordbros_qr_tracking', function ($table) {
            $table->increments('id');
            $table->string('user_ip')->nullable();
            $table->string('redirect_url')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('swordbros_qr_tracking');
    }
}
