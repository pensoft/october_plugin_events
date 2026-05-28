<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateEventTopicsTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_events_topics', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_events_topics');
    }
}
