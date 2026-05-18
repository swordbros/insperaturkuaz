<?php

namespace Swordbros\Qr\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Tracking extends Controller
{
    public $implement = ['Backend\Behaviors\ListController'];
    public $listConfig = 'config_list.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Swordbros.Qr', 'qrcode', 'tracking');
    }
}
