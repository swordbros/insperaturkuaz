<?php namespace Swordbros\FluentCrm\Models;

use BackendAuth;
use System;
use System\Models\MailTemplate;
use System\Models\SettingModel;

/**
 * Model
 */
class SwordbrosFluentCrmModel extends SettingModel
{
    use \October\Rain\Database\Traits\Multisite;
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string settingsCode is a unique code
     */
    public $settingsCode = 'swordbros_fluentcrm_settings';

    /**
     * @var mixed settingsFields definitions
     */
    public $settingsFields = 'fields.yaml';

    /**
     * @var array rules for validation
     */
    public $rules = [];

    /**
     * @var array propagatable fields
     */
    protected $propagatable = [];
    public $belongsTo = [
        'booking_email_created' => MailTemplate::class,
        'booking_email_pending' => MailTemplate::class,
        'booking_email_approved' => MailTemplate::class,
        'booking_email_rejected' => MailTemplate::class,
        'booking_email_canceled' => MailTemplate::class
    ];

    public function isMultisiteEnabled()
    {
        return false;
    }
    public function onDoTestAccount()
    {
        \Flash::success('Test işlemi başarıyla tamamlandı!');
        return \Redirect::back();
    }
}
