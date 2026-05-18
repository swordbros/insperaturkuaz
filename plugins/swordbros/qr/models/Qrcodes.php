<?php

namespace Swordbros\Qr\Models;

use Swordbros\Base\models\BaseModel;

class Qrcodes extends BaseModel
{
    public $table = 'swordbros_qr_codes';
    public $timestamps = true;
    public $rules = [
        'qrcode_url'      => 'required',
        'redirect_url'    => 'required|url',
        'error_description' => 'nullable' // veya 'required' diyebilirsin
    ];
    protected $fillable = ['qrcode_url', 'redirect_url', 'error_description'];

}
