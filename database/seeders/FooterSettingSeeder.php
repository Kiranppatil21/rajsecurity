<?php
use App\Models\FooterSetting;
use Illuminate\Database\Seeder;

class FooterSettingSeeder extends Seeder
{
    public function run()
    {
        FooterSetting::firstOrCreate([
            'about_text' => 'We are in this field since 2006...',
            'logo_path' => '/images/logo.png',
            'phone1' => '020-46761713',
            'phone2' => '+919970053346',
            'phone3' => '+919859522522',
            'email1' => 'admin@rajsecurityservices.com',
            'email2' => 'raj.service11@gmail.com',
            'facebook_url' => 'https://facebook.com/yourpage',
            'instagram_url' => 'https://instagram.com/yourpage',
            'twitter_url' => 'https://twitter.com/yourpage',
        ]);
    }
}
