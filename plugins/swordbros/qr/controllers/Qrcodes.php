<?php

namespace Swordbros\Qr\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Input;
use Swordbros\Base\Controllers\Amele;

class Qrcodes extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class
    ];
    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $pageTitle = 'QR Code';
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Swordbros.Qr', 'qrcode', 'qrcodes');
    }
    public function beforeDisplay()
    {
        $this->loadAssets();
    }
    private function loadAssets(){
        $this->addJs('/plugins/swordbros/assets/js/qrcode.min.js');
        $this->addJs('/plugins/swordbros/assets/js/swordbros-qr.js');
        $this->addJs('https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js');
    }
    public function onUpdate()
    {
        $data = post();

        $rules = [
            'qrcode_url' => 'required',
            'redirect_url' => 'required|url'
        ];

        $messages = [
            'qrcode_url.required' => __('URL zorunludur.'),
            'redirect_url.required' => __('URL zorunludur.'),
            'redirect_url.url' => __('Geçerli bir URL giriniz.')
        ];

        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            throw new \ValidationException($validator);
        }

        // Kayıt işlemi vs.
    }
}
