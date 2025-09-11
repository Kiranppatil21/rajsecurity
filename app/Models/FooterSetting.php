<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    //
    protected $fillable = [
    'about_text', 'logo_path', 'phone1', 'phone2', 'phone3',
    'email1', 'email2', 'facebook_url', 'instagram_url', 'twitter_url'
];

}
