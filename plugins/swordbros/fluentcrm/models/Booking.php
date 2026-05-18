<?php
namespace Swordbros\FluentCrm\Models;

use Model;

class Booking extends Model {
    public $table = 'bookings';
    public $belongsTo = ['user' => ['RainLab\User\Models\User']];
}
