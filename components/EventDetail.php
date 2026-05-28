<?php namespace Pensoft\Events\Components;

use Cms\Classes\ComponentBase;
use Pensoft\Events\Models\Event;

class EventDetail extends ComponentBase
{
    public $event;

    public function componentDetails()
    {
        return [
            'name'        => 'Event detail',
            'description' => 'Renders a single event by its slug.',
        ];
    }

    public function defineProperties()
    {
        return [
            'slug' => [
                'title'       => 'Slug',
                'description' => 'URL parameter for the event slug',
                'default'     => '{{ :slug }}',
                'type'        => 'string',
            ],
        ];
    }

    public function onRun()
    {
        $slug = $this->property('slug');
        if (!$slug) {
            return $this->controller->run('404');
        }

        $this->event = Event::with(['topics', 'image', 'country', 'gallery'])
            ->where('slug', $slug)
            ->first();

        if (!$this->event) {
            return $this->controller->run('404');
        }

        $this->page['event'] = $this->event;
    }

    public function onRender()
    {
        return $this->renderPartial('@default', [
            'event' => $this->event,
        ]);
    }
}
