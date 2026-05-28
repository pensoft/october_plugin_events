<?php namespace Pensoft\Events\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class ReplaceCountryWithCountryId extends Migration
{
    public function up()
    {
        // Drop the old free-text country column (and its index) if present
        Schema::table('pensoft_events', function ($table) {
            if (Schema::hasColumn('pensoft_events', 'country')) {
                try { $table->dropIndex(['country']); } catch (\Exception $e) {}
                $table->dropColumn('country');
            }
        });

        // Add country_id FK to RainLab.Location countries
        Schema::table('pensoft_events', function ($table) {
            if (!Schema::hasColumn('pensoft_events', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->after('location');
                $table->index('country_id');

                if (Schema::hasTable('rainlab_location_countries')) {
                    $table->foreign('country_id')
                        ->references('id')->on('rainlab_location_countries')
                        ->onDelete('set null');
                }
            }
        });
    }

    public function down()
    {
        Schema::table('pensoft_events', function ($table) {
            if (Schema::hasColumn('pensoft_events', 'country_id')) {
                try { $table->dropForeign(['country_id']); } catch (\Exception $e) {}
                try { $table->dropIndex(['country_id']); } catch (\Exception $e) {}
                $table->dropColumn('country_id');
            }
        });

        Schema::table('pensoft_events', function ($table) {
            if (!Schema::hasColumn('pensoft_events', 'country')) {
                $table->string('country')->nullable()->after('location');
                $table->index('country');
            }
        });
    }
}
