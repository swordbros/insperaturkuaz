<?php
namespace Swordbros\Qr;

use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => trans('qr.plugin.name'),
            'description' => 'QR yönlendirme ve takip eklentisi',
            'author'      => 'Swordbros',
            'icon'        => 'icon-qrcode'
        ];
    }
    public function registerPermissions()
    {
        return [
            'swordbros.qr.access_settings' => [
                'tab' => 'QR Code',
                'label' => 'Ayarları yönet',
            ],
            'swordbros.qr.access_tracking' => [
                'tab' => 'QR Code',
                'label' => 'Takip verilerini görüntüle',
            ],
        ];
    }
    public function registerNavigation()
    {
        return [
            'qrcode' => [
                'label'       => trans('qr.plugin.name'),
                'url'         => \Backend::url('swordbros/qr/settings'),
                'icon'        => 'icon-qrcode',
                'permissions' => ['swordbros.qr.*'],
                'order'       => 500,
                'sideMenu' => [
                    'qrcodes' => [
                        'label'       => trans('qr.plugin.qrlist'),
                        'icon'        => 'icon-cog',
                        'url'         => \Backend::url('swordbros/qr/qrcodes'),
                    ],
                    'tracking' => [
                        'label'       => trans('qr.plugin.tracking'),
                        'icon'        => 'icon-eye',
                        'url'         => \Backend::url('swordbros/qr/tracking'),
                    ]
                ]
            ]
        ];
    }
}
