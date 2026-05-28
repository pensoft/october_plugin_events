<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class AddCountryToEventsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('pensoft_events', 'country')) {
            Schema::table('pensoft_events', function ($table) {
                $table->string('country')->nullable()->after('location');
                $table->index('country');
            });
        }
    }

    public function down()
    {
        Schema::table('pensoft_events', function ($table) {
            if (Schema::hasColumn('pensoft_events', 'country')) {
                try { $table->dropIndex(['country']); } catch (\Exception $e) {}
                $table->dropColumn('country');
            }
        });
    }
}
