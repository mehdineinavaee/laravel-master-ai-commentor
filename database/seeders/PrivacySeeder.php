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
                'title' => 'هدف',
                'policy_text' => 'این سیاست با هدف تنظیم چارچوب ثبت‌نام و استفاده از خدمات MasterAICommentor.com تدوین شده است. عضویت در این سامانه به معنی پذیرش کامل شرایط است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'شرایط عضویت',
                'policy_text' => 'تنها اشخاص بالای 18 سال مجاز به ایجاد حساب کاربری هستند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'شرایط عضویت',
                'policy_text' => 'ثبت‌نام باید با اطلاعات واقعی و دقیق انجام شود. ثبت اطلاعات جعلی یا ناقص منجر به محدودیت یا مسدودسازی حساب خواهد شد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'شرایط عضویت',
                'policy_text' => 'هر فرد تنها مجاز به ایجاد یک حساب کاربری شخصی است، مگر با هماهنگی قبلی برای استفاده‌های سازمانی.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مراحل ثبت‌نام',
                'policy_text' => 'وارد کردن ایمیل معتبر و انتخاب رمز عبور قوی',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مراحل ثبت‌نام',
                'policy_text' => 'تأیید ایمیل از طریق لینک ارسال شده',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مراحل ثبت‌نام',
                'policy_text' => 'ورود به ناحیه کاربری و امکان اتصال امن به حساب اینستاگرام جهت فعال‌سازی سرویس‌ها (بدون نیاز به رمز عبور اینستاگرام).',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مراحل ثبت‌نام',
                'policy_text' => 'انتخاب پلن مورد نظر و شروع استفاده از امکانات پنل',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مسئولیت امنیت حساب',
                'policy_text' => 'حفاظت از اطلاعات ورود (ایمیل و رمز عبور) بر عهده کاربر است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مسئولیت امنیت حساب',
                'policy_text' => 'در صورت مشاهده هرگونه دسترسی غیرمجاز، کاربر موظف است موضوع را فوراً به تیم پشتیبانی MasterAICommentor.com اطلاع دهد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'مسئولیت امنیت حساب',
                'policy_text' => 'استفاده مشترک از یک حساب کاربری بین چند نفر ممنوع است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'سیاست استفاده از داده‌ها',
                'policy_text' => 'اطلاعات وارد شده در فرآیند ثبت‌نام صرفاً برای ارائه خدمات مستقیم این سامانه استفاده می‌شود.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'سیاست استفاده از داده‌ها',
                'policy_text' => 'MasterAICommentor متعهد به حفظ حریم خصوصی کاربران است و هیچ‌گونه اطلاعاتی به شخص ثالث منتقل نمی‌شود، مگر به حکم قانون.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'نحوه استفاده از خدمات',
                'policy_text' => 'پس از ثبت‌نام، کاربران به پنل اختصاصی خود دسترسی دارند و ابزارهای مدیریت دایرکت اینستاگرام، پاسخ خودکار، زمان‌بندی پیام‌ها و سایر قابلیت‌ها دسترسی داشته باشند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'نحوه استفاده از خدمات',
                'policy_text' => 'استفاده از سرویس برای مقاصد غیرقانونی، تبلیغات ناخواسته یا نقض حقوق دیگران اکیداً ممنون است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'نحوه استفاده از خدمات',
                'policy_text' => 'کاربران موظف‌اند قوانین اینستاگرام را رعایت کرده و از رفتارهایی که منجر به بلاک شدن حسابشان شود، خودداری کنند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'پلن‌ها و پرداخت‌ها',
                'policy_text' => 'عضویت اولیه رایگان است، اما برای استفاده کامل از امکانات نیاز به خرید پلن‌های اشتراکی است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'پلن‌ها و پرداخت‌ها',
                'policy_text' => 'کلیه پرداخت‌ها از طریق درگاه پرداخت امن و مورد تأیید انجام می‌شود.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'پلن‌ها و پرداخت‌ها',
                'policy_text' => 'فاکتور و رسید پرداخت بلافاصله پس از تراکنش در اختیار کاربر قرار می‌گیرد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'لغو اشتراک',
                'policy_text' => 'کاربران می‌توانند اشتراک خود را از طریق پنل لغو کنند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'لغو اشتراک',
                'policy_text' => 'در صورت لغو اشتراک، سرویس‌های غیررایگان غیرفعال می‌شوند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'لغو اشتراک',
                'policy_text' => 'بازگشت وجه تنها در شرایط خاص و پس از بررسی پشتیبانی امکان‌پذیر است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'تعلیق یا حذف حساب',
                'policy_text' => 'در صورت استفاده نادرست از سیستم یا نقض شرایط، MasterAICommentor این حق را دارد که حساب کاربر را بدون اطلاع قبلی تعلیق یا حذف کند.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'تعلیق یا حذف حساب',
                'policy_text' => 'تخلفات جدی مانند ارسال پیام انبوه غیرمجاز یا تلاش برای دسترسی غیرمجاز به سیستم منجر به مسدودی دائم خواهد شد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'تغییرات در قوانین',
                'policy_text' => 'MasterAICommentor ممکن است در آینده این سیاست را به‌روزرسانی کند. کاربران از طریق ایمیل یا پیام در پنل از این تغییرات مطلع خواهند شد.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'تغییرات در قوانین',
                'policy_text' => 'ادامه استفاده از خدمات پس از اعمال تغییرات به منزله پذیرش نسخه جدید سیاست است.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
