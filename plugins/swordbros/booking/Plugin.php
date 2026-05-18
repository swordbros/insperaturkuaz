<?php namespace Swordbros\Booking;

use Backend;
use Backend\Models\UserRole;
use Swordbros\Booking\Controllers\BookingRequest;
use Swordbros\Booking\Models\BookingModel;
use Swordbros\Booking\models\BookingRequestModel;
use System\Classes\PluginBase;
use Yaml;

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
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
        return [
            \Swordbros\Booking\Components\Booking::class => 'swordbrosBooking',
            \Swordbros\Booking\Components\BookingDetail::class => 'swordbrosBookingDetail',
            \Swordbros\Booking\Components\BookingRequestDetail::class => 'swordbrosBookingRequestDetail',
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
    public function registerNavigation()
    {
        $bookingCount = BookingModel::where(['is_new'=> 1])->count();
        $requestCount = BookingRequestModel::where(['is_new'=> 1])->count();
        $navigation = [
            'main-menu-item' => [
                'label'       => trans('booking.plugin.booking'),
                'url'         => Backend::url('swordbros/booking/bookingrequest'),
                'icon'        => 'icon-tags',
                'order'=> 402,
                'counter'      => ($bookingCount + $requestCount),
                'counterLabel' => trans('New Booking Requests and Bookings'),
                'permissions' => ['swordbros.booking.access'],
                'sideMenu' => [
                    'side-menu-item' => [
                        'label' => trans('booking.plugin.calendar'),
                        'url' => Backend::url('swordbros/booking/bookingcalendar'),
                        'icon' => 'icon-calendar',
                    ],
                    'side-menu-item2' => [
                        'label' => trans('booking.plugin.requests'),
                        'url' => Backend::url('swordbros/booking/bookingrequest'),
                        'icon' => 'icon-book',
                        'counter'      => ( $requestCount),
                        'counterLabel' => trans('New Booking Requests'),
                    ],
                    'side-menu-item3' => [
                        'label' => trans('booking.plugin.bookings'),
                        'url' => Backend::url('swordbros/booking/booking'),
                        'icon' => 'icon-puzzle-piece',
                        'counter'      => ( $bookingCount),
                        'counterLabel' => trans('New Bookings'),
                        'permissions' => ['swordbros.booking.access'],
                    ],
                    'side-menu-item4' => [
                        'label' => trans('booking.plugin.booking-create'),
                        'url' => Backend::url('swordbros/booking/booking/create'),
                        'icon' => 'icon-tag',
                    ],
                ],
            ],
        ];
        return $navigation;
    }
    public function registerPermissions()
    {
        return [
            'swordbros.booking.access' => [
                'label' => __('Booking Access'),
                'tab'   => __('Swordbros'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER, UserRole::CODE_PUBLISHER] // Admin rolüne izin ver
            ],
            /*'swordbros.booking.edit' => [
                'label' => __('Booking Edit'),
                'tab'   => __('Swordbros Booking'),
                'roles' => ['Admin', UserRole::CODE_DEVELOPER, UserRole::CODE_PUBLISHER] // Admin rolüne izin ver
            ],*/
        ];
    }
}
