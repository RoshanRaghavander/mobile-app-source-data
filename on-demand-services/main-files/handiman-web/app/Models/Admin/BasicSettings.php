<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasicSettings extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'id'                         => 'integer',
        'mail_config'                => 'object',
        'push_notification_config'   => 'object',
        'broadcast_config'           => 'object',
        'site_name'                  => 'string',
        'site_title'                 => 'string',
        'site_title'                 => 'string',
        'base_color'                 => 'string',
        'secondary_color'            => 'string',
        'otp_exp_seconds'            => 'integer',
        'user_registration'          => 'integer',
        'secure_password'            => 'integer',
        'agree_policy'               => 'integer',
        'force_ssl'                  => 'integer',
        'email_verification'         => 'integer',
        'sms_verification'           => 'integer',
        'email_notification'         => 'integer',
        'version'                    => 'string',
        'push_notification'          => 'integer',
        'kyc_verification'           => 'integer',
        'kyc_verification'           => 'integer',
        'site_logo_dark'             => 'string',
        'site_logo'                  => 'string',
        'site_fav_dark'              => 'string',
        'site_fav'                   => 'string',
        'mail_activity'              => 'string',
        'push_notification_activity' => 'string',
        'broadcast_activity'         => 'string',
        'sms_config'                 => 'string',
        'sms_activity'               => 'string',
        'schedule_date'              => 'string',
        'storage_config'             => 'object',

    ];


    public function mailConfig() {

    }

    public function scopeSitename($query, $pageTitle)
    {
        $pageTitle = empty($pageTitle) ? '' : ' - ' . $pageTitle;
        return $this->site_name . $pageTitle;
    }
}
