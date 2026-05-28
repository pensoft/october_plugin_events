<?php namespace Pensoft\Events\Models;

use Model;

class EventTopic extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;

    public $table = 'pensoft_events_topics';

    public $rules = [
        'title' => 'required|max:255',
    ];

    protected $fillable = ['title', 'sort_order'];

    protected $dates = ['deleted_at', 'created_at', 'updated_at'];

    public $belongsToMany = [
        'events' => [
            \Pensoft\Events\Models\Event::class,
            'table'    => 'pensoft_events_event_topic',
            'key'      => 'topic_id',
            'otherKey' => 'event_id',
            'timestamps' => true,
        ],
    ];
}
