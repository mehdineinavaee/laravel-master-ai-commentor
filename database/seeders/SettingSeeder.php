<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            [
                'logo' => null,
                'favicon' => null,
                'video_cover' => 'vJnDHh7wxLASgdYZf3OlTXroOAy58aW3JUw0QCkJ.jpg',
                'video_url' => 'zNhFKDeZdCpmETfLmq5c35p7vZzBWliRmYxtii2j.mp4',
                'main_background' => 'TwYjy8E1t2W8V83Q2zHv9sGhenVLRDLIaOSE0GPg.jpg',
                'slogan' => 'با مسترایت، مسترشو!',
                'address' => 'ایران، یزد، میدان آزادی، پارک علم و فناوری، ساختمان احمدی روشن، واحد C216',
                'instagram' => 'https://mstrit.com',
                'linkedin' => 'https://www.mehdi-neinavaee-032689178.com',
                'phone1' => '+989133552993',
                'phone2' => '+989191785593',
                'tel' => '+983531872758',
                'email1' => 'info@mstrit.com',
                'email2' => 'educationmasterit@gmail.com',
                'google_map_embed_code' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6775.223106599097!2d54.35379683728698!3d31.889977393584367!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3fa6198e98814b81%3A0x8b5c016b34ed67d!2sYazd%20Science%20and%20Technology%20Park!5e0!3m2!1sen!2s!4v1747040587892!5m2!1sen!2s',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
