<?php

namespace Swordbros\Qr\Models;

use Model;

class Tracking extends Model
{
    public $table = 'swordbros_qr_tracking';
    public $timestamps = true;

    protected $fillable = ['tracking_id', 'user_ip', 'qrcode_url', 'redirect_url'];
}
