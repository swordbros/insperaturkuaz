<?php
namespace Swordbros\FluentCrm;

use Swordbros\FluentCrm\Controllers\Export;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
        \Event::listen('backend.list.extendColumns', function ($widget) {
            if (!$widget->getController() instanceof \RainLab\User\Controllers\Users) {
                return;
            }
            $widget->addColumns([
                'tocrm' => [
                    'label' => 'ToCRM',
                    'type' => 'partial',
                    'path' => '$/swordbros/fluentcrm/controllers/export/_export_buttons.php',
                    'sortable' => false,
                    'cssClass' => 'nolink to-linkx'
                ]
            ]);
        });
        \Event::listen('backend.page.beforeDisplay', function ($controller, $action, $params) {
            if ($controller instanceof \RainLab\User\Controllers\Users) {
                $controller->addDynamicMethod('onExportUser', function () {
                    $export = new Export();
                    $export->onExportUser();
                });
            }
        });
    }

    public function pluginDetails()
    {
        return [
            'name' => 'FluentCRM Export',
            'description' => 'Booking ve User verilerini FluentCRM\'e aktarır',
            'author' => 'Swordbros',
            'icon' => 'icon-exchange'
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'FluentCRM Ayarları',
                'description' => 'API bağlantı bilgileri',
                'category' => 'FluentCRM',
                'icon' => 'icon-cog',
                'class' => 'Swordbros\FluentCrm\Models\SwordbrosFluentCrmModel',
                'order' => 500,
                'keywords' => 'fluentcrm export',
                'permissions' => ['swordbros.fluentcrm.access_settings']
            ]
        ];
    }
}
