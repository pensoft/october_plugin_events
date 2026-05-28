<?php namespace Pensoft\Events\Updates;

use DB;
use Str;
use Schema;
use October\Rain\Database\Updates\Migration;

class AddSlugToEventsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('pensoft_events', 'slug')) {
            Schema::table('pensoft_events', function ($table) {
                $table->string('slug')->nullable()->after('title');
                $table->index('slug');
            });
        }

        // Backfill slugs via raw queries (no model events / validation)
        $rows = DB::table('pensoft_events')
            ->where(function ($q) {
                $q->whereNull('slug')->orWhere('slug', '');
            })
            ->get(['id', 'title']);

        $used = DB::table('pensoft_events')
            ->whereNotNull('slug')
            ->where('slug', '<>', '')
            ->pluck('slug')
            ->all();
        $used = array_flip($used);

        foreach ($rows as $row) {
            $base = Str::slug((string) $row->title) ?: ('event-' . $row->id);
            $slug = $base;
            $i = 2;
            while (isset($used[$slug])) {
                $slug = $base . '-' . $i++;
            }
            $used[$slug] = true;

            DB::table('pensoft_events')
                ->where('id', $row->id)
                ->update(['slug' => $slug]);
        }
    }

    public function down()
    {
        Schema::table('pensoft_events', function ($table) {
            if (Schema::hasColumn('pensoft_events', 'slug')) {
                try { $table->dropIndex(['slug']); } catch (\Exception $e) {}
                $table->dropColumn('slug');
            }
        });
    }
}
