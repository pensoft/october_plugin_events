<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class CreateEventsTable extends Migration
{
    public function up()
    {
        Schema::create('pensoft_events', function ($table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('location')->nullable();
            $table->boolean('online')->default(0);
            $table->unsignedInteger('topic_id')->nullable();
            $table->string('organiser')->nullable();
            $table->mediumText('speakers')->nullable(); // repeater JSON
            $table->string('url')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_person')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('topic_id');
            $table->index('start_date');
            $table->index('end_date');

            $table->foreign('topic_id')
                ->references('id')->on('pensoft_events_topics')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pensoft_events');
    }
}
