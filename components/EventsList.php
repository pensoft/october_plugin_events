<?php namespace Pensoft\Events\Components;

use DB;
use Cms\Classes\ComponentBase;
use Pensoft\Events\Models\Event;
use Pensoft\Events\Models\EventTopic;
use RainLab\Location\Models\Country;

class EventsList extends ComponentBase
{
    public $events;
    public $topics;
    public $countries;
    public $detailPage;

    public function componentDetails()
    {
        return [
            'name'        => 'Events list',
            'description' => 'Renders the events listing with search & filter.',
        ];
    }

    public function defineProperties()
    {
        return [
            'perPage' => [
                'title'       => 'Items per page',
                'type'        => 'string',
                'default'     => '12',
                'validation'  => ['regex' => ['pattern' => '^[0-9]+$']],
            ],
            'detailPage' => [
                'title'       => 'Detail page',
                'description' => 'CMS page used for the event detail (must accept :slug).',
                'type'        => 'dropdown',
                'default'     => 'event',
            ],
        ];
    }

    public function getDetailPageOptions()
    {
        return \Cms\Classes\Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    /**
     * Theme-override partials don't always inherit the component's public
     * properties as Twig variables, so render the default partial with the
     * data passed in explicitly.
     */
    public function onRender()
    {
        return $this->renderPartial('@default', [
            'events'     => $this->events,
            'topics'     => $this->topics,
            'countries'  => $this->countries,
            'detailPage' => $this->detailPage,
        ]);
    }

    public function onRun()
    {
        $this->detailPage = $this->property('detailPage') ?: 'event';

        $this->topics = EventTopic::orderBy('sort_order')
            ->withCount('events')
            ->get();

        // Only enabled countries that are linked to at least one event.
        // Use DB::table to bypass the Sortable trait's default ORDER BY, which
        // PostgreSQL rejects together with SELECT DISTINCT.
        $usedCountryIds = DB::table('pensoft_events')
            ->whereNotNull('country_id')
            ->whereNull('deleted_at')
            ->distinct()
            ->pluck('country_id')
            ->all();

        $this->countries = $usedCountryIds
            ? Country::isEnabled()
                ->whereIn('id', $usedCountryIds)
                ->orderBy('name')
                ->get(['id', 'name'])
            : collect();

        $this->events = $this->loadEvents();
    }

    /**
     * AJAX handler for live filtering.
     */
    public function onFilter()
    {
        $this->detailPage = $this->property('detailPage') ?: 'event';
        $events = $this->loadEvents();

        return [
            '#eventsGrid' => $this->renderPartial('@grid', ['events' => $events, 'detailPage' => $this->detailPage]),
        ];
    }

    /**
     * AJAX handler for selectize remote autocomplete.
     */
    public function onSearchSuggest()
    {
        $q = trim((string) post('q'));
        $query = Event::query()->select('id', 'title', 'slug', 'start_date');

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }

        $items = $query->orderBy('start_date', 'desc')->limit(10)->get()->map(function ($e) {
            return [
                'id'    => $e->id,
                'title' => $e->title,
                'slug'  => $e->slug,
                'date'  => $e->start_date ? $e->start_date->format('M Y') : '',
            ];
        });

        return ['items' => $items->all()];
    }

    protected function loadEvents()
    {
        $perPage = (int) $this->property('perPage') ?: 12;

        // Read incoming filters
        $q         = trim((string) get('q', post('q', '')));
        $topicIds  = array_values(array_filter(array_map('intval', (array) get('topics', post('topics', [])))));
        $months    = array_values(array_filter(array_map('intval', (array) get('months', post('months', [])))));
        $countries = array_values(array_filter(array_map('intval', (array) get('countries', post('countries', [])))));

        $hasFilter = $q !== '' || $topicIds || $months || $countries;

        // ----- DEFAULT: no filters → list every upcoming event (chronological) -----
        if (!$hasFilter) {
            return Event::query()
                ->with(['topics', 'image', 'country'])
                ->whereDate('end_date', '>=', now()->toDateString())
                ->orderBy('start_date', 'asc')
                ->paginate($perPage);
        }

        // ----- FILTERED: user submitted filters → show all matches (past or upcoming) -----
        $query = Event::query()->with(['topics', 'image', 'country']);

        if ($q !== '') {
            $query->where('title', 'like', '%' . $q . '%');
        }

        if ($topicIds) {
            $query->whereHas('topics', function ($w) use ($topicIds) {
                $w->whereIn('pensoft_events_topics.id', $topicIds);
            });
        }

        if ($months) {
            // Cross-DB month extraction (PostgreSQL & MySQL both support EXTRACT)
            $query->whereRaw('extract(month from start_date) in (' . implode(',', $months) . ')');
        }

        if ($countries) {
            // Keep only enabled countries — drop disabled ids silently
            $enabledIds = Country::isEnabled()->whereIn('id', $countries)->pluck('id')->all();
            if ($enabledIds) {
                $query->whereIn('country_id', $enabledIds);
            }
        }


        return $query->orderBy('start_date', 'desc')
            ->paginate($perPage)
            ->appends(request()->query());
    }
}
