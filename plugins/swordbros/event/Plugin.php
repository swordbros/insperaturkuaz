<?php

namespace Swordbros\Event;

use Backend;
use Backend\Models\UserRole;
use Event;
use Site;
use Swordbros\Base\Controllers\Amele;
use Swordbros\Base\TwigExtensions\BaseTwigExtension;
use Swordbros\Setting\Models\SwordbrosSettingModel;
use System\Classes\PluginBase;
use System\Models\SiteDefinition;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {

        Event::listen('cms.page.beforeDisplay', function ($controller, $url, $page) {
            $settings = SwordbrosSettingModel::instance();
            $controller->vars['swordbrosSettings'] = $settings;
        });
        Event::listen('cms.sitePicker.overrideParams', function ($page,  $parameters) {
            if(is_array($parameters) && isset($parameters['id'])){
                if($page->fileName == 'event/event.htm') return  ['id'=>$parameters['id']];
                if($page->fileName == 'booking/thank-you.htm') return  ['id'=>$parameters['id']];
            }
        });
        Event::listen('backend.menu.extendItems', function($manager) {

            $manager->addSideMenuItem('RainLab.User', 'user', 'tags',
                [
                    'label' => 'Excel',
                    'icon'  => 'oc-icon-file-excel',
                    'url'   => Backend::url('swordbros/booking/booking/userstoexcel')
                ]
            );
            //print_r( get_class($manager));die();
        });
        Event::listen('backend.menu.extendItems', function($manager) {
            $user = \BackendAuth::getUser();
            if (!$user || !$user->role || $user->role->code != 'developer') {
                $manager->removeMainMenuItem('OCTOBER.EDITOR', 'EDITOR');
                $manager->removeMainMenuItem('OCTOBER.SYSTEM', 'SYSTEM');
            }
        });
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
        return [
            \Swordbros\Event\Components\EventSearch::class => 'eventSearch',
            \Swordbros\Event\Components\EventList::class => 'eventList',
            \Swordbros\Event\Components\EventDetail::class => 'eventDetail',
        ];
    }
    public function registerMailTemplates()
    {
      $websites = SiteDefinition::all();
      $templates = [];
      foreach ($websites as $website) {
        $templates['swordbros.booking_request_new-' . $website->locale] = 'swordbros.event::mail.booking_request_new';
        $templates['swordbros.booking_request_approve-' . $website->locale] = 'swordbros.event::mail.booking_request_approve';
        $templates['swordbros.booking_request_decline-' . $website->locale] = 'swordbros.event::mail.booking_request_decline';
      }
      return $templates;
    }
    public function registerMarkupTags()
    {
        return [
            'functions' => [
                'event_url' => [Amele::class, 'event_url'],
                'localize_url' => [Amele::class, 'localize_url']
            ]
        ];
    }
    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
    public function registerPageSnippets()
    {
        return [
            \Swordbros\Event\Snippets\CinemaDescription::class => 'eventDescription',
        ];
    }
    public function registerPermissions()
    {
        return [
            'swordbros.event.event' => [
                'label' => __('Events Access'),
                'tab'   => __('Swordbros'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER] // Admin rolüne izin ver
            ],
             'swordbros.event.event.create' => [
                'label' => __('Events Create'),
                'tab'   => __('Swordbros'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER] // Admin rolüne izin ver
            ],
             'swordbros.event.event.update' => [
                'label' => __('Events update'),
                'tab'   => __('Swordbros'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER] // Admin rolüne izin ver
            ],
             'swordbros.event.event.delete' => [
                'label' => __('Events Delete'),
                'tab'   => __('Swordbros'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER] // Admin rolüne izin ver
            ],
        ];
    }
}
