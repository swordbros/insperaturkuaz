<?php
namespace Swordbros\FluentCrm\Classes;

use Illuminate\Support\Facades\Http;
use Swordbros\FluentCrm\Models\Settings;

class FluentCrmer
{
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->apiUrl = Settings::get('api_url');
        $this->apiKey = Settings::get('api_key');
    }

    public function exportUser($user)
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->post($this->apiUrl . '/wp-json/fluent-crm/v2/contacts', [
            'email' => $user->email,
            'first_name' => $user->name,
            'custom_values' => [
                'october_user_id' => $user->id
            ]
        ]);
    }

    public function exportBooking($booking)
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->post($this->apiUrl . '/wp-json/fluent-crm/v2/contacts', [
            'email' => $booking->user->email,
            'custom_values' => [
                'booking_id' => $booking->id,
                'checkin' => $booking->checkin_date,
                'checkout' => $booking->checkout_date,
            ]
        ]);
    }
}
