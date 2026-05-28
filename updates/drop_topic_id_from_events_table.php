<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class DropTopicIdFromEventsTable extends Migration
{
    public function up()
    {
        Schema::table('pensoft_events', function ($table) {
            if (Schema::hasColumn('pensoft_events', 'topic_id')) {
                try { $table->dropForeign(['topic_id']); } catch (\Exception $e) {}
                try { $table->dropIndex(['topic_id']); } catch (\Exception $e) {}
                $table->dropColumn('topic_id');
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_events', function ($table) {
            if (!Schema::hasColumn('pensoft_events', 'topic_id')) {
                $table->unsignedInteger('topic_id')->nullable()->after('online');
                $table->index('topic_id');
                $table->foreign('topic_id')
                    ->references('id')->on('pensoft_events_topics')
                    ->onDelete('set null');
            }
        });
    }
}
