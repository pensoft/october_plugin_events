<?php namespace Pensoft\Events\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

class Events extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\ReorderController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public $requiredPermissions = ['pensoft.events.manage_events'];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Pensoft.Events', 'events', 'events');
    }
}
