<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateEventTopicPivotTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_events_event_topic', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->unsignedInteger('event_id');
            $table->unsignedInteger('topic_id');
            $table->timestamps();

            $table->unique(['event_id', 'topic_id'], 'pensoft_events_event_topic_unique');
            $table->index('event_id');
            $table->index('topic_id');

            $table->foreign('event_id')
                ->references('id')->on('pensoft_events')
                ->onDelete('cascade');

            $table->foreign('topic_id')
                ->references('id')->on('pensoft_events_topics')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_events_event_topic');
    }
}
