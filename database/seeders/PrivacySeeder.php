<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrivacySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('privacies')->insert([
            [
                'title' => 'تأیید قوانین و مقررات',
                'policy_text' => 'عضویت در این سایت به معنای پذیرش کامل تمامی قوانین و مقررات ذکر شده می‌باشد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'حفظ حریم شخصی',
                'policy_text' => 'Master AI Commentor تحت هیچ شرایطی اطلاعات منحصر به فرد کاربران را در اختیار اشخاص یا نهادهای ثالث قرار نمی‌دهد و متعهد است تا حد امکان از حریم شخصی کاربران محافظت نماید.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'فروش دوره‌های آموزشی در Master AI Commentor',
                'policy_text' => 'اساتید محترمی که قصد فروش دوره‌های آموزشی خود در این سایت را دارند، متعهد می‌گردند که این دوره‌ها را در وب‌سایت‌های دیگر به فروش نرسانند. در صورت مشاهده تخلف، دوره مورد نظر حذف خواهد شد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'کپی‌رایت',
                'policy_text' => 'Master AI Commentor مسئولیتی در قبال کپی و تکثیر غیرمجاز دوره‌ها توسط افراد سودجو ندارد، اما با بهره‌گیری از آخرین فناوری‌ها تلاش می‌کند تا حد امکان از این اتفاق جلوگیری کند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
