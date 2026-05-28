<?php namespace Pensoft\Events;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public $require = ['RainLab.Location'];

    public function pluginDetails()
    {
        return [
            'name'        => 'Events',
            'description' => 'Manage events with topics, speakers, gallery, and metadata.',
            'author'      => 'Pensoft',
            'icon'        => 'icon-calendar',
        ];
    }

    public function registerNavigation()
    {
        return [
            'events' => [
                'label'       => 'Events',
                'url'         => Backend::url('pensoft/events/events'),
                'icon'        => 'icon-calendar',
                'permissions' => ['pensoft.events.*'],
                'order'       => 510,
                'sideMenu' => [
                    'events' => [
                        'label'       => 'Events',
                        'icon'        => 'icon-calendar',
                        'url'         => Backend::url('pensoft/events/events'),
                        'permissions' => ['pensoft.events.manage_events'],
                    ],
                    'topics' => [
                        'label'       => 'Topics',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('pensoft/events/topics'),
                        'permissions' => ['pensoft.events.manage_topics'],
                    ],
                ],
            ],
        ];
    }

    public function registerPermissions()
    {
        return [
            'pensoft.events.manage_events' => [
                'tab'   => 'Events',
                'label' => 'Manage events',
            ],
            'pensoft.events.manage_topics' => [
                'tab'   => 'Events',
                'label' => 'Manage event topics',
            ],
        ];
    }

    public function registerFormWidgets()
    {
        return [];
    }

    public function registerComponents()
    {
        return [
            \Pensoft\Events\Components\EventsList::class  => 'eventsList',
            \Pensoft\Events\Components\EventDetail::class => 'eventDetail',
        ];
    }
}
