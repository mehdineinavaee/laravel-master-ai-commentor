<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('faqs')->insert([
            [
                'question' => 'چطور می‌توانم به فروشگاه شما اعتماد کنم؟',
                'answer' => 'Master AI Commentor دارای نماد اعتماد الکترونیکی از سایت eNAMAD.ir است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'چقدر طول می‌کشد تا دوره آموزشی به دستم برسد؟',
                'answer' => 'بلافاصله پس از خرید، می‌توانید دوره آموزشی را از همین سایت مشاهده کنید.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا دوره‌های شما پشتیبانی آنلاین دارند؟',
                'answer' => 'بله تمام دوره‌ها دارای پشتیبانی آنلاین هستند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا می‌توانم با اساتید Master AI Commentor دوره‌های آنلاین یا حضوری بگذرانم؟',
                'answer' => 'بله این امکان برای همه دانشجویان فراهم است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا می‌توانم درباره دوره‌ها مشاوره خصوصی بگیرم؟',
                'answer' => 'بله شما می‌توانید از مشاوره تخصصی رایگان تلفنی بهره‌مند شوید.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا دوره‌ها محدودیت زمانی دارند؟',
                'answer' => 'خیر، پس از خرید، دسترسی شما به دوره‌ها دائمی است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'چه سنی برای یادگیری برنامه‌نویسی مناسب است؟',
                'answer' => 'بهترین زمان برای شروع یادگیری برنامه‌نویسی از سن 13 سالگی است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا پس از خرید، امکان بازگشت وجه وجود دارد؟',
                'answer' => 'به دلیل دیجیتالی بودن محصولات، امکان بازگشت وجه وجود ندارد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا برای شرکت در دوره‌ها نیاز به پیش‌نیاز خاصی دارم؟',
                'answer' => 'برخی دوره‌ها نیاز به پیش‌نیاز دارند که در توضیحات هر دوره ذکر شده است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا مدرک پایان دوره صادر می‌شود؟',
                'answer' => 'بله، پس از گذراندن کامل دوره و قبولی در آزمون نهایی، گواهینامه پایان دوره صادر می‌شود.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا دوره‌ها قابل مشاهده از طریق موبایل هستند؟',
                'answer' => 'بله، شما می‌توانید از طریق موبایل، تبلت یا کامپیوتر به دوره‌ها دسترسی داشته باشید.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'اگر در طول دوره سوالی داشته باشم، چطور می‌توانم پاسخ بگیرم؟',
                'answer' => 'شما می‌توانید از طریق پنل کاربری، پیام خصوصی یا گروه پشتیبانی با مدرس در ارتباط باشید.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'اگر در پرداخت آنلاین مشکلی پیش آمد، چه کار باید بکنم؟',
                'answer' => 'در صورت بروز مشکل در پرداخت، با پشتیبانی تماس بگیرید تا در سریع‌ترین زمان ممکن پیگیری شود.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا می‌توانم دوره‌ای که خریده‌ام را با دیگران به اشتراک بگذارم؟',
                'answer' => 'خیر، دوره‌های آموزشی فقط برای استفاده شخصی خریدار ارائه می‌شوند. به اشتراک‌گذاری، کپی یا فروش مجدد آن‌ها بر خلاف قوانین کپی‌رایت و مقررات سایت است. در صورت تخلف، دسترسی به دوره مسدود خواهد شد و پیگرد قانونی دارد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'آیا آموزش‌ها پروژه محور هستند؟',
                'answer' => 'بله بیشتر دوره‌ها شامل پروژه‌های عملی برای یادگیری بهتر هستند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'question' => 'دوره‌ها به چه زبانی تدریس می‌شوند؟',
                'answer' => 'زبان تدریس هر دوره در توضیحات آن مشخص شده است، اکثر دوره‌ها به زبان فارسی هستند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
