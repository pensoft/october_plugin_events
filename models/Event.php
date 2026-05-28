<?php namespace Pensoft\Events\Models;

use Model;
use Str;

class Event extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    public $table = 'pensoft_events';

    /** Auto-generate slug from title on first save (Sluggable trait) */
    protected $slugs = ['slug' => 'title'];

    public $rules = [
        'title'      => 'required|max:255',
        'slug'       => 'nullable|max:255|unique:pensoft_events',
        'start_date' => 'required|date',
        'end_date'   => 'required|date|after_or_equal:start_date',
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'start_date',
        'end_date',
        'location',
        'country_id',
        'online',
        'organiser',
        'speakers',
        'url',
        'email',
        'contact_person',
        'sort_order',
    ];

    protected $jsonable = ['speakers'];

    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public $belongsTo = [
        'country' => [
            \RainLab\Location\Models\Country::class,
            'key' => 'country_id',
        ],
    ];

    public $belongsToMany = [
        'topics' => [
            \Pensoft\Events\Models\EventTopic::class,
            'table'      => 'pensoft_events_event_topic',
            'key'        => 'event_id',
            'otherKey'   => 'topic_id',
            'order'      => 'sort_order',
            'timestamps' => true,
        ],
    ];

    /**
     * Returns the list of enabled countries [id => name] for backend dropdown.
     */
    public function getCountryIdOptions()
    {
        return \RainLab\Location\Models\Country::isEnabled()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    public $attachOne = [
        'image' => \System\Models\File::class,
    ];

    public $attachMany = [
        'gallery' => \System\Models\File::class,
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('end_date', '>=', now())->orderBy('start_date', 'asc');
    }

    public function scopePast($query)
    {
        return $query->where('end_date', '<', now())->orderBy('start_date', 'desc');
    }

    /**
     * Generates a slug that is unique within the events table.
     * Used by the backfill migration; also safe to call from elsewhere.
     */
    public function generateUniqueSlug(string $source): string
    {
        $base = Str::slug($source) ?: 'event';
        $slug = $base;
        $i = 2;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->where('id', '<>', $this->id ?: 0)
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
