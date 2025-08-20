<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            'company_logo' => asset('admin_assets/media/svg/brand-logos/volicity-9.svg'),
            'find_us' => asset('admin_assets/media/svg/brand-logos/volicity-9.svg'),
            'email'        => 'example@example.com',
            'phone'        => '+1 (009) 544-7818',
            'whatsapp'     => '+1 (009) 544-7818',
            'linkedin'     => 'https://linkedin.com/company/example',
            'facebook'     => 'https://facebook.com/company/example',
            'instagram'    => 'https://instagram.com/company/example',
            'twitter'      => 'https://twitter.com/company/example',
            'address'      => '993 Renner Burg, West Rond, MT 94251-030',
            'web_address'  => 'https://example.com',
            'map_embed'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3456.9028817396933!2d31.235711815112345!3d30.04441998187905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14584f64be5601d1%3A0x3f54d9a88b0b28b4!2z2YXYs9in2YUg2KfZhNin2YTYp9mE2Yog2KfZhNiq2YjZitmF!5e0!3m2!1sen!2seg!4v1620386647804!5m2!1sen!2seg',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
